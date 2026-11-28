<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsurePermiso;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Regression tests for the issues found in the security review. They run on
 * the in-memory test database, so they don't depend on the PostgreSQL data.
 */
class SecurityTest extends TestCase
{
    public function test_html_pages_send_security_headers(): void
    {
        $response = $this->get('/login');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_login_is_locked_after_too_many_failures_for_a_username(): void
    {
        // Simulate a distributed attack: the per-username counter is full
        // even though this IP has not tried before.
        for ($i = 0; $i < 20; $i++) {
            RateLimiter::hit('login-usuario:victima', 900);
        }

        $this->from('/login')
            ->post('/login', ['usu_nick' => 'VICTIMA', 'password' => 'lo-que-sea1'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['usu_nick' => 'Demasiados intentos fallidos. Probá de nuevo en 15 minuto(s).']);
    }

    public function test_views_do_not_put_database_values_inside_inline_event_handlers(): void
    {
        // e.g. onsubmit="return confirm('¿Borrar {{ $x->nombre }}?')" lets a
        // stored name close the JS string and run code (entities are decoded
        // before the handler runs). Forms use data-confirm instead.
        $ofensores = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'))) as $archivo) {
            if (! str_ends_with($archivo, '.blade.php')) {
                continue;
            }
            foreach (file($archivo) as $n => $linea) {
                if (preg_match('/\son[a-z]+="[^"]*\{\{/i', $linea)) {
                    $ofensores[] = str_replace(resource_path('views').DIRECTORY_SEPARATOR, '', $archivo).':'.($n + 1);
                }
            }
        }

        $this->assertSame([], $ofensores, 'Inline handlers with Blade output: '.implode(', ', $ofensores));
    }

    public function test_query_filters_reject_malformed_input(): void
    {
        $c = new class extends Controller
        {
            public function __call($m, $a)
            {
                return $this->$m(...$a);
            }
        };

        $req = fn (array $q) => Request::create('/x', 'GET', $q);

        $this->assertSame(2, $c->filtroEntero($req(['estado' => '2']), 'estado'));
        $this->assertNull($c->filtroEntero($req(['estado' => "2'"]), 'estado'));
        $this->assertNull($c->filtroEntero($req(['estado' => ['1']]), 'estado'));
        $this->assertNull($c->filtroEntero($req(['estado' => '99999999999']), 'estado'));

        $this->assertSame('2019-11-26', $c->filtroFecha($req(['desde' => '2019-11-26']), 'desde'));
        $this->assertNull($c->filtroFecha($req(['desde' => '2019-13-45']), 'desde'));
        $this->assertNull($c->filtroFecha($req(['desde' => 'x']), 'desde'));

        $this->assertSame('abc', $c->filtroTexto($req(['buscar' => '  abc '])));
        $this->assertNull($c->filtroTexto($req(['buscar' => ['a']])));
        $this->assertSame(100, mb_strlen($c->filtroTexto($req(['buscar' => str_repeat('x', 500)]))));
    }

    public function test_permission_middleware_denies_unknown_state_changing_actions(): void
    {
        // A non-CRUD POST action without an explicit permission must not fall
        // back to "leer" (a read-only group could otherwise trigger it).
        $request = Request::create('/pedido/1/aprobar', 'POST');
        $route = new Route('POST', 'pedido/{id}/aprobar', ['uses' => 'App\Http\Controllers\PedidoController@aprobar']);
        $route->bind($request);
        $request->setRouteResolver(fn () => $route);
        $request->setUserResolver(fn () => new class
        {
            public function puedeAcceder(string $modulo, string $accion): bool
            {
                return $accion === 'leer';
            }
        });

        $this->expectException(HttpException::class);
        (new EnsurePermiso)->handle($request, fn () => response('ok'), 'pedido');
    }
}

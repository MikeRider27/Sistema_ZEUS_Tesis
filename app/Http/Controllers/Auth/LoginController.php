<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /** Burned when the user does not exist, so response time doesn't reveal valid usernames. */
    private const HASH_RELLENO = '$2y$12$eu2Dl0FBP2/.i2V3KEy1Qe/tPcVPM1sYhSiquRALF6tMIBF8.9Mjy';

    /** Per username + IP: 5 attempts per minute. */
    private const INTENTOS_POR_IP = 5;

    /** Per username from any IP (distributed guessing): 20 attempts per 15 minutes. */
    private const INTENTOS_POR_USUARIO = 20;

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'usu_nick' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $nick = Str::lower(trim($credentials['usu_nick']));
        $claveIp = 'login:'.$nick.'|'.$request->ip();
        $claveUsuario = 'login-usuario:'.$nick;

        if (RateLimiter::tooManyAttempts($claveIp, self::INTENTOS_POR_IP)
            || RateLimiter::tooManyAttempts($claveUsuario, self::INTENTOS_POR_USUARIO)) {
            $segundos = max(RateLimiter::availableIn($claveIp), RateLimiter::availableIn($claveUsuario));

            return back()
                ->withInput($request->only('usu_nick'))
                ->withErrors(['usu_nick' => 'Demasiados intentos fallidos. Probá de nuevo en '.ceil($segundos / 60).' minuto(s).']);
        }

        $usuario = Usuario::where('usu_nick', $credentials['usu_nick'])->first();

        if (! $usuario) {
            Hash::check($credentials['password'], self::HASH_RELLENO);
        }

        if (! $usuario || ! $this->passwordValida($usuario, $credentials['password'])) {
            RateLimiter::hit($claveIp, 60);
            RateLimiter::hit($claveUsuario, 15 * 60);

            return back()
                ->withInput($request->only('usu_nick'))
                ->withErrors(['usu_nick' => 'Usuario o contraseña incorrecta.']);
        }

        RateLimiter::clear($claveIp);
        RateLimiter::clear($claveUsuario);

        if ($usuario->id_estado !== 1) {
            return back()
                ->withInput($request->only('usu_nick'))
                ->withErrors(['usu_nick' => 'El usuario se encuentra inactivo.']);
        }

        // Legacy accounts are stored as a bare MD5 hash; once we've verified
        // the password we upgrade it to bcrypt so this only ever happens once.
        if ($usuario->isLegacyPasswordHash()) {
            $usuario->usu_clave = Hash::make($credentials['password']);
            $usuario->save();
        }

        Auth::login($usuario, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function passwordValida(Usuario $usuario, string $password): bool
    {
        if ($usuario->isLegacyPasswordHash()) {
            // MD5 is instant; spend a bcrypt's worth of time so legacy
            // accounts can't be told apart by response time either.
            Hash::check($password, self::HASH_RELLENO);

            return hash_equals($usuario->usu_clave, md5($password));
        }

        return Hash::check($password, $usuario->usu_clave);
    }
}

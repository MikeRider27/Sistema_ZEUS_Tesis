<?php

namespace App\Providers;

use App\Services\Sifen\Contracts\ClienteSifen;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SIFEN client chosen by config/sifen.php (SIFEN_DRIVER). Until a real
        // integration exists this is ClientePendiente.
        $this->app->bind(ClienteSifen::class, function ($app) {
            $driver = config('sifen.driver');
            $clase = config("sifen.drivers.{$driver}");

            if (! $clase || ! is_subclass_of($clase, ClienteSifen::class)) {
                throw new \InvalidArgumentException("SIFEN_DRIVER desconocido: [{$driver}].");
            }

            return $app->make($clase);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Route::permittedResource('cliente', ClienteController::class) is
        // Route::resource(...) plus the `auth` + `permiso:<slug>` guards that
        // every module needs, so each of the ~40 modules registers in one line.
        Route::macro('permittedResource', function (string $slug, string $controller) {
            return Route::resource($slug, $controller)->middleware(['auth', "permiso:{$slug}"]);
        });

        // AdminLTE uses Bootstrap 3; Laravel's built-in pagination views target
        // Bootstrap 4/5 markup (page-item/page-link), so every {{ $x->links() }}
        // uses this view instead.
        Paginator::defaultView('vendor.pagination.bootstrap-3');
    }
}

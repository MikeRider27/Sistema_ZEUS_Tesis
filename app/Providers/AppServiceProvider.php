<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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
    }
}

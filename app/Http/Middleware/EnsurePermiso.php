<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route middleware: ->middleware('permiso:cliente') on a resource route group.
 * Mirrors the legacy `permisos` table (per group, per page: leer/insertar/editar/borrar).
 * The required action is derived from the controller method being invoked, so
 * a single directive covers the whole CRUD resource instead of one per verb.
 */
class EnsurePermiso
{
    private const ACCION_POR_METODO = [
        'index' => 'leer',
        'show' => 'leer',
        'create' => 'insertar',
        'store' => 'insertar',
        'edit' => 'editar',
        'update' => 'editar',
        'destroy' => 'borrar',
    ];

    public function handle(Request $request, Closure $next, string $modulo, ?string $accion = null): Response
    {
        $usuario = $request->user();
        $accion ??= self::ACCION_POR_METODO[$request->route()?->getActionMethod()] ?? 'leer';

        if (! $usuario || ! $usuario->puedeAcceder($modulo, $accion)) {
            abort(403, 'No tiene permiso para acceder a este recurso.');
        }

        return $next($request);
    }
}

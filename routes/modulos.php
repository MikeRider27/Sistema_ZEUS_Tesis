<?php

use App\Http\Controllers\CiudadController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PermisosController;
use Illuminate\Support\Facades\Route;

// Mantenimiento y Seguridad
Route::permittedResource('ciudad', CiudadController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('cliente', ClienteController::class)->only(['index', 'store', 'update', 'destroy']);

// Administrar Accesos
Route::middleware(['auth', 'permiso:permisos'])->group(function () {
    Route::get('permisos', [PermisosController::class, 'index'])->name('permisos.index');
    Route::put('permisos/{grupo}', [PermisosController::class, 'update'])->name('permisos.update');
});

// Batch-generated module routes (kept in separate files to avoid merge
// conflicts between agents working different modules in parallel).
foreach (glob(__DIR__.'/modulos/*.php') as $batch) {
    require $batch;
}

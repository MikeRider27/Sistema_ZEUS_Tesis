<?php

use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\GarantiaController;
use App\Http\Controllers\ManualController;
use App\Http\Controllers\ModulosController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

// Empleados / registro de funcionarios (formulario largo -> paginas separadas)
Route::permittedResource('funcionario', FuncionarioController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Vehiculos (varios selects FK + relacion compuesta con det_modelo)
Route::permittedResource('vehiculo', VehiculoController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Administracion de cuentas de usuario (no confundir con el login)
Route::permittedResource('usuario', UsuarioController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Garantias (parameter forced to "garantia" -- Laravel's Latin inflector
// would otherwise singularize the {wildcard} to "garantium", which breaks
// implicit route-model binding against the Garantia $garantia signature).
Route::permittedResource('garantia', GarantiaController::class)
    ->parameters(['garantia' => 'garantia'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Modulos (CRUD simple por modal)
Route::permittedResource('modulos', ModulosController::class)
    ->only(['index', 'store', 'update', 'destroy']);

// Paginas (define los slugs de ruta / permisos de todo el sistema)
Route::permittedResource('paginas', PaginasController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Manual de usuario: página actual + el PDF original de 2019 como referencia
Route::get('manual', [ManualController::class, 'index'])
    ->name('manual.index')
    ->middleware(['auth', 'permiso:manual']);
Route::get('manual/original', [ManualController::class, 'original'])
    ->name('manual.original')
    ->middleware(['auth', 'permiso:manual,leer']);

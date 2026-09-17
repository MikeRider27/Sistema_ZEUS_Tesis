<?php

use App\Http\Controllers\CargoController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\NacionalidadController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\TimbradoController;
use Illuminate\Support\Facades\Route;

Route::permittedResource('cargo', CargoController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('marca', MarcaController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('nacionalidad', NacionalidadController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('sucursal', SucursalController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('color', ColorController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('proveedor', ProveedorController::class)->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('timbrado', TimbradoController::class)->only(['index', 'store', 'update', 'destroy']);

<?php

use App\Http\Controllers\InformesComprasController;
use App\Http\Controllers\InformesFacturacionController;
use App\Http\Controllers\InformesReferencialesController;
use App\Http\Controllers\InformesServiciosController;
use Illuminate\Support\Facades\Route;

Route::get('informes_compras', [InformesComprasController::class, 'index'])
    ->name('informes_compras.index')
    ->middleware(['auth', 'permiso:informes_compras']);

Route::get('informes_servicios', [InformesServiciosController::class, 'index'])
    ->name('informes_servicios.index')
    ->middleware(['auth', 'permiso:informes_servicios']);

Route::get('informes_facturacion', [InformesFacturacionController::class, 'index'])
    ->name('informes_facturacion.index')
    ->middleware(['auth', 'permiso:informes_facturacion']);

Route::get('informes_referenciales', [InformesReferencialesController::class, 'index'])
    ->name('informes_referenciales.index')
    ->middleware(['auth', 'permiso:informes_referenciales']);

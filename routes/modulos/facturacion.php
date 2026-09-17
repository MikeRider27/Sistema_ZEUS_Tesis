<?php

use App\Http\Controllers\AperturacierreController;
use App\Http\Controllers\ArqueoController;
use App\Http\Controllers\CobrosController;
use App\Http\Controllers\FacturaController;
use Illuminate\Support\Facades\Route;

// Facturacion / Caja
// Los slugs salen de paginas.pag_direc (aperturacierre, factura, cobros, arqueo).

// Formularios cortos -> CRUD por modal sobre el propio index.
Route::permittedResource('aperturacierre', AperturacierreController::class)
    ->only(['index', 'store', 'update', 'destroy']);
Route::permittedResource('cobros', CobrosController::class)
    ->only(['index', 'store', 'update', 'destroy']);

// Cabecera + detalle -> paginas propias de alta/edicion.
Route::permittedResource('factura', FacturaController::class);
Route::permittedResource('arqueo', ArqueoController::class);

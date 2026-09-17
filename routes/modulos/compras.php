<?php

use App\Http\Controllers\AjusteController;
use App\Http\Controllers\CreditoCompraController;
use App\Http\Controllers\DebitoCompraController;
use App\Http\Controllers\FacturaCompraController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\RemisionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Compras (purchasing-side header + detail documents)
|--------------------------------------------------------------------------
|
| Every module here is a document header plus N line items, so each one needs
| the full resource (dedicated create/edit pages instead of the modal CRUD used
| by the simple reference tables). EnsurePermiso infers the required permission
| from the controller method: index/show -> leer, create/store -> insertar,
| edit/update -> editar, destroy -> borrar.
|
| The slugs match `paginas.pag_direc`, which is what puedeAcceder() looks up.
|
*/

Route::permittedResource('pedido', PedidoController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('ordencompra', OrdenCompraController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('facturacompra', FacturaCompraController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('remision', RemisionController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('ajuste', AjusteController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('creditocompra', CreditoCompraController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('debitocompra', DebitoCompraController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

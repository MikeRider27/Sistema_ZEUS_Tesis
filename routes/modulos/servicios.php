<?php

use App\Http\Controllers\ControlCalidadController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\GestMaterialController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\TrabajosRealizadosController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modulo "Servicios" (taller)
|--------------------------------------------------------------------------
| Cadena de documentos del taller:
|
|   recepcion ─► diagnostico ─► presupuesto ─► orden_trabajo ─┬─► gest_material
|                                                             └─► trabajos_realizados ─► control_calidad
|
| Todos son documentos cabecera + detalle (salvo recepcion, cuyo "detalle" son
| las columnas booleanas del checklist de inventario del vehiculo) y todos se
| ANULAN (id_estado = 0) en lugar de borrarse, porque las etapas posteriores los
| referencian por clave foranea.
|
| Los nombres de parametro se fijan explicitamente para no depender de la
| pluralizacion inglesa de Laravel sobre slugs en castellano.
*/

Route::permittedResource('recepcion', RecepcionController::class)
    ->parameters(['recepcion' => 'recepcion'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('diagnostico', DiagnosticoController::class)
    ->parameters(['diagnostico' => 'diagnostico'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('presupuesto', PresupuestoController::class)
    ->parameters(['presupuesto' => 'presupuesto'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('ordentrabajo', OrdenTrabajoController::class)
    ->parameters(['ordentrabajo' => 'ordentrabajo'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('gestionmateriales', GestMaterialController::class)
    ->parameters(['gestionmateriales' => 'gestionmateriales'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('trabajorealizado', TrabajosRealizadosController::class)
    ->parameters(['trabajorealizado' => 'trabajorealizado'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::permittedResource('controlcalidad', ControlCalidadController::class)
    ->parameters(['controlcalidad' => 'controlcalidad'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

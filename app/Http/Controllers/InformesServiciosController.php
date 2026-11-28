<?php

namespace App\Http\Controllers;

use App\Models\Diagnostico;
use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformesServiciosController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $this->filtroFecha($request, 'desde');
        $hasta = $this->filtroFecha($request, 'hasta');

        $ordenesPorEstado = OrdenTrabajo::query()
            ->join('estado', 'estado.id_estado', '=', 'orden_trabajo.id_estado')
            ->when($desde, fn ($q) => $q->whereDate('orden_trabajo.fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('orden_trabajo.fecha', '<=', $hasta))
            ->selectRaw('estado.id_estado, estado.est_des, count(*) as cantidad')
            ->groupBy('estado.id_estado', 'estado.est_des')
            ->orderBy('estado.id_estado')
            ->get();

        $diagnosticosPorEstado = Diagnostico::query()
            ->join('estado', 'estado.id_estado', '=', 'diagnostico.id_estado')
            ->when($desde, fn ($q) => $q->whereDate('diagnostico.fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('diagnostico.fecha', '<=', $hasta))
            ->selectRaw('estado.id_estado, estado.est_des, count(*) as cantidad')
            ->groupBy('estado.id_estado', 'estado.est_des')
            ->orderBy('estado.id_estado')
            ->get();

        $totalOrdenes = (int) $ordenesPorEstado->sum('cantidad');
        $totalDiagnosticos = (int) $diagnosticosPorEstado->sum('cantidad');

        return view('modulos.informes_servicios.index', compact(
            'ordenesPorEstado', 'diagnosticosPorEstado', 'desde', 'hasta', 'totalOrdenes', 'totalDiagnosticos'
        ));
    }
}

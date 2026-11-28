<?php

namespace App\Http\Controllers;

use App\Models\OrdCompra;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformesComprasController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $this->filtroFecha($request, 'desde');
        $hasta = $this->filtroFecha($request, 'hasta');

        // El monto de una orden de compra no está almacenado directamente:
        // se calcula a partir de detalle_ord_compra (cantidad * material.precio).
        $porProveedor = OrdCompra::query()
            ->join('proveedor', 'proveedor.id_proveedor', '=', 'ord_compra.id_proveedor')
            ->join('detalle_ord_compra', 'detalle_ord_compra.id_ord_compra', '=', 'ord_compra.id_ord_compra')
            ->join('material', 'material.id_material', '=', 'detalle_ord_compra.id_material')
            ->when($desde, fn ($q) => $q->whereDate('ord_compra.fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('ord_compra.fecha', '<=', $hasta))
            ->selectRaw('proveedor.id_proveedor, proveedor.prov_razon_social, count(distinct ord_compra.id_ord_compra) as cant_ordenes, sum(detalle_ord_compra.cantidad * material.precio) as total')
            ->groupBy('proveedor.id_proveedor', 'proveedor.prov_razon_social')
            ->orderByDesc('total')
            ->get();

        $porEstado = OrdCompra::query()
            ->join('estado', 'estado.id_estado', '=', 'ord_compra.id_estado')
            ->when($desde, fn ($q) => $q->whereDate('ord_compra.fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('ord_compra.fecha', '<=', $hasta))
            ->selectRaw('estado.id_estado, estado.est_des, count(*) as cantidad')
            ->groupBy('estado.id_estado', 'estado.est_des')
            ->orderBy('estado.id_estado')
            ->get();

        $totalGeneral = (float) $porProveedor->sum('total');
        $cantOrdenesGeneral = (int) $porProveedor->sum('cant_ordenes');

        return view('modulos.informes_compras.index', compact(
            'porProveedor', 'porEstado', 'desde', 'hasta', 'totalGeneral', 'cantOrdenesGeneral'
        ));
    }
}

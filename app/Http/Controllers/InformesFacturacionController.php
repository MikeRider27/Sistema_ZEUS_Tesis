<?php

namespace App\Http\Controllers;

use App\Models\CuentasAcobrar;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformesFacturacionController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $this->filtroFecha($request, 'desde');
        $hasta = $this->filtroFecha($request, 'hasta');

        $porCliente = Factura::query()
            ->join('cliente', 'cliente.id_cliente', '=', 'factura.id_cliente')
            ->when($desde, fn ($q) => $q->whereDate('factura.fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('factura.fecha', '<=', $hasta))
            ->selectRaw("cliente.id_cliente, cliente.cli_nombre || ' ' || cliente.cli_apellido as cliente_nombre, count(*) as cant_facturas, sum(factura.monto) as total")
            ->groupBy('cliente.id_cliente', 'cliente_nombre')
            ->orderByDesc('total')
            ->get();

        $totalGeneral = (float) $porCliente->sum('total');
        $cantFacturasGeneral = (int) $porCliente->sum('cant_facturas');

        // Cuentas por cobrar con saldo pendiente (id_estado 2 = PENDIENTE en la tabla estado).
        $pendientes = CuentasAcobrar::query()
            ->join('factura', 'factura.id_factura', '=', 'cuentas_acobrar.id_factura')
            ->join('cliente', 'cliente.id_cliente', '=', 'factura.id_cliente')
            ->join('estado', 'estado.id_estado', '=', 'cuentas_acobrar.id_estado')
            ->where('cuentas_acobrar.saldo', '>', 0)
            ->selectRaw("cuentas_acobrar.id_ctacobrar, factura.id_factura, factura.nro_factura, cliente.cli_nombre || ' ' || cliente.cli_apellido as cliente_nombre, cuentas_acobrar.monto, cuentas_acobrar.saldo, cuentas_acobrar.vencimiento, estado.est_des")
            ->orderBy('cuentas_acobrar.vencimiento')
            ->get();

        $totalSaldoPendiente = (float) $pendientes->sum('saldo');

        return view('modulos.informes_facturacion.index', compact(
            'porCliente', 'desde', 'hasta', 'totalGeneral', 'cantFacturasGeneral', 'pendientes', 'totalSaldoPendiente'
        ));
    }
}

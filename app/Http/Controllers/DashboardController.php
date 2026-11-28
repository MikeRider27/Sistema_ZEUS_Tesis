<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Factura;
use App\Models\OrdenTrabajo;
use App\Models\Pedido;
use App\Models\Presupuesto;
use App\Models\Recepcion;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    private const ANULADO = 0;

    private const PENDIENTE = 2;

    private const TERMINADO = 7;

    public function index(): View
    {
        $usuario = auth()->user();
        $puede = fn (string $slug) => $usuario->puedeAcceder($slug, 'leer');

        // Each indicator is shown only if the user's group can read the
        // module it summarises, so the dashboard never leaks data that the
        // menu would hide.
        $indicadores = collect([
            [
                'slug' => 'recepcion',
                'titulo' => 'Recepciones',
                'detalle' => 'vehículos recibidos',
                'icono' => 'fa-car',
                'tono' => 'blue',
                'valor' => fn () => Recepcion::where('id_estado', '!=', self::ANULADO)->count(),
            ],
            [
                'slug' => 'ordentrabajo',
                'titulo' => 'Órdenes de trabajo',
                'detalle' => 'en curso',
                'icono' => 'fa-wrench',
                'tono' => 'amber',
                'valor' => fn () => OrdenTrabajo::whereNotIn('id_estado', [self::ANULADO, self::TERMINADO])->count(),
            ],
            [
                'slug' => 'presupuesto',
                'titulo' => 'Presupuestos',
                'detalle' => 'pendientes de aprobación',
                'icono' => 'fa-calculator',
                'tono' => 'violet',
                'valor' => fn () => Presupuesto::where('id_estado', self::PENDIENTE)->count(),
            ],
            [
                'slug' => 'pedido',
                'titulo' => 'Pedidos de compra',
                'detalle' => 'pendientes',
                'icono' => 'fa-shopping-cart',
                'tono' => 'teal',
                'valor' => fn () => Pedido::where('id_estado', self::PENDIENTE)->count(),
            ],
            [
                'slug' => 'factura',
                'titulo' => 'Facturado este mes',
                'detalle' => Carbon::now()->translatedFormat('F Y'),
                'icono' => 'fa-file-text-o',
                'tono' => 'green',
                'moneda' => true,
                'valor' => fn () => (int) Factura::where('id_estado', '!=', self::ANULADO)
                    ->whereBetween('fecha', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                    ->sum('monto'),
            ],
            [
                'slug' => 'cliente',
                'titulo' => 'Clientes',
                'detalle' => 'registrados',
                'icono' => 'fa-users',
                'tono' => 'slate',
                'valor' => fn () => Cliente::count(),
            ],
        ])
            ->filter(fn (array $i) => $puede($i['slug']))
            ->map(function (array $i) {
                $i['valor'] = ($i['valor'])();

                return $i;
            })
            ->values();

        return view('dashboard', [
            'indicadores' => $indicadores,
            'modulos' => $usuario->menu(),
        ]);
    }
}

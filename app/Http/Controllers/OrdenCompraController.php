<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\DetalleOrdCompra;
use App\Models\DetallePedido;
use App\Models\OrdCompra;
use App\Models\Pedido;
use App\Models\Proveedor;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Orden de compra: the purchase order sent to a supplier for an approved
 * pedido (header `ord_compra` + `detalle_ord_compra`, composite PK on
 * id_ord_compra + id_material).
 *
 * Legacy reference: ordencompra_index.php / ordencompra_agregar.php /
 * ordencompra_detalles.php / orden_control.php.
 */
class OrdenCompraController extends Controller
{
    use ManejaDocumentos;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);
        $estado = $this->filtroEntero($request, 'estado');

        $ordenes = OrdCompra::with(['usuario', 'sucursal', 'estado', 'proveedor', 'pedido'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_ord_compra::text || id_pedido::text) like ?',
                ['%'.$buscar.'%']
            ))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_ord_compra')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.ordencompra.index', [
            'ordenes' => $ordenes,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
        ]);
    }

    public function create(): View
    {
        return view('modulos.ordencompra.create', $this->datosFormulario() + [
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $orden = DB::transaction(function () use ($datos, $request) {
            $orden = OrdCompra::create([
                'fecha' => $datos['fecha'],
                'id_proveedor' => $datos['id_proveedor'],
                'id_pedido' => $datos['id_pedido'],
                'id_sucursal' => $datos['id_sucursal'],
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($orden->id_ord_compra, $datos['detalles']);

            return $orden;
        });

        return redirect()
            ->route('ordencompra.index')
            ->with('status', "Orden de compra Nro. {$orden->id_ord_compra} registrada correctamente.");
    }

    public function edit(OrdCompra $ordencompra): View
    {
        return view('modulos.ordencompra.edit', $this->datosFormulario($ordencompra) + [
            'ordencompra' => $ordencompra,
            'detalles' => DetalleOrdCompra::where('id_ord_compra', $ordencompra->id_ord_compra)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'cantidad' => (int) $d->cantidad,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, OrdCompra $ordencompra): RedirectResponse
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $ordencompra) {
            $ordencompra->update([
                'fecha' => $datos['fecha'],
                'id_proveedor' => $datos['id_proveedor'],
                'id_pedido' => $datos['id_pedido'],
                'id_sucursal' => $datos['id_sucursal'],
            ]);

            DetalleOrdCompra::where('id_ord_compra', $ordencompra->id_ord_compra)->delete();
            $this->guardarDetalles($ordencompra->id_ord_compra, $datos['detalles']);
        });

        return redirect()
            ->route('ordencompra.index')
            ->with('status', "Orden de compra Nro. {$ordencompra->id_ord_compra} actualizada correctamente.");
    }

    /**
     * Soft cancel: `factura_compra` rows point back at the orden, so a hard
     * delete would break existing invoices. The header has an id_estado FK, so
     * we move it to ANULADO like the other purchasing documents.
     */
    public function destroy(OrdCompra $ordencompra): RedirectResponse
    {
        $ordencompra->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()
            ->route('ordencompra.index')
            ->with('status', "Orden de compra Nro. {$ordencompra->id_ord_compra} anulada correctamente.");
    }

    /** @param array<int, array<string, mixed>> $detalles */
    private function guardarDetalles(int $idOrden, array $detalles): void
    {
        foreach ($detalles as $fila) {
            DetalleOrdCompra::create([
                'id_ord_compra' => $idOrden,
                'id_material' => (int) $fila['id_material'],
                'cantidad' => (int) $fila['cantidad'],
                // Flag set by the factura de compra module once the line is invoiced.
                'det_factura' => false,
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function datosFormulario(?OrdCompra $orden = null): array
    {
        // Legacy ordencompra_agregar.php only offers pedidos still PENDIENTE;
        // when editing we also keep the pedido already referenced.
        $pedidos = Pedido::query()
            ->where('id_estado', self::ESTADO_PENDIENTE)
            ->when($orden, fn ($q) => $q->orWhere('id_pedido', $orden->id_pedido))
            ->orderByDesc('id_pedido')
            ->get();

        // Lets the form offer "traer líneas del pedido" without an extra request.
        $lineasPedido = DetallePedido::whereIn('id_pedido', $pedidos->pluck('id_pedido'))
            ->orderBy('id_material')
            ->get()
            ->groupBy('id_pedido')
            ->map(fn ($filas) => $filas->map(fn ($d) => [
                'id_material' => (int) $d->id_material,
                'cantidad' => (int) $d->cantidad,
            ])->values());

        return [
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'proveedores' => Proveedor::orderBy('prov_razon_social')->get(),
            'pedidos' => $pedidos,
            'lineasPedido' => $lineasPedido,
            'materiales' => $this->materialesParaJs(),
        ];
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'id_proveedor' => ['required', 'integer', 'exists:proveedor,id_proveedor'],
            'id_pedido' => ['required', 'integer', 'exists:pedido,id_pedido'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [], [
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.cantidad' => 'cantidad',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material']);

        return $datos;
    }
}

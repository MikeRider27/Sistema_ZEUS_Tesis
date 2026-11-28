<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\Deposito;
use App\Models\DetalleCompra;
use App\Models\DetalleNcreditocomp;
use App\Models\FacturaCompra;
use App\Models\NotaCreditocomp;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Nota de crédito de compra: supplier credit note that reduces what we owe on a
 * factura de compra (header `nota_creditocomp` + `detalle_ncreditocomp`,
 * composite PK on id_ncredcomp + id_material + id_deposito).
 *
 * The legacy system never implemented this module — creditocompra_control.php
 * is an empty stub and creditocompra_index.php is a copy of pedido_index.php
 * that queries the `vpedido` view — so the CRUD here is built from the live
 * schema, using facturacompra/ajuste as the structural pattern.
 */
class CreditoCompraController extends Controller
{
    use ManejaDocumentos;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);
        $estado = $this->filtroEntero($request, 'estado');

        $notas = NotaCreditocomp::with(['facturaCompra.proveedor', 'estado', 'sucursal', 'usuario'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_ncredcomp::text || numero::text || upper(motivo)) like upper(?)',
                ['%'.$buscar.'%']
            ))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_ncredcomp')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.creditocompra.index', [
            'notas' => $notas,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
        ]);
    }

    public function create(): View
    {
        return view('modulos.creditocompra.create', $this->datosFormulario() + [
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $nota = DB::transaction(function () use ($datos, $request) {
            $nota = NotaCreditocomp::create([
                'fecha' => $datos['fecha'],
                'numero' => $datos['numero'],
                'motivo' => $datos['motivo'],
                'id_compra' => $datos['id_compra'],
                'id_sucursal' => $datos['id_sucursal'],
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($nota->id_ncredcomp, $datos['detalles']);

            return $nota;
        });

        return redirect()
            ->route('creditocompra.index')
            ->with('status', "Nota de crédito Nro. {$nota->numero} registrada correctamente.");
    }

    public function edit(NotaCreditocomp $creditocompra): View
    {
        return view('modulos.creditocompra.edit', $this->datosFormulario() + [
            'creditocompra' => $creditocompra,
            'detalles' => DetalleNcreditocomp::where('id_ncredcomp', $creditocompra->id_ncredcomp)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'id_deposito' => $d->id_deposito,
                    'cantidad' => (int) $d->cantidad,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, NotaCreditocomp $creditocompra): RedirectResponse
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $creditocompra) {
            $creditocompra->update([
                'fecha' => $datos['fecha'],
                'numero' => $datos['numero'],
                'motivo' => $datos['motivo'],
                'id_compra' => $datos['id_compra'],
                'id_sucursal' => $datos['id_sucursal'],
            ]);

            DetalleNcreditocomp::where('id_ncredcomp', $creditocompra->id_ncredcomp)->delete();
            $this->guardarDetalles($creditocompra->id_ncredcomp, $datos['detalles']);
        });

        return redirect()
            ->route('creditocompra.index')
            ->with('status', "Nota de crédito Nro. {$creditocompra->numero} actualizada correctamente.");
    }

    /**
     * Soft cancel: `nota_creditocomp` has an id_estado FK to the shared
     * `estado` lookup, and the note is a fiscal document tied to a factura de
     * compra, so it is moved to ANULADO rather than deleted.
     */
    public function destroy(NotaCreditocomp $creditocompra): RedirectResponse
    {
        $creditocompra->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()
            ->route('creditocompra.index')
            ->with('status', "Nota de crédito Nro. {$creditocompra->numero} anulada correctamente.");
    }

    /** @param array<int, array<string, mixed>> $detalles */
    private function guardarDetalles(int $idNota, array $detalles): void
    {
        foreach ($detalles as $fila) {
            $idMaterial = (int) $fila['id_material'];
            $idDeposito = (int) $fila['id_deposito'];

            // FK detalle_ncreditocomp -> stock(id_material, id_deposito).
            // The note records the returned/credited quantity per depósito but
            // does not move stock balances on its own: the legacy system never
            // defined that movement and the physical return is booked through
            // an ajuste de inventario.
            $this->asegurarStock($idMaterial, $idDeposito);

            DetalleNcreditocomp::create([
                'id_ncredcomp' => $idNota,
                'id_material' => $idMaterial,
                'id_deposito' => $idDeposito,
                'cantidad' => (int) $fila['cantidad'],
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function datosFormulario(): array
    {
        $facturas = FacturaCompra::with('proveedor')
            ->where('id_estado', '!=', self::ESTADO_ANULADO)
            ->orderByDesc('id_compra')
            ->get();

        $lineasFactura = DetalleCompra::whereIn('id_compra', $facturas->pluck('id_compra'))
            ->orderBy('id_material')
            ->get()
            ->groupBy('id_compra')
            ->map(fn ($filas) => $filas->map(fn ($d) => [
                'id_material' => (int) $d->id_material,
                'cantidad' => (int) $d->cantidad,
            ])->values());

        return [
            'facturas' => $facturas,
            'lineasFactura' => $lineasFactura,
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'depositos' => Deposito::with('sucursal')->orderBy('depo_des')->get(),
            'materiales' => $this->materialesParaJs(),
        ];
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'numero' => ['required', 'integer', 'min:1'],
            'motivo' => ['required', 'string', 'max:255'],
            'id_compra' => ['required', 'integer', 'exists:factura_compra,id_compra'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.id_deposito' => ['required', 'integer', 'exists:deposito,id_deposito'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [], [
            'numero' => 'Nro. de nota',
            'id_compra' => 'factura de compra',
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.id_deposito' => 'depósito',
            'detalles.*.cantidad' => 'cantidad',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        // Composite PK is (id_ncredcomp, id_material, id_deposito).
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material', 'id_deposito']);

        return $datos;
    }
}

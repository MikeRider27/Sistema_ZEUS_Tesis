<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\CuentasApagar;
use App\Models\DetalleCompra;
use App\Models\DetalleOrdCompra;
use App\Models\FacturaCompra;
use App\Models\IvaCompra;
use App\Models\Material;
use App\Models\OrdCompra;
use App\Models\Proveedor;
use App\Models\Sucursal;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Factura de compra: the supplier invoice booked against an orden de compra
 * (header `factura_compra` + `detalle_compra`, composite PK on
 * id_compra + id_material, plus the `iva_compra` tax book entry).
 *
 * Legacy reference: facturacompra_index.php / facturacompra_agregar.php /
 * facturacompra_control.php.
 */
class FacturaCompraController extends Controller
{
    use ManejaDocumentos;

    /** `impuesto` rows: 1 = Gravada 5%, 2 = Gravada 10%, 3 = Exenta. */
    private const IMPUESTO_5 = 1;

    private const IMPUESTO_10 = 2;

    /** Prices in `material.precio` are VAT-inclusive (IVA incluido). */
    private const DIVISOR_IVA_10 = 11;

    private const DIVISOR_IVA_5 = 21;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);
        $estado = $this->filtroEntero($request, 'estado');

        $facturas = FacturaCompra::with(['proveedor', 'estado', 'sucursal', 'usuario', 'ivaCompras'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_compra || upper(nrofactura) || upper(tipo)) like upper(?)',
                ['%'.$buscar.'%']
            ))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_compra')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.facturacompra.index', [
            'facturas' => $facturas,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
        ]);
    }

    public function create(): View
    {
        return view('modulos.facturacompra.create', $this->datosFormulario() + [
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $factura = DB::transaction(function () use ($datos, $request) {
            $factura = FacturaCompra::create($this->camposCabecera($datos) + [
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($factura, $datos['detalles']);
            $this->guardarCuentasApagar($factura);

            return $factura;
        });

        return redirect()
            ->route('facturacompra.index')
            ->with('status', "Factura de compra Nro. {$factura->nrofactura} registrada correctamente.");
    }

    public function edit(FacturaCompra $facturacompra): View
    {
        return view('modulos.facturacompra.edit', $this->datosFormulario() + [
            'facturacompra' => $facturacompra,
            'detalles' => DetalleCompra::where('id_compra', $facturacompra->id_compra)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'cantidad' => (int) $d->cantidad,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, FacturaCompra $facturacompra): RedirectResponse
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $facturacompra) {
            $facturacompra->update($this->camposCabecera($datos));

            DetalleCompra::where('id_compra', $facturacompra->id_compra)->delete();
            IvaCompra::where('id_compra', $facturacompra->id_compra)->delete();
            CuentasApagar::where('id_compra', $facturacompra->id_compra)->delete();

            $this->guardarDetalles($facturacompra, $datos['detalles']);
            $this->guardarCuentasApagar($facturacompra);
        });

        return redirect()
            ->route('facturacompra.index')
            ->with('status', "Factura de compra Nro. {$facturacompra->nrofactura} actualizada correctamente.");
    }

    /**
     * Soft cancel: `cuentas_apagar`, `nota_creditocomp` and `nota_debitocomp`
     * all reference the invoice, and the tax book entry in `iva_compra` must
     * survive for the period's reporting, so we move it to ANULADO instead of
     * deleting anything. The outstanding payable installments are cancelled
     * along with it so they stop appearing as owed.
     */
    public function destroy(FacturaCompra $facturacompra): RedirectResponse
    {
        DB::transaction(function () use ($facturacompra) {
            $facturacompra->update(['id_estado' => self::ESTADO_ANULADO]);

            CuentasApagar::where('id_compra', $facturacompra->id_compra)
                ->update(['estado' => 'ANULADO']);
        });

        return redirect()
            ->route('facturacompra.index')
            ->with('status', "Factura de compra Nro. {$facturacompra->nrofactura} anulada correctamente.");
    }

    /**
     * Writes the detail lines and the derived `iva_compra` entry. Totals are
     * recomputed here from `material.precio` and the material's `impuesto`, so
     * whatever the browser displayed is never trusted.
     *
     * @param  array<int, array<string, mixed>>  $detalles
     */
    private function guardarDetalles(FacturaCompra $factura, array $detalles): void
    {
        foreach ($detalles as $fila) {
            DetalleCompra::create([
                'id_compra' => $factura->id_compra,
                'id_material' => (int) $fila['id_material'],
                'cantidad' => (int) $fila['cantidad'],
            ]);
        }

        $totales = $this->calcularTotales($detalles);

        IvaCompra::create([
            'id_compra' => $factura->id_compra,
            'fecha' => $factura->fecha,
            'tipo' => $factura->tipo,
            'numero' => $factura->nrofactura,
            'importe_total' => $totales['importe_total'],
            // imp_siva  = importe gravado (IVA incluido)
            // imp_siniva = importe exento (no lleva IVA)
            'imp_siva' => $totales['gravado'],
            'imp_siniva' => $totales['exento'],
            'iva10' => $totales['iva10'],
            'iva5' => $totales['iva5'],
            'gravados_exentos' => $totales['clasificacion'],
        ]);
    }

    /**
     * Payable installments in `cuentas_apagar` — the purchase-side mirror of
     * `FacturaController::guardarCuotas()`. Its primary key is composite
     * (id_ctapagar, id_compra) rather than a single sequence, so id_ctapagar
     * is just the installment number (1..cantcuota) within this purchase.
     * A "Contado" invoice still gets one installment so it shows up as
     * payable; there is no payment-recording module for the purchase side
     * (unlike Cobros for sales), so this is bookkeeping only.
     */
    private function guardarCuentasApagar(FacturaCompra $factura): void
    {
        $total = (int) IvaCompra::where('id_compra', $factura->id_compra)->value('importe_total');
        $cuotas = $factura->tipo === 'Credito' ? max(1, (int) $factura->cantcuota) : 1;
        $intervaloDias = $factura->tipo === 'Credito' ? max(0, (int) $factura->intervalo) : 0;

        $base = intdiv($total, $cuotas);
        $resto = $total - ($base * $cuotas);
        $fecha = Carbon::parse($factura->fecha);

        for ($i = 1; $i <= $cuotas; $i++) {
            $monto = $base + ($i === $cuotas ? $resto : 0);

            CuentasApagar::create([
                'id_ctapagar' => $i,
                'id_compra' => $factura->id_compra,
                'saldo' => $monto,
                'estado' => 'PENDIENTE',
                'monto' => $monto,
                'vencimiento' => $i === $cuotas
                    ? $factura->vencimiento
                    : $fecha->copy()->addDays($intervaloDias * $i)->toDateString(),
            ]);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $detalles
     * @return array<string, mixed>
     */
    private function calcularTotales(array $detalles): array
    {
        $materiales = Material::whereIn('id_material', array_column($detalles, 'id_material'))
            ->get()
            ->keyBy('id_material');

        $gravado10 = 0;
        $gravado5 = 0;
        $exento = 0;
        $iva10 = 0;
        $iva5 = 0;

        foreach ($detalles as $fila) {
            $material = $materiales[(int) $fila['id_material']] ?? null;

            if (! $material) {
                continue;
            }

            $bruto = (int) $material->precio * (int) $fila['cantidad'];

            if ((int) $material->id_impuesto === self::IMPUESTO_10) {
                $gravado10 += $bruto;
                $iva10 += $bruto / self::DIVISOR_IVA_10;
            } elseif ((int) $material->id_impuesto === self::IMPUESTO_5) {
                $gravado5 += $bruto;
                $iva5 += $bruto / self::DIVISOR_IVA_5;
            } else {
                $exento += $bruto;
            }
        }

        $gravado = $gravado10 + $gravado5;

        $clasificacion = match (true) {
            $gravado > 0 && $exento > 0 => 'GRAVADO/EXENTO',
            $exento > 0 => 'EXENTO',
            default => 'GRAVADO',
        };

        return [
            'gravado10' => $gravado10,
            'gravado5' => $gravado5,
            'gravado' => $gravado,
            'exento' => $exento,
            'iva10' => round($iva10, 2),
            'iva5' => round($iva5, 2),
            'importe_total' => $gravado + $exento,
            'clasificacion' => $clasificacion,
        ];
    }

    /**
     * @param  array<string, mixed>  $datos
     * @return array<string, mixed>
     */
    private function camposCabecera(array $datos): array
    {
        $esContado = $datos['tipo'] === 'Contado';

        return [
            'fecha' => $datos['fecha'],
            'vencimiento' => $esContado ? $datos['fecha'] : $datos['vencimiento'],
            'nrofactura' => $datos['nrofactura'],
            'timbprov' => $datos['timbprov'],
            'tipo' => $datos['tipo'],
            'cantcuota' => $esContado ? 1 : (int) $datos['cantcuota'],
            'intervalo' => $esContado ? '0' : (string) $datos['intervalo'],
            'id_proveedor' => $datos['id_proveedor'],
            'id_ord_compra' => $datos['id_ord_compra'],
            'id_sucursal' => $datos['id_sucursal'],
        ];
    }

    /** @return array<string, mixed> */
    private function datosFormulario(): array
    {
        $ordenes = OrdCompra::with('proveedor')
            ->where('id_estado', '!=', self::ESTADO_ANULADO)
            ->orderByDesc('id_ord_compra')
            ->get();

        $lineasOrden = DetalleOrdCompra::whereIn('id_ord_compra', $ordenes->pluck('id_ord_compra'))
            ->orderBy('id_material')
            ->get()
            ->groupBy('id_ord_compra')
            ->map(fn ($filas) => $filas->map(fn ($d) => [
                'id_material' => (int) $d->id_material,
                'cantidad' => (int) $d->cantidad,
            ])->values());

        return [
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'proveedores' => Proveedor::orderBy('prov_razon_social')->get(),
            'ordenes' => $ordenes,
            'lineasOrden' => $lineasOrden,
            'materiales' => $this->materialesParaJs(),
        ];
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'nrofactura' => ['required', 'string', 'max:30'],
            'timbprov' => ['required', 'string', 'max:30'],
            'tipo' => ['required', 'in:Contado,Credito'],
            // A "Contado" invoice has no instalment plan, so the credit fields
            // are dropped outright instead of validated: the form still posts
            // whatever was typed before the condition was switched.
            'cantcuota' => ['exclude_if:tipo,Contado', 'required', 'integer', 'min:1', 'max:60'],
            'intervalo' => ['exclude_if:tipo,Contado', 'required', 'string', 'max:10'],
            'vencimiento' => ['exclude_if:tipo,Contado', 'required', 'date', 'after_or_equal:fecha'],
            'id_proveedor' => ['required', 'integer', 'exists:proveedor,id_proveedor'],
            'id_ord_compra' => ['required', 'integer', 'exists:ord_compra,id_ord_compra'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [], [
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.cantidad' => 'cantidad',
            'nrofactura' => 'Nro. de factura',
            'timbprov' => 'timbrado del proveedor',
            'cantcuota' => 'cantidad de cuotas',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material']);

        return $datos;
    }
}

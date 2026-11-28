<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\CuentasAcobrar;
use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\Impuesto;
use App\Models\IvaVenta;
use App\Models\Piezas;
use App\Models\Presupuesto;
use App\Models\Timbrado;
use App\Services\Sifen\FacturacionElectronica;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Factura de venta (cabecera `factura` + detalle `detalle_factura`).
 *
 * El modulo legacy nunca se implemento (factura_control.php es un stub de
 * 194 bytes y factura_index.php es una copia del listado de compras), por lo
 * que la logica se construye sobre el esquema real.
 *
 * Reglas de negocio implementadas:
 *  - Los precios de `piezas.pie_precio` se toman del servidor; el total nunca
 *    se acepta del cliente.
 *  - El IVA se calcula por linea segun `impuesto.imp_des` ("Gravada 5%",
 *    "Gravada 10%", "Exenta"). Los precios son IVA incluido (practica PY),
 *    por lo que el IVA de una linea gravada al N% es subtotal * N / (100 + N).
 *  - `detalle_factura` tiene PK compuesta (id_factura, id_piezas): las lineas
 *    repetidas de la misma pieza se consolidan sumando cantidades.
 *  - Se genera una fila en `iva_venta` (libro de ventas) por factura.
 *  - Se generan las cuotas en `cuentas_acobrar`: 1 cuota vencida el mismo dia
 *    para Contado, `cantcuota` cuotas cada `intervalo` dias para Credito.
 *  - El numero de factura sale del timbrado (`tim_actual` + 1) y se actualiza
 *    el timbrado dentro de la transaccion.
 *  - Factura electronica: despues de guardar, se registra para la SIFEN
 *    (App\Services\Sifen). Sin integracion queda "Pendiente de integracion
 *    con la SIFEN"; la venta nunca se bloquea por la SIFEN.
 */
class FacturaController extends Controller
{
    public function __construct(private FacturacionElectronica $sifen) {}

    private const ESTADO_ANULADO = 0;
    private const ESTADO_VIGENTE = 1;
    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $facturas = Factura::with(['cliente', 'estado', 'timbrado', 'sucursal', 'usuario', 'facturaElectronica'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_factura::text || nro_factura::text || upper(tipo) || fecha::text) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderByDesc('id_factura')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.factura.index', compact('facturas', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.factura.form', $this->datosFormulario() + [
            'factura' => new Factura([
                'fecha' => Carbon::now()->toDateString(),
                'tipo' => 'Contado',
                'intervalo' => '30',
                'cantcuota' => 1,
            ]),
            'detalles' => collect(),
            'accion' => 'crear',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);

        $factura = DB::transaction(function () use ($data, $request) {
            $timbrado = Timbrado::where('id_timbrado', $data['id_timbrado'])->lockForUpdate()->firstOrFail();
            $nro = ((int) $timbrado->tim_actual) + 1;

            if ((int) $timbrado->tim_ultimo > 0 && $nro > (int) $timbrado->tim_ultimo) {
                abort(422, 'El timbrado seleccionado agotó su rango de numeración.');
            }

            $lineas = $this->calcularLineas($data['detalles']);

            $factura = Factura::create([
                'nro_factura' => $nro,
                'id_timbrado' => $timbrado->id_timbrado,
                'fecha' => $data['fecha'],
                'intervalo' => (string) $data['intervalo'],
                'cantcuota' => $data['cantcuota'],
                'id_usu' => $request->user()->id_usu,
                'tipo' => $data['tipo'],
                'monto' => $lineas['total'],
                'id_estado' => self::ESTADO_VIGENTE,
                'id_presupuesto' => $data['id_presupuesto'],
                'id_cliente' => $data['id_cliente'],
                'id_sucursal' => $request->user()->id_sucursal,
            ]);

            $timbrado->update(['tim_actual' => (string) $nro]);

            $this->guardarDetalles($factura, $lineas);
            $this->guardarCuotas($factura);

            return $factura;
        });

        // Electronic invoice: queued for SIFEN, or marked pending while
        // there's no integration. Never blocks the sale.
        $sifen = $this->sifen->registrar($factura);

        return redirect()
            ->route('factura.index')
            ->with('status', "Factura Nº {$factura->nro_factura} registrada correctamente (total ".number_format((int) $factura->monto, 0, ',', '.').'). SIFEN: '.$sifen->estado->etiqueta().'.');
    }

    public function show(Factura $factura): View
    {
        $factura->load(['cliente', 'estado', 'timbrado', 'sucursal', 'usuario', 'ivaVentas', 'cuentasAcobrares.estado', 'facturaElectronica']);

        $detalles = DetalleFactura::with('piezas.impuesto')
            ->where('id_factura', $factura->id_factura)
            ->get();

        return view('modulos.factura.show', compact('factura', 'detalles'));
    }

    public function edit(Factura $factura): View
    {
        if ((int) $factura->id_estado === self::ESTADO_ANULADO) {
            abort(403, 'No se puede editar una factura anulada.');
        }

        if ($this->tieneCobros($factura)) {
            abort(403, 'No se puede editar la factura: ya tiene cobros registrados.');
        }

        $detalles = DetalleFactura::with('piezas')
            ->where('id_factura', $factura->id_factura)
            ->get();

        return view('modulos.factura.form', $this->datosFormulario() + [
            'factura' => $factura,
            'detalles' => $detalles,
            'accion' => 'editar',
        ]);
    }

    public function update(Request $request, Factura $factura): RedirectResponse
    {
        if ((int) $factura->id_estado === self::ESTADO_ANULADO) {
            return back()->withErrors(['id_factura' => 'No se puede editar una factura anulada.']);
        }

        if ($this->tieneCobros($factura)) {
            return back()->withErrors(['id_factura' => 'No se puede editar la factura: ya tiene cobros registrados.']);
        }

        $data = $this->validar($request);

        DB::transaction(function () use ($data, $factura) {
            $lineas = $this->calcularLineas($data['detalles']);

            $factura->update([
                'fecha' => $data['fecha'],
                'intervalo' => (string) $data['intervalo'],
                'cantcuota' => $data['cantcuota'],
                'tipo' => $data['tipo'],
                'monto' => $lineas['total'],
                'id_presupuesto' => $data['id_presupuesto'],
                'id_cliente' => $data['id_cliente'],
            ]);

            // PK compuesta: se borran y se reinsertan las lineas.
            DetalleFactura::where('id_factura', $factura->id_factura)->delete();
            IvaVenta::where('id_factura', $factura->id_factura)->delete();
            CuentasAcobrar::where('id_factura', $factura->id_factura)->delete();

            $this->guardarDetalles($factura, $lineas);
            $this->guardarCuotas($factura->refresh());
        });

        $this->sifen->registrar($factura);

        return redirect()
            ->route('factura.index')
            ->with('status', "Factura Nº {$factura->nro_factura} actualizada correctamente.");
    }

    /**
     * Anulacion (soft): la factura es un documento fiscal referenciado por
     * `iva_venta`, `detalle_factura` y `cuentas_acobrar`, asi que se marca
     * id_estado = 0 (ANULADO) junto con sus cuotas, en lugar de borrarla.
     */
    public function destroy(Factura $factura): RedirectResponse
    {
        if ((int) $factura->id_estado === self::ESTADO_ANULADO) {
            return back()->withErrors(['id_factura' => 'La factura ya está anulada.']);
        }

        if ($this->tieneCobros($factura)) {
            return back()->withErrors(['id_factura' => 'No se puede anular la factura: tiene cobros vigentes.']);
        }

        DB::transaction(function () use ($factura) {
            $factura->update(['id_estado' => self::ESTADO_ANULADO]);
            CuentasAcobrar::where('id_factura', $factura->id_factura)
                ->update(['id_estado' => self::ESTADO_ANULADO]);
        });

        $this->sifen->anular($factura);

        return back()->with('status', "Factura Nº {$factura->nro_factura} anulada correctamente.");
    }

    // ------------------------------------------------------------------ //

    private function datosFormulario(): array
    {
        return [
            'clientes' => Cliente::orderBy('cli_nombre')->get(),
            'timbrados' => Timbrado::orderBy('id_timbrado')->get(),
            'presupuestos' => Presupuesto::with('cliente')->orderByDesc('id_presupuesto')->get(),
            'piezas' => Piezas::with('impuesto')->orderBy('pie_descripcion')->get(),
            'impuestos' => Impuesto::orderBy('id_impuesto')->get(),
        ];
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'fecha' => ['required', 'date'],
            'tipo' => ['required', 'string', 'in:Contado,Credito'],
            'intervalo' => ['required', 'integer', 'min:0', 'max:365'],
            'cantcuota' => ['required', 'integer', 'min:1', 'max:60'],
            'id_timbrado' => ['required', 'integer', 'exists:timbrado,id_timbrado'],
            'id_cliente' => ['required', 'integer', 'exists:cliente,id_cliente'],
            'id_presupuesto' => ['required', 'integer', 'exists:presupuesto,id_presupuesto'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_piezas' => ['required', 'integer', 'exists:piezas,id_piezas'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [], [
            'detalles' => 'detalle de la factura',
            'detalles.*.id_piezas' => 'pieza',
            'detalles.*.cantidad' => 'cantidad',
        ]);
    }

    /**
     * Recalcula totales e IVA desde cero con los precios de la base, y
     * consolida cantidades por pieza (PK compuesta en detalle_factura).
     *
     * @param  array<int, array{id_piezas: int, cantidad: int}>  $detalles
     * @return array{lineas: array<int, int>, total: int, exenta: int, iva5: int, iva10: int}
     */
    private function calcularLineas(array $detalles): array
    {
        $cantidades = [];
        foreach ($detalles as $linea) {
            $id = (int) $linea['id_piezas'];
            $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $linea['cantidad'];
        }

        $piezas = Piezas::with('impuesto')->whereIn('id_piezas', array_keys($cantidades))->get()->keyBy('id_piezas');

        $total = 0;
        $exenta = 0;
        $iva5 = 0;
        $iva10 = 0;

        foreach ($cantidades as $id => $cantidad) {
            $pieza = $piezas->get($id);
            if (! $pieza) {
                abort(422, 'Pieza inexistente en el detalle.');
            }

            $subtotal = (int) $pieza->pie_precio * $cantidad;
            $total += $subtotal;

            $tasa = $this->tasaImpuesto($pieza->impuesto?->imp_des);

            if ($tasa === 0) {
                $exenta += $subtotal;
                continue;
            }

            // Precio IVA incluido: iva = subtotal * tasa / (100 + tasa).
            $iva = (int) round($subtotal * $tasa / (100 + $tasa));

            if ($tasa === 5) {
                $iva5 += $iva;
            } else {
                $iva10 += $iva;
            }
        }

        return [
            'lineas' => $cantidades,
            'total' => $total,
            'exenta' => $exenta,
            'iva5' => $iva5,
            'iva10' => $iva10,
        ];
    }

    /** "Gravada 10%" -> 10, "Gravada 5%" -> 5, "Exenta"/null -> 0. */
    private function tasaImpuesto(?string $descripcion): int
    {
        if (! $descripcion) {
            return 0;
        }

        return preg_match('/(\d+)\s*%/', $descripcion, $m) ? (int) $m[1] : 0;
    }

    /** @param array{lineas: array<int, int>, total: int, exenta: int, iva5: int, iva10: int} $lineas */
    private function guardarDetalles(Factura $factura, array $lineas): void
    {
        foreach ($lineas['lineas'] as $idPieza => $cantidad) {
            DetalleFactura::create([
                'id_factura' => $factura->id_factura,
                'id_piezas' => $idPieza,
                'cantidad' => $cantidad,
            ]);
        }

        IvaVenta::create([
            'id_factura' => $factura->id_factura,
            'fecha' => $factura->fecha,
            'tipo' => $factura->tipo,
            'numero' => (string) $factura->nro_factura,
            'importe_total' => $lineas['total'],
            'imp_siniva' => $lineas['exenta'],
            'iva10' => $lineas['iva10'],
            'iva5' => $lineas['iva5'],
            'imp_iva' => $lineas['iva10'] + $lineas['iva5'],
        ]);
    }

    /**
     * Cuotas en `cuentas_acobrar`. Una factura Contado genera una sola cuota
     * con vencimiento el mismo dia (para que el cajero pueda registrar el
     * cobro desde el modulo Cobros); una factura Credito genera `cantcuota`
     * cuotas separadas por `intervalo` dias.
     */
    private function guardarCuotas(Factura $factura): void
    {
        $total = (int) $factura->monto;
        $cuotas = $factura->tipo === 'Credito' ? max(1, (int) $factura->cantcuota) : 1;
        $intervalo = $factura->tipo === 'Credito' ? max(0, (int) $factura->intervalo) : 0;

        $base = intdiv($total, $cuotas);
        $resto = $total - ($base * $cuotas);
        $fecha = Carbon::parse($factura->fecha);

        for ($i = 1; $i <= $cuotas; $i++) {
            $monto = $base + ($i === $cuotas ? $resto : 0);

            CuentasAcobrar::create([
                'saldo' => $monto,
                'id_estado' => self::ESTADO_PENDIENTE,
                'monto' => $monto,
                'vencimiento' => $fecha->copy()->addDays($intervalo * $i)->toDateString(),
                'id_factura' => $factura->id_factura,
            ]);
        }
    }

    private function tieneCobros(Factura $factura): bool
    {
        return DB::table('cobros')
            ->join('cuentas_acobrar', 'cuentas_acobrar.id_ctacobrar', '=', 'cobros.id_ctacobrar')
            ->where('cuentas_acobrar.id_factura', $factura->id_factura)
            ->where('cobros.id_estado', '<>', self::ESTADO_ANULADO)
            ->exists();
    }
}

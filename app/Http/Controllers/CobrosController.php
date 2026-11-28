<?php

namespace App\Http\Controllers;

use App\Models\Aperturacierrecaja;
use App\Models\Banco;
use App\Models\Cobros;
use App\Models\CuentasAcobrar;
use App\Models\Formapago;
use App\Models\Tarjetas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Cobros sobre cuentas a cobrar.
 *
 * El modulo legacy nunca se implemento (cobros_control.php es un stub de 194
 * bytes y cobros_index.php es una copia del listado de pedidos).
 *
 * Nota de esquema: la tabla `cobros` NO tiene columna de importe. El importe
 * cobrado es, por diseño de la base, el `monto` de la cuota (`cuentas_acobrar`)
 * que se salda, por lo que un cobro cancela la cuota completa: saldo -> 0 y
 * id_estado -> 7 (TERMINADO). Una factura a credito genera una cuota por cada
 * `cantcuota`, de modo que los pagos parciales se modelan cobrando cuota a
 * cuota. Anular el cobro devuelve la cuota a PENDIENTE con su saldo original.
 */
class CobrosController extends Controller
{
    private const ESTADO_ANULADO = 0;
    private const ESTADO_VIGENTE = 1;
    private const ESTADO_PENDIENTE = 2;
    private const ESTADO_ABIERTA = 4;
    private const ESTADO_COBRADA = 7;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $cobros = Cobros::with([
            'cuentasAcobrar.factura.cliente',
            'formapago',
            'aperturacierrecaja.caja',
            'usuario',
            'estado',
            'tarjetas',
            'banco',
        ])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_cobros || upper(referencia) || fecha::text) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderByDesc('id_cobros')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.cobros.index', [
            'cobros' => $cobros,
            'buscar' => $buscar,
            'cuentas' => $this->cuentasCobrables(),
            'aperturas' => Aperturacierrecaja::with('caja')
                ->where('id_estado', self::ESTADO_ABIERTA)
                ->orderByDesc('id_apcica')
                ->get(),
            'formas' => Formapago::orderBy('id_forma')->get(),
            'tarjetas' => Tarjetas::orderBy('id_tarjetas')->get(),
            'bancos' => Banco::orderBy('id_banco')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_ctacobrar' => ['required', 'integer', 'exists:cuentas_acobrar,id_ctacobrar'],
            'id_apcica' => ['required', 'integer', 'exists:aperturacierrecaja,id_apcica'],
            'id_forma' => ['required', 'integer', 'exists:formapago,id_forma'],
            'id_tarjetas' => ['required', 'integer', 'exists:tarjetas,id_tarjetas'],
            'id_banco' => ['required', 'integer', 'exists:banco,id_banco'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        $apertura = Aperturacierrecaja::findOrFail($data['id_apcica']);

        if ((int) $apertura->id_estado !== self::ESTADO_ABIERTA) {
            return back()->withErrors(['id_apcica' => 'La caja seleccionada no está abierta.'])->withInput();
        }

        try {
            $cobro = DB::transaction(function () use ($data, $request) {
                $cuenta = CuentasAcobrar::where('id_ctacobrar', $data['id_ctacobrar'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $cuenta->id_estado === self::ESTADO_ANULADO) {
                    throw new \RuntimeException('La cuenta a cobrar está anulada.');
                }

                if ((int) $cuenta->saldo <= 0) {
                    throw new \RuntimeException('La cuota seleccionada ya se encuentra cobrada.');
                }

                $cobro = Cobros::create([
                    'id_forma' => $data['id_forma'],
                    'id_ctacobrar' => $cuenta->id_ctacobrar,
                    'id_apcica' => $data['id_apcica'],
                    'id_usu' => $request->user()->id_usu,
                    'id_estado' => self::ESTADO_VIGENTE,
                    'id_tarjetas' => $data['id_tarjetas'],
                    'id_banco' => $data['id_banco'],
                    'fecha' => Carbon::now()->format('Y-m-d H:i:s'),
                    'referencia' => $data['referencia'] ?? '',
                ]);

                $cuenta->update([
                    'saldo' => 0,
                    'id_estado' => self::ESTADO_COBRADA,
                ]);

                return $cobro;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['id_ctacobrar' => $e->getMessage()])->withInput();
        }

        return back()->with('status', "Cobro Nº {$cobro->id_cobros} registrado y cuota saldada correctamente.");
    }

    /**
     * Solo se editan los datos instrumentales del cobro (forma de pago,
     * tarjeta, banco, referencia, caja). La cuota cobrada no se cambia: para
     * eso se anula el cobro y se registra uno nuevo.
     */
    public function update(Request $request, Cobros $cobro): RedirectResponse
    {
        if ((int) $cobro->id_estado === self::ESTADO_ANULADO) {
            return back()->withErrors(['id_cobros' => 'No se puede editar un cobro anulado.']);
        }

        $data = $request->validate([
            'id_apcica' => ['required', 'integer', 'exists:aperturacierrecaja,id_apcica'],
            'id_forma' => ['required', 'integer', 'exists:formapago,id_forma'],
            'id_tarjetas' => ['required', 'integer', 'exists:tarjetas,id_tarjetas'],
            'id_banco' => ['required', 'integer', 'exists:banco,id_banco'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        $cobro->update([
            'id_apcica' => $data['id_apcica'],
            'id_forma' => $data['id_forma'],
            'id_tarjetas' => $data['id_tarjetas'],
            'id_banco' => $data['id_banco'],
            'referencia' => $data['referencia'] ?? '',
        ]);

        return back()->with('status', "Cobro Nº {$cobro->id_cobros} actualizado correctamente.");
    }

    /**
     * Anulacion (soft): `cobros` tiene id_estado -> FK a `estado`. Al anular se
     * revierte el efecto sobre la cuenta a cobrar (saldo = monto, PENDIENTE).
     */
    public function destroy(Cobros $cobro): RedirectResponse
    {
        if ((int) $cobro->id_estado === self::ESTADO_ANULADO) {
            return back()->withErrors(['id_cobros' => 'El cobro ya está anulado.']);
        }

        DB::transaction(function () use ($cobro) {
            $cuenta = CuentasAcobrar::where('id_ctacobrar', $cobro->id_ctacobrar)
                ->lockForUpdate()
                ->first();

            $cobro->update(['id_estado' => self::ESTADO_ANULADO]);

            if ($cuenta && (int) $cuenta->id_estado !== self::ESTADO_ANULADO) {
                $cuenta->update([
                    'saldo' => $cuenta->monto,
                    'id_estado' => self::ESTADO_PENDIENTE,
                ]);
            }
        });

        return back()->with('status', "Cobro Nº {$cobro->id_cobros} anulado; la cuota volvió a quedar pendiente.");
    }

    /** Cuotas pendientes (saldo > 0) de facturas no anuladas. */
    private function cuentasCobrables()
    {
        return CuentasAcobrar::with('factura.cliente')
            ->where('saldo', '>', 0)
            ->where('id_estado', '<>', self::ESTADO_ANULADO)
            ->whereHas('factura', fn ($q) => $q->where('id_estado', '<>', self::ESTADO_ANULADO))
            ->orderBy('vencimiento')
            ->get();
    }
}

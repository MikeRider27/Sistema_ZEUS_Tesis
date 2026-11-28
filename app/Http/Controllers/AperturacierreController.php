<?php

namespace App\Http\Controllers;

use App\Models\Aperturacierrecaja;
use App\Models\Caja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Apertura / Cierre de caja (turno).
 *
 * Legacy: arperturacierre_index.php + arperturacierre_control.php (case 1).
 * The legacy module only ever implemented the "apertura" half; the cierre and
 * the anulacion are rebuilt here on top of the same columns.
 *
 * Estados usados (tabla `estado`):
 *   4 = ABIERTA   -> turno abierto (igual que el legacy)
 *   7 = TERMINADO -> turno cerrado
 *   0 = ANULADO   -> turno anulado
 */
class AperturacierreController extends Controller
{
    private const ESTADO_ABIERTA = 4;
    private const ESTADO_CERRADA = 7;
    private const ESTADO_ANULADA = 0;

    /** Forma de pago considerada efectivo (para el esperado en caja). */
    private const FORMA_EFECTIVO = 'Efectivo';

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $aperturas = Aperturacierrecaja::with(['caja', 'usuario', 'sucursal', 'estado'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_apcica || upper(coalesce(monto_inicio::text, \'\')) || coalesce(fecha_inicio::text, \'\')) like upper(?)',
                ['%'.$buscar.'%']
            ))
            ->orderByDesc('id_apcica')
            ->paginate(20)
            ->withQueryString();

        $esperados = [];
        foreach ($aperturas as $apertura) {
            $esperados[$apertura->id_apcica] = $this->montoEsperado($apertura);
        }

        return view('modulos.aperturacierre.index', [
            'aperturas' => $aperturas,
            'buscar' => $buscar,
            'cajas' => Caja::orderBy('id_caja')->get(),
            'esperados' => $esperados,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_caja' => ['required', 'integer', 'exists:caja,id_caja'],
            'monto_inicio' => ['required', 'integer', 'min:0'],
        ]);

        $usuario = $request->user();

        $abierta = Aperturacierrecaja::where('id_estado', self::ESTADO_ABIERTA)
            ->where('id_caja', $data['id_caja'])
            ->where('id_sucursal', $usuario->id_sucursal)
            ->exists();

        if ($abierta) {
            return back()->withErrors([
                'id_caja' => 'Ya existe una apertura abierta para esa caja en esta sucursal.',
            ])->withInput();
        }

        $ahora = Carbon::now();

        Aperturacierrecaja::create([
            'monto_inicio' => $data['monto_inicio'],
            'monto_cierre' => null,
            'id_caja' => $data['id_caja'],
            'id_usu' => $usuario->id_usu,
            'id_estado' => self::ESTADO_ABIERTA,
            'id_sucursal' => $usuario->id_sucursal,
            'fecha_inicio' => $ahora->toDateString(),
            'hora_inicio' => $ahora->format('H:i:sP'),
            'fecha_cierre' => null,
            'hora_cierre' => null,
        ]);

        return back()->with('status', 'Apertura de caja registrada correctamente.');
    }

    /** Cierre del turno: guarda el efectivo contado y calcula la diferencia. */
    public function update(Request $request, Aperturacierrecaja $aperturacierre): RedirectResponse
    {
        $data = $request->validate([
            'monto_cierre' => ['required', 'integer', 'min:0'],
        ]);

        if ((int) $aperturacierre->id_estado !== self::ESTADO_ABIERTA) {
            return back()->withErrors(['monto_cierre' => 'Solo se puede cerrar una apertura que esté abierta.']);
        }

        $esperado = $this->montoEsperado($aperturacierre);
        $diferencia = (int) $data['monto_cierre'] - $esperado;
        $ahora = Carbon::now();

        DB::transaction(function () use ($aperturacierre, $data, $ahora) {
            $aperturacierre->update([
                'monto_cierre' => $data['monto_cierre'],
                'fecha_cierre' => $ahora->toDateString(),
                'hora_cierre' => $ahora->format('H:i:sP'),
                'id_estado' => self::ESTADO_CERRADA,
            ]);
        });

        return back()->with('status', sprintf(
            'Cierre registrado. Esperado: %s / Contado: %s / Diferencia: %s.',
            number_format($esperado, 0, ',', '.'),
            number_format((int) $data['monto_cierre'], 0, ',', '.'),
            number_format($diferencia, 0, ',', '.')
        ));
    }

    /**
     * Anulacion (soft): la tabla tiene id_estado -> FK a `estado`, y la fila es
     * referenciada por `cobros` y `arqueo`, por lo que nunca se borra fisicamente.
     */
    public function destroy(Aperturacierrecaja $aperturacierre): RedirectResponse
    {
        if ((int) $aperturacierre->id_estado === self::ESTADO_ANULADA) {
            return back()->withErrors(['id_apcica' => 'La apertura ya está anulada.']);
        }

        if ($aperturacierre->cobros()->where('id_estado', '<>', self::ESTADO_ANULADA)->exists()) {
            return back()->withErrors(['id_apcica' => 'No se puede anular: la apertura tiene cobros vigentes.']);
        }

        if ($aperturacierre->arqueos()->exists()) {
            return back()->withErrors(['id_apcica' => 'No se puede anular: la apertura tiene arqueos registrados.']);
        }

        $aperturacierre->update(['id_estado' => self::ESTADO_ANULADA]);

        return back()->with('status', 'Apertura anulada correctamente.');
    }

    /**
     * Efectivo que deberia haber en la caja al cierre: monto inicial mas el
     * monto de las cuentas a cobrar saldadas por cobros vigentes en efectivo
     * de este turno (la tabla `cobros` no guarda importe, el importe cobrado
     * es el `monto` de la cuenta a cobrar que salda).
     */
    private function montoEsperado(Aperturacierrecaja $apertura): int
    {
        $cobrado = (int) DB::table('cobros')
            ->join('cuentas_acobrar', 'cuentas_acobrar.id_ctacobrar', '=', 'cobros.id_ctacobrar')
            ->join('formapago', 'formapago.id_forma', '=', 'cobros.id_forma')
            ->where('cobros.id_apcica', $apertura->id_apcica)
            ->where('cobros.id_estado', '<>', self::ESTADO_ANULADA)
            ->where('formapago.for_nombre', self::FORMA_EFECTIVO)
            ->sum('cuentas_acobrar.monto');

        return (int) $apertura->monto_inicio + $cobrado;
    }
}

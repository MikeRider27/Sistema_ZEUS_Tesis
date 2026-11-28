<?php

namespace App\Http\Controllers;

use App\Models\Aperturacierrecaja;
use App\Models\Arqueo;
use App\Models\Denominacion;
use App\Models\Formapago;
use App\Models\RecaudacionesAdepositar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Arqueo de caja (recuento de efectivo por denominacion).
 *
 * El modulo legacy nunca se implemento (arqueo_control.php es un stub de 194
 * bytes y arqueo_index.php es una copia del listado de pedidos).
 *
 * Nota de esquema: `arqueo` solo guarda (fecha, id_apcica, id_deno, id_forma);
 * NO tiene columna de cantidad. El importe contado por linea vive en la tabla
 * hija `recaudaciones_adepositar` (monto), que es la unica forma prevista por
 * el esquema de cuantificar un arqueo. Por eso cada denominacion contada se
 * graba como una fila de `arqueo` + su fila de `recaudaciones_adepositar` con
 * monto = denominacion.valor * cantidad; la cantidad se recupera dividiendo.
 *
 * Un "arqueo" como documento es el grupo de filas que comparten
 * (id_apcica, fecha, id_forma); la ruta usa como clave el menor id_arqueo del
 * grupo, y editar/eliminar opera sobre todo el grupo dentro de una transaccion.
 */
class ArqueoController extends Controller
{
    private const ESTADO_ANULADO = 0;
    private const ESTADO_ABIERTA = 4;
    private const FORMA_EFECTIVO = 'Efectivo';

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $grupos = DB::table('arqueo')
            ->join('aperturacierrecaja', 'aperturacierrecaja.id_apcica', '=', 'arqueo.id_apcica')
            ->join('caja', 'caja.id_caja', '=', 'aperturacierrecaja.id_caja')
            ->join('formapago', 'formapago.id_forma', '=', 'arqueo.id_forma')
            ->leftJoin('recaudaciones_adepositar', 'recaudaciones_adepositar.id_arqueo', '=', 'arqueo.id_arqueo')
            ->selectRaw('min(arqueo.id_arqueo) as id_arqueo')
            ->selectRaw('arqueo.id_apcica, arqueo.fecha, arqueo.id_forma')
            ->selectRaw('caja.caj_des, formapago.for_nombre')
            ->selectRaw('aperturacierrecaja.monto_inicio')
            ->selectRaw('count(distinct arqueo.id_arqueo) as lineas')
            ->selectRaw('coalesce(sum(recaudaciones_adepositar.monto), 0) as total')
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(arqueo.id_apcica || arqueo.fecha::text || upper(caja.caj_des) || upper(formapago.for_nombre)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->groupBy('arqueo.id_apcica', 'arqueo.fecha', 'arqueo.id_forma', 'caja.caj_des', 'formapago.for_nombre', 'aperturacierrecaja.monto_inicio')
            ->orderByDesc('arqueo.fecha')
            ->orderByDesc('arqueo.id_apcica')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.arqueo.index', compact('grupos', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.arqueo.form', $this->datosFormulario() + [
            'arqueo' => null,
            'cabecera' => [
                'id_apcica' => null,
                'fecha' => Carbon::now()->toDateString(),
                'id_forma' => Formapago::where('for_nombre', self::FORMA_EFECTIVO)->value('id_forma'),
            ],
            'cantidades' => [],
            'accion' => 'crear',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);
        $cantidades = $this->cantidadesValidas($data['cantidades'] ?? []);

        if ($cantidades->isEmpty()) {
            return back()->withErrors(['cantidades' => 'Debe ingresar al menos una cantidad mayor a cero.'])->withInput();
        }

        $total = DB::transaction(fn () => $this->grabarLineas($data, $cantidades));

        return redirect()
            ->route('arqueo.index')
            ->with('status', 'Arqueo registrado. Total contado: '.number_format($total, 0, ',', '.').'.');
    }

    public function show(Arqueo $arqueo): View
    {
        $grupo = $this->filasDelGrupo($arqueo);

        return view('modulos.arqueo.show', [
            'arqueo' => $arqueo->load(['aperturacierrecaja.caja', 'formapago']),
            'lineas' => $this->lineasDelGrupo($grupo),
            'total' => $this->totalDelGrupo($grupo),
        ]);
    }

    public function edit(Arqueo $arqueo): View
    {
        $grupo = $this->filasDelGrupo($arqueo);

        return view('modulos.arqueo.form', $this->datosFormulario() + [
            'arqueo' => $arqueo,
            'cabecera' => [
                'id_apcica' => $arqueo->id_apcica,
                'fecha' => Carbon::parse($arqueo->fecha)->toDateString(),
                'id_forma' => $arqueo->id_forma,
            ],
            'cantidades' => $this->lineasDelGrupo($grupo)->mapWithKeys(
                fn ($linea) => [$linea['id_deno'] => $linea['cantidad']]
            )->all(),
            'accion' => 'editar',
        ]);
    }

    public function update(Request $request, Arqueo $arqueo): RedirectResponse
    {
        $data = $this->validar($request);
        $cantidades = $this->cantidadesValidas($data['cantidades'] ?? []);

        if ($cantidades->isEmpty()) {
            return back()->withErrors(['cantidades' => 'Debe ingresar al menos una cantidad mayor a cero.'])->withInput();
        }

        $total = DB::transaction(function () use ($arqueo, $data, $cantidades) {
            $this->borrarGrupo($arqueo);

            return $this->grabarLineas($data, $cantidades);
        });

        return redirect()
            ->route('arqueo.index')
            ->with('status', 'Arqueo actualizado. Total contado: '.number_format($total, 0, ',', '.').'.');
    }

    /**
     * Borrado fisico: `arqueo` no tiene columna id_estado (no hay forma de
     * anular en el esquema) y el legacy no trae un arqueo_anular.php, asi que
     * se borra el grupo completo junto con sus recaudaciones, en transaccion.
     */
    public function destroy(Arqueo $arqueo): RedirectResponse
    {
        DB::transaction(fn () => $this->borrarGrupo($arqueo));

        return redirect()
            ->route('arqueo.index')
            ->with('status', 'Arqueo eliminado correctamente.');
    }

    // ------------------------------------------------------------------ //

    private function datosFormulario(): array
    {
        return [
            'aperturas' => Aperturacierrecaja::with('caja')
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_apcica')
                ->get(),
            'denominaciones' => Denominacion::orderByDesc('valor')->get(),
            'formas' => Formapago::orderBy('id_forma')->get(),
            'estadoAbierta' => self::ESTADO_ABIERTA,
        ];
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'id_apcica' => ['required', 'integer', 'exists:aperturacierrecaja,id_apcica'],
            'fecha' => ['required', 'date'],
            'id_forma' => ['required', 'integer', 'exists:formapago,id_forma'],
            'cantidades' => ['required', 'array'],
            'cantidades.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], [], ['cantidades' => 'detalle de denominaciones']);
    }

    /** @return Collection<int, int> id_deno => cantidad (> 0) */
    private function cantidadesValidas(array $cantidades): Collection
    {
        return collect($cantidades)
            ->map(fn ($c) => (int) $c)
            ->filter(fn ($c) => $c > 0)
            ->mapWithKeys(fn ($c, $id) => [(int) $id => $c]);
    }

    /** Inserta una fila de arqueo + su recaudacion por denominacion contada. */
    private function grabarLineas(array $data, Collection $cantidades): int
    {
        $valores = Denominacion::whereIn('id_deno', $cantidades->keys()->all())
            ->pluck('valor', 'id_deno');

        $total = 0;

        foreach ($cantidades as $idDeno => $cantidad) {
            $valor = (int) ($valores[$idDeno] ?? 0);
            $monto = $valor * $cantidad;
            $total += $monto;

            $arqueo = Arqueo::create([
                'fecha' => $data['fecha'],
                'id_apcica' => $data['id_apcica'],
                'id_deno' => $idDeno,
                'id_forma' => $data['id_forma'],
            ]);

            RecaudacionesAdepositar::create([
                'id_arqueo' => $arqueo->id_arqueo,
                'fecha' => $data['fecha'],
                'monto' => $monto,
                'id_forma' => $data['id_forma'],
            ]);
        }

        return $total;
    }

    /** Filas de arqueo que pertenecen al mismo documento que $arqueo. */
    private function filasDelGrupo(Arqueo $arqueo)
    {
        return Arqueo::with(['denominacion', 'recaudacionesAdepositares'])
            ->where('id_apcica', $arqueo->id_apcica)
            ->whereDate('fecha', Carbon::parse($arqueo->fecha)->toDateString())
            ->where('id_forma', $arqueo->id_forma)
            ->orderByDesc('id_arqueo')
            ->get();
    }

    /** @return Collection<int, array{id_deno:int, nombre:string, valor:int, cantidad:int, monto:int}> */
    private function lineasDelGrupo(Collection $grupo): Collection
    {
        return $grupo->map(function (Arqueo $fila) {
            $monto = (int) $fila->recaudacionesAdepositares->sum('monto');
            $valor = (int) ($fila->denominacion->valor ?? 0);

            return [
                'id_deno' => (int) $fila->id_deno,
                'nombre' => $fila->denominacion->nombre ?? '',
                'valor' => $valor,
                'cantidad' => $valor > 0 ? intdiv($monto, $valor) : 0,
                'monto' => $monto,
            ];
        })->sortByDesc('valor')->values();
    }

    private function totalDelGrupo(Collection $grupo): int
    {
        return (int) $grupo->sum(fn (Arqueo $fila) => $fila->recaudacionesAdepositares->sum('monto'));
    }

    private function borrarGrupo(Arqueo $arqueo): void
    {
        $ids = $this->filasDelGrupo($arqueo)->pluck('id_arqueo')->all();

        RecaudacionesAdepositar::whereIn('id_arqueo', $ids)->delete();
        Arqueo::whereIn('id_arqueo', $ids)->delete();
    }
}

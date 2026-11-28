<?php

namespace App\Http\Controllers;

use App\Models\Damage;
use App\Models\DetalleOrdPiezas;
use App\Models\DetPrepPza;
use App\Models\Estado;
use App\Models\OrdenTrabajo;
use App\Models\Piezas;
use App\Models\Presupuesto;
use App\Models\Sucursal;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Orden de trabajo: autoriza la reparacion de un presupuesto (legacy:
 * ordentrabajo_index.php; ordentrabajo_control.php legacy es un stub de 194
 * bytes, el CRUD se construyo completo aqui).
 *
 * Cabecera: orden_trabajo (referencia a presupuesto + vehiculo).
 * Detalle : detalle_ord_piezas, PK compuesta (id_ordtrab, id_piezas) + id_damage.
 */
class OrdenTrabajoController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $ordenes = OrdenTrabajo::with([
            'estado', 'sucursal', 'usuario', 'vehiculo',
            'presupuesto.cliente',
            'detalleOrdPiezas',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_ordtrab::text like ?', [$like])
                    ->orWhereRaw('numero::text like ?', [$like])
                    ->orWhereRaw('id_presupuesto::text like ?', [$like])
                    ->orWhereHas('vehiculo', fn ($v) => $v->whereRaw(
                        'upper(veh_chapa) like upper(?)', [$like]
                    ));
            }))
            ->orderByDesc('id_ordtrab')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.ordentrabajo.index', compact('ordenes', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.ordentrabajo.create', $this->formData() + [
            'orden' => new OrdenTrabajo([
                'fecha' => now()->toDateString(),
                'numero' => (int) OrdenTrabajo::max('numero') + 1,
                'id_estado' => self::ESTADO_PENDIENTE,
                'id_sucursal' => auth()->user()->id_sucursal,
            ]),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        $orden = DB::transaction(function () use ($cabecera, $detalles) {
            $orden = OrdenTrabajo::create($cabecera);

            DetalleOrdPiezas::insert($this->filas($orden->id_ordtrab, $detalles));

            return $orden;
        });

        return redirect()->route('ordentrabajo.index')
            ->with('status', "Orden de trabajo Nro. {$orden->id_ordtrab} registrada correctamente.");
    }

    public function edit(OrdenTrabajo $ordentrabajo): View
    {
        return view('modulos.ordentrabajo.edit', $this->formData() + [
            'orden' => $ordentrabajo,
            'detalles' => DetalleOrdPiezas::where('id_ordtrab', $ordentrabajo->id_ordtrab)
                ->orderBy('id_piezas')
                ->get()
                ->map(fn ($d) => ['id_piezas' => $d->id_piezas, 'id_damage' => $d->id_damage])
                ->all(),
        ]);
    }

    public function update(Request $request, OrdenTrabajo $ordentrabajo): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($ordentrabajo, $cabecera, $detalles) {
            DetalleOrdPiezas::where('id_ordtrab', $ordentrabajo->id_ordtrab)->delete();
            DetalleOrdPiezas::insert($this->filas($ordentrabajo->id_ordtrab, $detalles));

            $ordentrabajo->update($cabecera);
        });

        return redirect()->route('ordentrabajo.index')
            ->with('status', "Orden de trabajo Nro. {$ordentrabajo->id_ordtrab} actualizada correctamente.");
    }

    /** Anulacion logica: gest_material y trabajos_realizados la referencian por FK. */
    public function destroy(OrdenTrabajo $ordentrabajo): RedirectResponse
    {
        if ($ordentrabajo->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'La orden de trabajo ya se encuentra anulada.');
        }

        $conDependencias = $ordentrabajo->gestMateriales()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists()
            || $ordentrabajo->trabajosRealizados()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists();

        if ($conDependencias) {
            return back()->withErrors(['id_ordtrab' => 'No se puede anular: la orden tiene gestiones de material o trabajos realizados vigentes.']);
        }

        $ordentrabajo->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('ordentrabajo.index')
            ->with('status', "Orden de trabajo Nro. {$ordentrabajo->id_ordtrab} anulada correctamente.");
    }

    private function formData(): array
    {
        return [
            // La cadena manda: se elige entre presupuestos no anulados (el estado
            // se muestra en la etiqueta para distinguir APROBADO de PENDIENTE).
            'presupuestos' => Presupuesto::with(['cliente', 'estado', 'diagnostico.recepcion'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_presupuesto')
                ->get(),
            'vehiculos' => Vehiculo::orderBy('veh_chapa')->get(),
            'piezas' => Piezas::orderBy('pie_descripcion')->get(),
            'damages' => Damage::orderBy('id_damage')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
            // Para el boton "traer piezas del presupuesto".
            'piezasPorPresupuesto' => DetPrepPza::orderBy('id_piezas')->get()
                ->groupBy('id_presupuesto')
                ->map(fn ($filas) => $filas->map(fn ($f) => [
                    'id_piezas' => (int) $f->id_piezas,
                    'id_damage' => (int) $f->id_damage,
                ])->values()),
            // Para autocompletar el vehiculo al elegir presupuesto.
            'vehiculoPorPresupuesto' => Presupuesto::query()
                ->join('diagnostico', 'diagnostico.id_diagnostico', '=', 'presupuesto.id_diagnostico')
                ->join('recepcion', 'recepcion.id_recepcion', '=', 'diagnostico.id_recepcion')
                ->pluck('recepcion.id_vehiculo', 'presupuesto.id_presupuesto'),
        ];
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_presupuesto' => ['required', 'integer', 'exists:presupuesto,id_presupuesto'],
            'id_vehiculo' => ['required', 'integer', 'exists:vehiculo,id_vehiculo'],
            'numero' => ['required', 'integer', 'min:0'],
            'fecha' => ['required', 'date'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_piezas' => ['required', 'integer', 'exists:piezas,id_piezas', 'distinct'],
            'detalles.*.id_damage' => ['required', 'integer', 'exists:damage,id_damage'],
        ], [
            'detalles.required' => 'Debe incluir al menos una pieza a reparar.',
            'detalles.*.id_piezas.distinct' => 'Cada pieza puede figurar una sola vez en la orden.',
        ]);

        $detalles = $datos['detalles'];
        unset($datos['detalles']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,int>> */
    private function filas(int $idOrdtrab, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_ordtrab' => $idOrdtrab,
            'id_piezas' => (int) $fila['id_piezas'],
            'id_damage' => (int) $fila['id_damage'],
        ], $detalles);
    }
}

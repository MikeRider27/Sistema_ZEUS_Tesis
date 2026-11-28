<?php

namespace App\Http\Controllers;

use App\Models\DetalleOrdPiezas;
use App\Models\DetalleTrabReal;
use App\Models\Estado;
use App\Models\Funcionario;
use App\Models\OrdenTrabajo;
use App\Models\Piezas;
use App\Models\Sucursal;
use App\Models\TrabajosRealizados;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Trabajos realizados: mano de obra ejecutada contra una orden de trabajo
 * (legacy: trabajorealizado_index.php; trabajorealizado_control.php legacy es
 * un stub de 194 bytes, el CRUD se construyo completo aqui).
 *
 * Cabecera: trabajos_realizados (id_ordtrab + observacion).
 * Detalle : detalle_trab_real, PK compuesta (id_trabreal, id_piezas) +
 *           id_funcionario, fecha_inicio, fecha_fin.
 */
class TrabajosRealizadosController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $trabajos = TrabajosRealizados::with([
            'estado', 'sucursal', 'usuario',
            'ordenTrabajo.vehiculo',
            'detalleTrabReales',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_trabreal::text like ?', [$like])
                    ->orWhereRaw('numero::text like ?', [$like])
                    ->orWhereRaw('id_ordtrab::text like ?', [$like])
                    ->orWhereRaw('upper(observacion) like upper(?)', [$like]);
            }))
            ->orderByDesc('id_trabreal')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.trabajorealizado.index', compact('trabajos', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.trabajorealizado.create', $this->formData() + [
            'trabajo' => new TrabajosRealizados([
                'numero' => (int) TrabajosRealizados::max('numero') + 1,
                'id_estado' => self::ESTADO_PENDIENTE,
                'id_sucursal' => auth()->user()->id_sucursal,
            ]),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        $trabajo = DB::transaction(function () use ($cabecera, $detalles) {
            $trabajo = TrabajosRealizados::create($cabecera);

            DetalleTrabReal::insert($this->filas($trabajo->id_trabreal, $detalles));

            return $trabajo;
        });

        return redirect()->route('trabajorealizado.index')
            ->with('status', "Trabajo realizado Nro. {$trabajo->id_trabreal} registrado correctamente.");
    }

    public function edit(TrabajosRealizados $trabajorealizado): View
    {
        return view('modulos.trabajorealizado.edit', $this->formData() + [
            'trabajo' => $trabajorealizado,
            'detalles' => DetalleTrabReal::where('id_trabreal', $trabajorealizado->id_trabreal)
                ->orderBy('id_piezas')
                ->get()
                ->map(fn ($d) => [
                    'id_piezas' => (int) $d->id_piezas,
                    'id_funcionario' => (int) $d->id_funcionario,
                    'fecha_inicio' => substr((string) $d->fecha_inicio, 0, 10),
                    'fecha_fin' => substr((string) $d->fecha_fin, 0, 10),
                ])
                ->all(),
        ]);
    }

    public function update(Request $request, TrabajosRealizados $trabajorealizado): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($trabajorealizado, $cabecera, $detalles) {
            DetalleTrabReal::where('id_trabreal', $trabajorealizado->id_trabreal)->delete();
            DetalleTrabReal::insert($this->filas($trabajorealizado->id_trabreal, $detalles));

            $trabajorealizado->update($cabecera);
        });

        return redirect()->route('trabajorealizado.index')
            ->with('status', "Trabajo realizado Nro. {$trabajorealizado->id_trabreal} actualizado correctamente.");
    }

    /** Anulacion logica: control_calidad referencia trabajos_realizados por FK. */
    public function destroy(TrabajosRealizados $trabajorealizado): RedirectResponse
    {
        if ($trabajorealizado->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'El trabajo realizado ya se encuentra anulado.');
        }

        if ($trabajorealizado->controlCalidades()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists()) {
            return back()->withErrors(['id_trabreal' => 'No se puede anular: existen controles de calidad vigentes sobre este trabajo.']);
        }

        $trabajorealizado->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('trabajorealizado.index')
            ->with('status', "Trabajo realizado Nro. {$trabajorealizado->id_trabreal} anulado correctamente.");
    }

    private function formData(): array
    {
        return [
            'ordenes' => OrdenTrabajo::with(['presupuesto.cliente', 'vehiculo', 'estado'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_ordtrab')
                ->get(),
            'piezas' => Piezas::orderBy('pie_descripcion')->get(),
            'funcionarios' => Funcionario::orderBy('fun_nombre')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
            // Para el boton "traer piezas de la orden de trabajo".
            'piezasPorOrden' => DetalleOrdPiezas::orderBy('id_piezas')->get()
                ->groupBy('id_ordtrab')
                ->map(fn ($filas) => $filas->pluck('id_piezas')->map(fn ($v) => (int) $v)->values()),
        ];
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_ordtrab' => ['required', 'integer', 'exists:orden_trabajo,id_ordtrab'],
            'numero' => ['required', 'integer', 'min:0'],
            'observacion' => ['required', 'string', 'max:255'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_piezas' => ['required', 'integer', 'exists:piezas,id_piezas', 'distinct'],
            'detalles.*.id_funcionario' => ['required', 'integer', 'exists:funcionario,id_funcionario'],
            'detalles.*.fecha_inicio' => ['required', 'date'],
            'detalles.*.fecha_fin' => ['required', 'date', 'after_or_equal:detalles.*.fecha_inicio'],
        ], [
            'detalles.required' => 'Debe registrar al menos una pieza trabajada.',
            'detalles.*.id_piezas.distinct' => 'Cada pieza puede figurar una sola vez en el trabajo.',
        ]);

        $detalles = $datos['detalles'];
        unset($datos['detalles']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,mixed>> */
    private function filas(int $idTrabreal, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_trabreal' => $idTrabreal,
            'id_piezas' => (int) $fila['id_piezas'],
            'id_funcionario' => (int) $fila['id_funcionario'],
            'fecha_inicio' => $fila['fecha_inicio'],
            'fecha_fin' => $fila['fecha_fin'],
        ], $detalles);
    }
}

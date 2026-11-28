<?php

namespace App\Http\Controllers;

use App\Models\ControlCalidad;
use App\Models\DetalleCcalidad;
use App\Models\Estado;
use App\Models\Etapas;
use App\Models\Sucursal;
use App\Models\TrabajosRealizados;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Control de calidad: checklist final de aprobacion sobre un trabajo realizado
 * (legacy: controlcalidad_index.php; controlcalidad_control.php legacy es un
 * stub de 194 bytes, el CRUD se construyo completo aqui).
 *
 * Cabecera: control_calidad (id_trabreal).
 * Detalle : detalle_ccalidad, PK compuesta (id_ccalidad, id_etapa) +
 *           paso_control (booleano: la etapa paso o no el control).
 *
 * NOTA DE DATOS: la tabla de referencia `etapas` esta vacia en golden_zeus, por
 * lo que no hay etapas para tildar hasta que se carguen. La vista avisa de ello
 * y el detalle se acepta vacio en ese caso.
 */
class ControlCalidadController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $controles = ControlCalidad::with([
            'estado', 'sucursal', 'usuario',
            'trabajosRealizados.ordenTrabajo.vehiculo',
            'detalleCcalidades',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_ccalidad::text like ?', [$like])
                    ->orWhereRaw('id_trabreal::text like ?', [$like]);
            }))
            ->orderByDesc('id_ccalidad')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.controlcalidad.index', compact('controles', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.controlcalidad.create', $this->formData() + [
            'control' => new ControlCalidad([
                'fecha' => now()->toDateString(),
                'id_estado' => self::ESTADO_PENDIENTE,
                'id_sucursal' => auth()->user()->id_sucursal,
            ]),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        $control = DB::transaction(function () use ($cabecera, $detalles) {
            $control = ControlCalidad::create($cabecera);

            if ($detalles !== []) {
                DetalleCcalidad::insert($this->filas($control->id_ccalidad, $detalles));
            }

            return $control;
        });

        return redirect()->route('controlcalidad.index')
            ->with('status', "Control de calidad Nro. {$control->id_ccalidad} registrado correctamente.");
    }

    public function edit(ControlCalidad $controlcalidad): View
    {
        return view('modulos.controlcalidad.edit', $this->formData() + [
            'control' => $controlcalidad,
            'detalles' => DetalleCcalidad::where('id_ccalidad', $controlcalidad->id_ccalidad)
                ->orderBy('id_etapa')
                ->get()
                ->map(fn ($d) => [
                    'id_etapa' => (int) $d->id_etapa,
                    'paso_control' => (bool) $d->paso_control,
                ])
                ->all(),
        ]);
    }

    public function update(Request $request, ControlCalidad $controlcalidad): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($controlcalidad, $cabecera, $detalles) {
            DetalleCcalidad::where('id_ccalidad', $controlcalidad->id_ccalidad)->delete();

            if ($detalles !== []) {
                DetalleCcalidad::insert($this->filas($controlcalidad->id_ccalidad, $detalles));
            }

            $controlcalidad->update($cabecera);
        });

        return redirect()->route('controlcalidad.index')
            ->with('status', "Control de calidad Nro. {$controlcalidad->id_ccalidad} actualizado correctamente.");
    }

    /** Anulacion logica, por coherencia con el resto de la cadena de servicios. */
    public function destroy(ControlCalidad $controlcalidad): RedirectResponse
    {
        if ($controlcalidad->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'El control de calidad ya se encuentra anulado.');
        }

        $controlcalidad->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('controlcalidad.index')
            ->with('status', "Control de calidad Nro. {$controlcalidad->id_ccalidad} anulado correctamente.");
    }

    private function formData(): array
    {
        return [
            'trabajos' => TrabajosRealizados::with(['ordenTrabajo.vehiculo', 'estado'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_trabreal')
                ->get(),
            'etapas' => Etapas::orderBy('id_etapa')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
        ];
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_trabreal' => ['required', 'integer', 'exists:trabajos_realizados,id_trabreal'],
            'fecha' => ['required', 'date'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            // `etapas` puede estar vacia: el detalle es opcional.
            'detalles' => ['nullable', 'array'],
            'detalles.*.id_etapa' => ['required', 'integer', 'exists:etapas,id_etapa', 'distinct'],
            'detalles.*.paso_control' => ['nullable'],
        ], [
            'detalles.*.id_etapa.distinct' => 'Cada etapa puede figurar una sola vez en el control.',
        ]);

        $detalles = $datos['detalles'] ?? [];
        unset($datos['detalles']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,mixed>> */
    private function filas(int $idCcalidad, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_ccalidad' => $idCcalidad,
            'id_etapa' => (int) $fila['id_etapa'],
            'paso_control' => filter_var($fila['paso_control'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ], $detalles);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Damage;
use App\Models\DetalleDiagnostico;
use App\Models\Diagnostico;
use App\Models\Estado;
use App\Models\Piezas;
use App\Models\Recepcion;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Diagnostico del vehiculo recibido (legacy: diagnostico_index.php /
 * diagnostico_agregar.php / diagnostico_control.php / diagnostico_detalles.php).
 *
 * Cabecera: diagnostico (referencia a una recepcion).
 * Detalle : detalle_diagnostico, PK compuesta (id_diagnostico, id_piezas) +
 *           id_damage (gravedad del dano de esa pieza).
 */
class DiagnosticoController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    /** Legacy diagnostico_control.php caso 1: la recepcion pasa a PROCESADO. */
    private const ESTADO_PROCESADO = 6;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $diagnosticos = Diagnostico::with([
            'estado', 'sucursal', 'usuario',
            'recepcion.cliente', 'recepcion.vehiculo',
            'detalleDiagnosticos',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_diagnostico::text like ?', [$like])
                    ->orWhereRaw('id_recepcion::text like ?', [$like])
                    ->orWhereHas('recepcion.cliente', fn ($c) => $c->whereRaw(
                        "upper(cli_nombre || ' ' || cli_apellido) like upper(?)", [$like]
                    ));
            }))
            ->orderByDesc('id_diagnostico')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.diagnostico.index', compact('diagnosticos', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.diagnostico.create', $this->formData() + [
            'diagnostico' => new Diagnostico([
                'fecha' => now()->toDateString(),
                'hora' => now()->format('H:i'),
                'id_estado' => self::ESTADO_PENDIENTE,
                'id_sucursal' => auth()->user()->id_sucursal,
            ]),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        $diagnostico = DB::transaction(function () use ($cabecera, $detalles) {
            $diagnostico = Diagnostico::create($cabecera);

            DetalleDiagnostico::insert($this->filas($diagnostico->id_diagnostico, $detalles));

            // Efecto de la cadena (legacy): la recepcion diagnosticada queda PROCESADA.
            Recepcion::where('id_recepcion', $cabecera['id_recepcion'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->update(['id_estado' => self::ESTADO_PROCESADO]);

            return $diagnostico;
        });

        return redirect()->route('diagnostico.index')
            ->with('status', "Diagnostico Nro. {$diagnostico->id_diagnostico} registrado correctamente.");
    }

    public function edit(Diagnostico $diagnostico): View
    {
        return view('modulos.diagnostico.edit', $this->formData() + [
            'diagnostico' => $diagnostico,
            'detalles' => DetalleDiagnostico::where('id_diagnostico', $diagnostico->id_diagnostico)
                ->orderBy('id_piezas')
                ->get()
                ->map(fn ($d) => ['id_piezas' => $d->id_piezas, 'id_damage' => $d->id_damage])
                ->all(),
        ]);
    }

    public function update(Request $request, Diagnostico $diagnostico): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($diagnostico, $cabecera, $detalles) {
            // PK compuesta: se borran y se re-insertan las filas del detalle.
            DetalleDiagnostico::where('id_diagnostico', $diagnostico->id_diagnostico)->delete();
            DetalleDiagnostico::insert($this->filas($diagnostico->id_diagnostico, $detalles));

            $diagnostico->update($cabecera);
        });

        return redirect()->route('diagnostico.index')
            ->with('status', "Diagnostico Nro. {$diagnostico->id_diagnostico} actualizado correctamente.");
    }

    /** Anulacion logica: presupuesto referencia diagnostico por FK. */
    public function destroy(Diagnostico $diagnostico): RedirectResponse
    {
        if ($diagnostico->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'El diagnostico ya se encuentra anulado.');
        }

        if ($diagnostico->presupuestos()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists()) {
            return back()->withErrors(['id_diagnostico' => 'No se puede anular: el diagnostico tiene presupuestos vigentes.']);
        }

        $diagnostico->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('diagnostico.index')
            ->with('status', "Diagnostico Nro. {$diagnostico->id_diagnostico} anulado correctamente.");
    }

    private function formData(): array
    {
        return [
            'recepciones' => Recepcion::with(['cliente', 'vehiculo'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_recepcion')
                ->get(),
            'piezas' => Piezas::orderBy('pie_descripcion')->get(),
            'damages' => Damage::orderBy('id_damage')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
        ];
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_recepcion' => ['required', 'integer', 'exists:recepcion,id_recepcion'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_piezas' => ['required', 'integer', 'exists:piezas,id_piezas', 'distinct'],
            'detalles.*.id_damage' => ['required', 'integer', 'exists:damage,id_damage'],
        ], [
            'detalles.required' => 'Debe registrar al menos una pieza diagnosticada.',
            'detalles.*.id_piezas.distinct' => 'Cada pieza puede figurar una sola vez en el diagnostico.',
        ]);

        $detalles = $datos['detalles'];
        unset($datos['detalles']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,int>> */
    private function filas(int $idDiagnostico, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_diagnostico' => $idDiagnostico,
            'id_piezas' => (int) $fila['id_piezas'],
            'id_damage' => (int) $fila['id_damage'],
        ], $detalles);
    }
}

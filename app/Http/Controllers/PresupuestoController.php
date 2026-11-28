<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Damage;
use App\Models\DetalleDiagnostico;
use App\Models\DetPrepPza;
use App\Models\Diagnostico;
use App\Models\Estado;
use App\Models\Piezas;
use App\Models\Presupuesto;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Presupuesto de reparacion (legacy: presupuesto_index.php; el
 * presupuesto_control.php legacy es un stub de 194 bytes, el CRUD se construyo
 * completo aqui).
 *
 * Cabecera: presupuesto (referencia a un diagnostico + cliente).
 * Detalle : det_prep_pza, PK compuesta (id_presupuesto, id_piezas) + id_damage.
 *           El total se recalcula en el servidor desde piezas.pie_precio; la
 *           tabla no almacena total, de modo que es solo informativo.
 */
class PresupuestoController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $presupuestos = Presupuesto::with([
            'estado', 'sucursal', 'usuario', 'cliente',
            'diagnostico.recepcion.vehiculo',
            'detPrepPzas.piezas',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_presupuesto::text like ?', [$like])
                    ->orWhereRaw('id_diagnostico::text like ?', [$like])
                    ->orWhereHas('cliente', fn ($c) => $c->whereRaw(
                        "upper(cli_nombre || ' ' || cli_apellido) like upper(?)", [$like]
                    ));
            }))
            ->orderByDesc('id_presupuesto')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.presupuesto.index', compact('presupuestos', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.presupuesto.create', $this->formData() + [
            'presupuesto' => new Presupuesto([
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

        $presupuesto = DB::transaction(function () use ($cabecera, $detalles) {
            $presupuesto = Presupuesto::create($cabecera);

            DetPrepPza::insert($this->filas($presupuesto->id_presupuesto, $detalles));

            return $presupuesto;
        });

        return redirect()->route('presupuesto.index')
            ->with('status', "Presupuesto Nro. {$presupuesto->id_presupuesto} registrado correctamente.");
    }

    public function edit(Presupuesto $presupuesto): View
    {
        return view('modulos.presupuesto.edit', $this->formData() + [
            'presupuesto' => $presupuesto,
            'detalles' => DetPrepPza::where('id_presupuesto', $presupuesto->id_presupuesto)
                ->orderBy('id_piezas')
                ->get()
                ->map(fn ($d) => ['id_piezas' => $d->id_piezas, 'id_damage' => $d->id_damage])
                ->all(),
        ]);
    }

    public function update(Request $request, Presupuesto $presupuesto): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($presupuesto, $cabecera, $detalles) {
            DetPrepPza::where('id_presupuesto', $presupuesto->id_presupuesto)->delete();
            DetPrepPza::insert($this->filas($presupuesto->id_presupuesto, $detalles));

            $presupuesto->update($cabecera);
        });

        return redirect()->route('presupuesto.index')
            ->with('status', "Presupuesto Nro. {$presupuesto->id_presupuesto} actualizado correctamente.");
    }

    /** Anulacion logica: orden_trabajo y factura referencian presupuesto por FK. */
    public function destroy(Presupuesto $presupuesto): RedirectResponse
    {
        if ($presupuesto->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'El presupuesto ya se encuentra anulado.');
        }

        if ($presupuesto->ordenTrabajos()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists()) {
            return back()->withErrors(['id_presupuesto' => 'No se puede anular: el presupuesto tiene ordenes de trabajo vigentes.']);
        }

        $presupuesto->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('presupuesto.index')
            ->with('status', "Presupuesto Nro. {$presupuesto->id_presupuesto} anulado correctamente.");
    }

    private function formData(): array
    {
        $piezas = Piezas::orderBy('pie_descripcion')->get();

        return [
            'diagnosticos' => Diagnostico::with(['recepcion.cliente', 'recepcion.vehiculo', 'estado'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_diagnostico')
                ->get(),
            'clientes' => Cliente::orderBy('cli_nombre')->get(),
            'piezas' => $piezas,
            'precios' => $piezas->pluck('pie_precio', 'id_piezas'),
            'damages' => Damage::orderBy('id_damage')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
            // Para el boton "traer piezas del diagnostico": id_diagnostico => filas.
            'piezasPorDiagnostico' => DetalleDiagnostico::orderBy('id_piezas')->get()
                ->groupBy('id_diagnostico')
                ->map(fn ($filas) => $filas->map(fn ($f) => [
                    'id_piezas' => (int) $f->id_piezas,
                    'id_damage' => (int) $f->id_damage,
                ])->values()),
        ];
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_diagnostico' => ['required', 'integer', 'exists:diagnostico,id_diagnostico'],
            'id_cliente' => ['required', 'integer', 'exists:cliente,id_cliente'],
            'fecha' => ['required', 'date'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_piezas' => ['required', 'integer', 'exists:piezas,id_piezas', 'distinct'],
            'detalles.*.id_damage' => ['required', 'integer', 'exists:damage,id_damage'],
        ], [
            'detalles.required' => 'Debe presupuestar al menos una pieza.',
            'detalles.*.id_piezas.distinct' => 'Cada pieza puede figurar una sola vez en el presupuesto.',
        ]);

        $detalles = $datos['detalles'];
        unset($datos['detalles']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,int>> */
    private function filas(int $idPresupuesto, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_presupuesto' => $idPresupuesto,
            'id_piezas' => (int) $fila['id_piezas'],
            'id_damage' => (int) $fila['id_damage'],
        ], $detalles);
    }
}

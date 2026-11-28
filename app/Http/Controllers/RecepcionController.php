<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Combustible;
use App\Models\Estado;
use App\Models\Nivel;
use App\Models\Recepcion;
use App\Models\Sucursal;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Recepcion de vehiculos (legacy: recepcion_index.php / recepcion_agregar.php /
 * recepcion_control.php / recepcion_anular.php).
 *
 * La tabla `recepcion` es de cabecera unica: el "checklist de danos/inventario"
 * son las columnas booleanas (key, gato, radio, ...). La tabla `damage` NO se
 * relaciona con recepcion: es el catalogo de gravedad usado por los detalles de
 * diagnostico / presupuesto / orden de trabajo.
 */
class RecepcionController extends Controller
{
    /** Checklist de inventario del vehiculo: columna => etiqueta. */
    public const CHECKLIST = [
        'key' => 'Llave',
        'gato' => 'Gato',
        'radio' => 'Radio',
        'herramientas' => 'Herramientas',
        'auxilio' => 'Auxilio',
        'extintor' => 'Extintor',
        'tazas' => 'Tazas',
        'balizas' => 'Balizas',
        'eq_sonido' => 'Equipo de sonido',
    ];

    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $recepciones = Recepcion::with(['cliente', 'vehiculo', 'estado', 'sucursal'])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_recepcion::text like ?', [$like])
                    ->orWhereHas('cliente', fn ($c) => $c->whereRaw(
                        "upper(cli_nombre || ' ' || cli_apellido) like upper(?)", [$like]
                    ))
                    ->orWhereHas('vehiculo', fn ($v) => $v->whereRaw(
                        'upper(veh_chapa) like upper(?)', [$like]
                    ));
            }))
            ->orderByDesc('id_recepcion')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.recepcion.index', [
            'recepciones' => $recepciones,
            'buscar' => $buscar,
            'checklist' => self::CHECKLIST,
        ]);
    }

    public function create(): View
    {
        return view('modulos.recepcion.create', $this->formData() + [
            'recepcion' => new Recepcion([
                'fecha' => now()->toDateString(),
                'id_estado' => self::ESTADO_PENDIENTE,
                'id_sucursal' => auth()->user()->id_sucursal,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $recepcion = Recepcion::create($this->validated($request));

        return redirect()->route('recepcion.index')
            ->with('status', "Recepcion Nro. {$recepcion->id_recepcion} registrada correctamente.");
    }

    public function edit(Recepcion $recepcion): View
    {
        return view('modulos.recepcion.edit', $this->formData() + [
            'recepcion' => $recepcion,
        ]);
    }

    public function update(Request $request, Recepcion $recepcion): RedirectResponse
    {
        $recepcion->update($this->validated($request));

        return redirect()->route('recepcion.index')
            ->with('status', "Recepcion Nro. {$recepcion->id_recepcion} actualizada correctamente.");
    }

    /**
     * Anulacion logica (legacy recepcion_anular.php + recepcion_control.php caso 2):
     * nunca se borra fisicamente porque diagnostico / garantia / gest_material la
     * referencian.
     */
    public function destroy(Recepcion $recepcion): RedirectResponse
    {
        if ($recepcion->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'La recepcion ya se encuentra anulada.');
        }

        if ($recepcion->diagnosticos()->where('id_estado', '<>', self::ESTADO_ANULADO)->exists()) {
            return back()->withErrors(['id_recepcion' => 'No se puede anular: la recepcion tiene diagnosticos vigentes.']);
        }

        $recepcion->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()->route('recepcion.index')
            ->with('status', "Recepcion Nro. {$recepcion->id_recepcion} anulada correctamente.");
    }

    private function formData(): array
    {
        return [
            'clientes' => Cliente::orderBy('cli_nombre')->get(),
            'vehiculos' => Vehiculo::orderBy('veh_chapa')->get(),
            'combustibles' => Combustible::orderBy('comb_des')->get(),
            'niveles' => Nivel::orderBy('id_nivel')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
            'checklist' => self::CHECKLIST,
        ];
    }

    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'id_cliente' => ['required', 'integer', 'exists:cliente,id_cliente'],
            'id_vehiculo' => ['required', 'integer', 'exists:vehiculo,id_vehiculo'],
            'id_combustible' => ['required', 'integer', 'exists:combustible,id_combustible'],
            'id_nivel' => ['required', 'integer', 'exists:nivel,id_nivel'],
            'kilometraje' => ['required', 'integer', 'min:0'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
        ]);

        // Los checkbox no marcados no llegan en el request: se normalizan a false.
        foreach (array_keys(self::CHECKLIST) as $campo) {
            $datos[$campo] = $request->boolean($campo);
        }

        $datos['id_usu'] = auth()->id();

        return $datos;
    }
}

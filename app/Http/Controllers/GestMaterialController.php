<?php

namespace App\Http\Controllers;

use App\Models\DetalleGmat;
use App\Models\Estado;
use App\Models\Funcionario;
use App\Models\GestMaterial;
use App\Models\OrdenTrabajo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Gestion de materiales: salida de materiales de deposito contra una orden de
 * trabajo (legacy: gestionmateriales_index.php; gestionmateriales_control.php
 * legacy es un stub de 194 bytes, el CRUD se construyo completo aqui).
 *
 * Cabecera: gest_material (id_ordtrab + id_recepcion + funcionario que retira).
 * Detalle : detalle_gmat, PK compuesta (id_gmaterial, id_material, id_deposito)
 *           + cantidad. La FK del detalle apunta a stock(id_material,
 *           id_deposito), asi que solo se pueden entregar materiales que ya
 *           tengan fila de stock.
 *
 * Efecto sobre stock: la entrega descuenta stock.cantidad y la anulacion lo
 * devuelve; en la edicion se reintegra el detalle anterior y se descuenta el
 * nuevo, todo dentro de la misma transaccion y con SELECT ... FOR UPDATE.
 *
 * OJO (deuda tecnica del esquema heredado): stock.cantidad es `character
 * varying`, no numerico. Se castea a entero para operar y se guarda de vuelta
 * como texto.
 */
class GestMaterialController extends Controller
{
    private const ESTADO_ANULADO = 0;

    private const ESTADO_PENDIENTE = 2;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $gestiones = GestMaterial::with([
            'estado', 'funcionario', 'usuario',
            'ordenTrabajo', 'recepcion.vehiculo',
            'detalleGmates',
        ])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $like = '%'.$buscar.'%';
                $q->whereRaw('id_gmaterial::text like ?', [$like])
                    ->orWhereRaw('id_ordtrab::text like ?', [$like])
                    ->orWhereHas('funcionario', fn ($f) => $f->whereRaw(
                        "upper(fun_nombre || ' ' || fun_apellido) like upper(?)", [$like]
                    ));
            }))
            ->orderByDesc('id_gmaterial')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.gestionmateriales.index', compact('gestiones', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.gestionmateriales.create', $this->formData() + [
            'gestion' => new GestMaterial([
                'fecha_hora' => now()->format('Y-m-d\TH:i'),
                'id_estado' => self::ESTADO_PENDIENTE,
            ]),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        $gestion = DB::transaction(function () use ($cabecera, $detalles) {
            $gestion = GestMaterial::create($cabecera);

            $filas = $this->filas($gestion->id_gmaterial, $detalles);
            DetalleGmat::insert($filas);
            $this->moverStock($filas, -1);

            return $gestion;
        });

        return redirect()->route('gestionmateriales.index')
            ->with('status', "Gestion de materiales Nro. {$gestion->id_gmaterial} registrada correctamente.");
    }

    public function edit(GestMaterial $gestionmateriales): View
    {
        return view('modulos.gestionmateriales.edit', $this->formData() + [
            'gestion' => $gestionmateriales,
            'detalles' => $this->detallesDe($gestionmateriales->id_gmaterial),
        ]);
    }

    public function update(Request $request, GestMaterial $gestionmateriales): RedirectResponse
    {
        [$cabecera, $detalles] = $this->validated($request);

        DB::transaction(function () use ($gestionmateriales, $cabecera, $detalles) {
            $anteriores = $this->filas(
                $gestionmateriales->id_gmaterial,
                $this->detallesDe($gestionmateriales->id_gmaterial)
            );

            // Se devuelve lo entregado antes, se borra el detalle (PK compuesta),
            // se re-inserta el conjunto enviado y se descuenta de nuevo.
            $this->moverStock($anteriores, +1);
            DetalleGmat::where('id_gmaterial', $gestionmateriales->id_gmaterial)->delete();

            $filas = $this->filas($gestionmateriales->id_gmaterial, $detalles);
            DetalleGmat::insert($filas);
            $this->moverStock($filas, -1);

            $gestionmateriales->update($cabecera);
        });

        return redirect()->route('gestionmateriales.index')
            ->with('status', "Gestion de materiales Nro. {$gestionmateriales->id_gmaterial} actualizada correctamente.");
    }

    /** Anulacion logica + reintegro del stock entregado. */
    public function destroy(GestMaterial $gestionmateriales): RedirectResponse
    {
        if ($gestionmateriales->id_estado == self::ESTADO_ANULADO) {
            return back()->with('status', 'La gestion de materiales ya se encuentra anulada.');
        }

        DB::transaction(function () use ($gestionmateriales) {
            $this->moverStock(
                $this->filas($gestionmateriales->id_gmaterial, $this->detallesDe($gestionmateriales->id_gmaterial)),
                +1
            );

            $gestionmateriales->update(['id_estado' => self::ESTADO_ANULADO]);
        });

        return redirect()->route('gestionmateriales.index')
            ->with('status', "Gestion de materiales Nro. {$gestionmateriales->id_gmaterial} anulada y stock reintegrado.");
    }

    private function formData(): array
    {
        // Solo se ofrecen combinaciones material/deposito con fila de stock,
        // porque detalle_gmat tiene FK compuesta contra stock.
        $existencias = DB::table('stock')
            ->join('material', 'material.id_material', '=', 'stock.id_material')
            ->join('deposito', 'deposito.id_deposito', '=', 'stock.id_deposito')
            ->select(
                'stock.id_material',
                'stock.id_deposito',
                'stock.cantidad',
                'material.descripcion',
                'deposito.depo_des'
            )
            ->orderBy('material.descripcion')
            ->get();

        return [
            'ordenes' => OrdenTrabajo::with(['presupuesto.cliente', 'vehiculo', 'estado'])
                ->where('id_estado', '<>', self::ESTADO_ANULADO)
                ->orderByDesc('id_ordtrab')
                ->get(),
            'funcionarios' => Funcionario::orderBy('fun_nombre')->get(),
            'estados' => Estado::where('id_estado', '<>', self::ESTADO_ANULADO)->orderBy('id_estado')->get(),
            'existencias' => $existencias,
            // Al elegir la orden de trabajo se deduce la recepcion de origen.
            'recepcionPorOrden' => OrdenTrabajo::query()
                ->join('presupuesto', 'presupuesto.id_presupuesto', '=', 'orden_trabajo.id_presupuesto')
                ->join('diagnostico', 'diagnostico.id_diagnostico', '=', 'presupuesto.id_diagnostico')
                ->pluck('diagnostico.id_recepcion', 'orden_trabajo.id_ordtrab'),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    private function detallesDe(int $idGmaterial): array
    {
        return DetalleGmat::where('id_gmaterial', $idGmaterial)
            ->orderBy('id_material')
            ->get()
            ->map(fn ($d) => [
                'id_material' => (int) $d->id_material,
                'id_deposito' => (int) $d->id_deposito,
                'cantidad' => (int) $d->cantidad,
            ])
            ->all();
    }

    /** @return array{0: array<string,mixed>, 1: array<int,array<string,mixed>>} */
    private function validated(Request $request): array
    {
        $datos = $request->validate([
            'id_ordtrab' => ['required', 'integer', 'exists:orden_trabajo,id_ordtrab'],
            'id_recepcion' => ['required', 'integer', 'exists:recepcion,id_recepcion'],
            'id_funcionario' => ['required', 'integer', 'exists:funcionario,id_funcionario'],
            'fecha_hora' => ['required', 'date'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer'],
            'detalles.*.id_deposito' => ['required', 'integer'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'detalles.required' => 'Debe entregar al menos un material.',
        ]);

        $detalles = $datos['detalles'];
        unset($datos['detalles']);

        // La PK compuesta es (id_gmaterial, id_material, id_deposito): el par
        // material+deposito no puede repetirse dentro del mismo documento.
        $claves = array_map(fn ($f) => $f['id_material'].'-'.$f['id_deposito'], $detalles);
        if (count($claves) !== count(array_unique($claves))) {
            throw ValidationException::withMessages([
                'detalles' => 'Cada combinacion material/deposito puede figurar una sola vez.',
            ]);
        }

        // La FK del detalle apunta a stock(id_material, id_deposito).
        foreach ($detalles as $i => $fila) {
            $existe = DB::table('stock')
                ->where('id_material', $fila['id_material'])
                ->where('id_deposito', $fila['id_deposito'])
                ->exists();

            if (! $existe) {
                throw ValidationException::withMessages([
                    "detalles.{$i}.id_material" => 'El material seleccionado no tiene stock registrado en ese deposito.',
                ]);
            }
        }

        $datos['fecha_hora'] = str_replace('T', ' ', $datos['fecha_hora']);
        $datos['id_usu'] = auth()->id();

        return [$datos, $detalles];
    }

    /** @return array<int,array<string,int>> */
    private function filas(int $idGmaterial, array $detalles): array
    {
        return array_map(fn ($fila) => [
            'id_gmaterial' => $idGmaterial,
            'id_material' => (int) $fila['id_material'],
            'id_deposito' => (int) $fila['id_deposito'],
            'cantidad' => (int) $fila['cantidad'],
        ], $detalles);
    }

    /**
     * Aplica el movimiento de stock de un conjunto de filas de detalle.
     *
     * @param  int  $signo  -1 entrega (descuenta), +1 reintegro (devuelve)
     */
    private function moverStock(array $filas, int $signo): void
    {
        foreach ($filas as $fila) {
            $stock = DB::table('stock')
                ->where('id_material', $fila['id_material'])
                ->where('id_deposito', $fila['id_deposito'])
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                throw ValidationException::withMessages([
                    'detalles' => 'El material '.$fila['id_material'].' no tiene stock en el deposito '.$fila['id_deposito'].'.',
                ]);
            }

            $nueva = (int) $stock->cantidad + ($signo * $fila['cantidad']);

            if ($nueva < 0) {
                throw ValidationException::withMessages([
                    'detalles' => 'Stock insuficiente del material '.$fila['id_material']
                        .' en el deposito '.$fila['id_deposito']
                        .' (disponible: '.((int) $stock->cantidad).', solicitado: '.$fila['cantidad'].').',
                ]);
            }

            DB::table('stock')
                ->where('id_material', $fila['id_material'])
                ->where('id_deposito', $fila['id_deposito'])
                ->update(['cantidad' => $nueva]);
        }
    }
}

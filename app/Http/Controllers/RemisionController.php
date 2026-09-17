<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\Deposito;
use App\Models\DetalleRemision;
use App\Models\Remision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Nota de remisión: transfer of materials between depósitos (header `remision`
 * + `detalle_remision`, composite PK on id_remision + id_material).
 *
 * The legacy system never implemented this module — remision_control.php is an
 * empty stub and remision_index.php is a copy of pedido_index.php that queries
 * the `vpedido` view — so the CRUD here is built from the live schema, using
 * facturacompra/ordencompra as the structural pattern.
 */
class RemisionController extends Controller
{
    use ManejaDocumentos;

    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $estado = $request->query('estado');

        $remisiones = Remision::with(['deposito', 'estado', 'usuario'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_remision || upper(observacion)) like upper(?)',
                ['%'.$buscar.'%']
            ))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_remision')
            ->get();

        return view('modulos.remision.index', [
            'remisiones' => $remisiones,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
            'depositos' => Deposito::orderBy('depo_des')->get()->keyBy('id_deposito'),
        ]);
    }

    public function create(): View
    {
        return view('modulos.remision.create', [
            'depositos' => Deposito::with('sucursal')->orderBy('depo_des')->get(),
            'materiales' => $this->materialesParaJs(),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $remision = DB::transaction(function () use ($datos, $request) {
            $remision = Remision::create($this->camposCabecera($datos) + [
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($remision->id_remision, $datos['detalles']);

            return $remision;
        });

        return redirect()
            ->route('remision.index')
            ->with('status', "Remisión Nro. {$remision->id_remision} registrada correctamente.");
    }

    public function edit(Remision $remision): View
    {
        return view('modulos.remision.edit', [
            'remision' => $remision,
            'depositos' => Deposito::with('sucursal')->orderBy('depo_des')->get(),
            'materiales' => $this->materialesParaJs(),
            'detalles' => DetalleRemision::where('id_remision', $remision->id_remision)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'cantidad' => (int) $d->cantidad,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, Remision $remision): RedirectResponse
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $remision) {
            $remision->update($this->camposCabecera($datos));

            DetalleRemision::where('id_remision', $remision->id_remision)->delete();
            $this->guardarDetalles($remision->id_remision, $datos['detalles']);
        });

        return redirect()
            ->route('remision.index')
            ->with('status', "Remisión Nro. {$remision->id_remision} actualizada correctamente.");
    }

    /**
     * Soft cancel: `remision` carries an id_estado FK to the shared `estado`
     * lookup, so cancelling matches the rest of the purchasing documents and
     * keeps the transfer traceable.
     */
    public function destroy(Remision $remision): RedirectResponse
    {
        $remision->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()
            ->route('remision.index')
            ->with('status', "Remisión Nro. {$remision->id_remision} anulada correctamente.");
    }

    /** @param array<int, array<string, mixed>> $detalles */
    private function guardarDetalles(int $idRemision, array $detalles): void
    {
        foreach ($detalles as $fila) {
            DetalleRemision::create([
                'id_remision' => $idRemision,
                'id_material' => (int) $fila['id_material'],
                // detalle_remision.cantidad is a varchar column in golden_zeus.
                'cantidad' => (string) (int) $fila['cantidad'],
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $datos
     * @return array<string, mixed>
     */
    private function camposCabecera(array $datos): array
    {
        return [
            'id_depositoorigen' => $datos['id_depositoorigen'],
            // remision.id_depositodestino is a varchar column with no FK.
            'id_depositodestino' => (string) $datos['id_depositodestino'],
            'fecha_transferencia' => $datos['fecha_transferencia'],
            'fecha_recibido' => $datos['fecha_recibido'],
            'observacion' => $datos['observacion'] ?? '',
        ];
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'id_depositoorigen' => ['required', 'integer', 'exists:deposito,id_deposito'],
            'id_depositodestino' => [
                'required', 'integer', 'exists:deposito,id_deposito',
                Rule::notIn([$request->input('id_depositoorigen')]),
            ],
            'fecha_transferencia' => ['required', 'date'],
            'fecha_recibido' => ['required', 'date', 'after_or_equal:fecha_transferencia'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'id_depositodestino.not_in' => 'El depósito de destino debe ser distinto al de origen.',
        ], [
            'id_depositoorigen' => 'depósito de origen',
            'id_depositodestino' => 'depósito de destino',
            'fecha_transferencia' => 'fecha de transferencia',
            'fecha_recibido' => 'fecha de recepción',
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.cantidad' => 'cantidad',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material']);

        return $datos;
    }
}

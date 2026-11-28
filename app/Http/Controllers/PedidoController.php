<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Pedido de compra: internal purchase request (header `pedido` +
 * `detalle_pedido`, composite PK on id_pedido + id_material).
 *
 * Legacy reference: pedido_index.php / pedido_agregar.php / pedido_detalles.php
 * / pedido_control.php / pedido_anular.php.
 */
class PedidoController extends Controller
{
    use ManejaDocumentos;

    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);
        $estado = $this->filtroEntero($request, 'estado');

        $pedidos = Pedido::with(['usuario', 'sucursal', 'estado'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                '(id_pedido || upper(observacion)) like upper(?)',
                ['%'.$buscar.'%']
            ))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_pedido')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.pedido.index', [
            'pedidos' => $pedidos,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
        ]);
    }

    public function create(): View
    {
        return view('modulos.pedido.create', [
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'materiales' => $this->materialesParaJs(),
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $pedido = DB::transaction(function () use ($datos, $request) {
            $pedido = Pedido::create([
                'fecha' => $datos['fecha'],
                'observacion' => $datos['observacion'] ?? '',
                'id_sucursal' => $datos['id_sucursal'],
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($pedido->id_pedido, $datos['detalles']);

            return $pedido;
        });

        return redirect()
            ->route('pedido.index')
            ->with('status', "Pedido Nro. {$pedido->id_pedido} registrado correctamente.");
    }

    public function edit(Pedido $pedido): View
    {
        return view('modulos.pedido.edit', [
            'pedido' => $pedido,
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'materiales' => $this->materialesParaJs(),
            'detalles' => DetallePedido::where('id_pedido', $pedido->id_pedido)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'cantidad' => (int) $d->cantidad,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, Pedido $pedido): RedirectResponse
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $pedido) {
            $pedido->update([
                'fecha' => $datos['fecha'],
                'observacion' => $datos['observacion'] ?? '',
                'id_sucursal' => $datos['id_sucursal'],
            ]);

            // Composite PK: replace the whole detail set instead of diffing it.
            DetallePedido::where('id_pedido', $pedido->id_pedido)->delete();
            $this->guardarDetalles($pedido->id_pedido, $datos['detalles']);
        });

        return redirect()
            ->route('pedido.index')
            ->with('status', "Pedido Nro. {$pedido->id_pedido} actualizado correctamente.");
    }

    /**
     * Soft cancel, matching legacy pedido_anular.php: the header keeps its
     * detail rows (and any orden de compra pointing at it stays valid) and just
     * moves to estado ANULADO.
     */
    public function destroy(Pedido $pedido): RedirectResponse
    {
        $pedido->update(['id_estado' => self::ESTADO_ANULADO]);

        return redirect()
            ->route('pedido.index')
            ->with('status', "Pedido Nro. {$pedido->id_pedido} anulado correctamente.");
    }

    /** @param array<int, array<string, mixed>> $detalles */
    private function guardarDetalles(int $idPedido, array $detalles): void
    {
        foreach ($detalles as $fila) {
            DetallePedido::create([
                'id_pedido' => $idPedido,
                'id_material' => (int) $fila['id_material'],
                'cantidad' => (int) $fila['cantidad'],
                // Flag set by the orden de compra module once the line is ordered.
                'det_orden' => false,
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [], [
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.cantidad' => 'cantidad',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material']);

        return $datos;
    }
}

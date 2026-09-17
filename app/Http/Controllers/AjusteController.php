<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManejaDocumentos;
use App\Models\Ajuste;
use App\Models\DetalleAjuste;
use App\Models\Deposito;
use App\Models\MotivoAjuste;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Ajuste de inventario: header `ajuste` + `detalle_ajuste` (composite PK on
 * id_ajuste + id_material + id_deposito, plus an FK to
 * stock(id_material, id_deposito) and to the `motivo_ajuste` lookup).
 *
 * `detalle_ajuste.cantidad_ajuste` is read as a SIGNED delta applied to
 * `stock.cantidad`: positive adds units (found stock, initial count), negative
 * removes them (breakage, loss). Editing reverses the previous deltas before
 * applying the new ones, and anulling reverses them outright, so `stock` always
 * matches the set of non-cancelled ajustes.
 *
 * Legacy reference: ajuste_index.php / ajuste_agregar.php / ajuste_detalles.php
 * / ajuste_control.php.
 */
class AjusteController extends Controller
{
    use ManejaDocumentos;

    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $estado = $request->query('estado');

        $ajustes = Ajuste::with(['usuario', 'sucursal', 'estado'])
            ->when($buscar, fn ($q) => $q->whereRaw('id_ajuste::text like ?', ['%'.$buscar.'%']))
            ->when($estado !== null && $estado !== '', fn ($q) => $q->where('id_estado', $estado))
            ->orderByDesc('id_ajuste')
            ->get();

        $lineas = DetalleAjuste::whereIn('id_ajuste', $ajustes->pluck('id_ajuste'))
            ->get()
            ->groupBy('id_ajuste');

        return view('modulos.ajuste.index', [
            'ajustes' => $ajustes,
            'lineas' => $lineas,
            'buscar' => $buscar,
            'estado' => $estado,
            'estados' => $this->estados(),
        ]);
    }

    public function create(): View
    {
        return view('modulos.ajuste.create', $this->datosFormulario() + [
            'detalles' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $ajuste = DB::transaction(function () use ($datos, $request) {
            $ajuste = Ajuste::create([
                'fecha' => $datos['fecha'],
                'id_sucursal' => $datos['id_sucursal'],
                'id_usu' => $request->user()->id_usu,
                'id_estado' => self::ESTADO_PENDIENTE,
            ]);

            $this->guardarDetalles($ajuste->id_ajuste, $datos['detalles']);

            return $ajuste;
        });

        return redirect()
            ->route('ajuste.index')
            ->with('status', "Ajuste Nro. {$ajuste->id_ajuste} registrado y aplicado al stock.");
    }

    public function edit(Ajuste $ajuste): View
    {
        abort_if((int) $ajuste->id_estado === self::ESTADO_ANULADO, 404, 'El ajuste está anulado y no puede editarse.');

        return view('modulos.ajuste.edit', $this->datosFormulario() + [
            'ajuste' => $ajuste,
            'detalles' => DetalleAjuste::where('id_ajuste', $ajuste->id_ajuste)
                ->orderBy('id_material')
                ->get()
                ->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'id_deposito' => $d->id_deposito,
                    'cantidad_ajuste' => (int) $d->cantidad_ajuste,
                    'id_motivoajuste' => $d->id_motivoajuste,
                ])->values()->all(),
        ]);
    }

    public function update(Request $request, Ajuste $ajuste): RedirectResponse
    {
        abort_if((int) $ajuste->id_estado === self::ESTADO_ANULADO, 404, 'El ajuste está anulado y no puede editarse.');

        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $ajuste) {
            $ajuste->update([
                'fecha' => $datos['fecha'],
                'id_sucursal' => $datos['id_sucursal'],
            ]);

            // Undo the stock movement of the previous detail set, then replace it.
            $this->revertirStock($ajuste);
            DetalleAjuste::where('id_ajuste', $ajuste->id_ajuste)->delete();
            $this->guardarDetalles($ajuste->id_ajuste, $datos['detalles']);
        });

        return redirect()
            ->route('ajuste.index')
            ->with('status', "Ajuste Nro. {$ajuste->id_ajuste} actualizado y reaplicado al stock.");
    }

    /**
     * Soft cancel: `ajuste` has an id_estado FK to the shared `estado` lookup,
     * so we move the header to ANULADO and reverse its stock movement, keeping
     * the audit trail of what was adjusted and why.
     */
    public function destroy(Ajuste $ajuste): RedirectResponse
    {
        if ((int) $ajuste->id_estado === self::ESTADO_ANULADO) {
            return redirect()->route('ajuste.index')->with('status', 'El ajuste ya estaba anulado.');
        }

        DB::transaction(function () use ($ajuste) {
            $this->revertirStock($ajuste);
            $ajuste->update(['id_estado' => self::ESTADO_ANULADO]);
        });

        return redirect()
            ->route('ajuste.index')
            ->with('status', "Ajuste Nro. {$ajuste->id_ajuste} anulado; el stock fue revertido.");
    }

    /** @param array<int, array<string, mixed>> $detalles */
    private function guardarDetalles(int $idAjuste, array $detalles): void
    {
        foreach ($detalles as $fila) {
            $idMaterial = (int) $fila['id_material'];
            $idDeposito = (int) $fila['id_deposito'];
            $cantidad = (int) $fila['cantidad_ajuste'];

            // FK detalle_ajuste -> stock(id_material, id_deposito): the row has
            // to exist before the detail line can be inserted.
            $this->moverStock($idMaterial, $idDeposito, $cantidad);

            DetalleAjuste::create([
                'id_ajuste' => $idAjuste,
                'id_material' => $idMaterial,
                'id_deposito' => $idDeposito,
                // detalle_ajuste.cantidad_ajuste is a varchar column in golden_zeus.
                'cantidad_ajuste' => (string) $cantidad,
                'id_motivoajuste' => (int) $fila['id_motivoajuste'],
            ]);
        }
    }

    private function revertirStock(Ajuste $ajuste): void
    {
        if ((int) $ajuste->id_estado === self::ESTADO_ANULADO) {
            return; // Already reversed when it was cancelled.
        }

        foreach (DetalleAjuste::where('id_ajuste', $ajuste->id_ajuste)->get() as $linea) {
            $this->moverStock(
                (int) $linea->id_material,
                (int) $linea->id_deposito,
                -1 * (int) $linea->cantidad_ajuste
            );
        }
    }

    /** @return array<string, mixed> */
    private function datosFormulario(): array
    {
        return [
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'depositos' => Deposito::with('sucursal')->orderBy('depo_des')->get(),
            'motivos' => MotivoAjuste::orderBy('motaj_des')->get(),
            'materiales' => $this->materialesParaJs(),
        ];
    }

    /** @return array<string, mixed> */
    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_material' => ['required', 'integer', 'exists:material,id_material'],
            'detalles.*.id_deposito' => ['required', 'integer', 'exists:deposito,id_deposito'],
            'detalles.*.cantidad_ajuste' => ['required', 'integer', 'not_in:0'],
            'detalles.*.id_motivoajuste' => ['required', 'integer', 'exists:motivo_ajuste,id_motivoajuste'],
        ], [
            'detalles.*.cantidad_ajuste.not_in' => 'La cantidad del ajuste no puede ser cero.',
        ], [
            'detalles' => 'detalle',
            'detalles.*.id_material' => 'material',
            'detalles.*.id_deposito' => 'depósito',
            'detalles.*.cantidad_ajuste' => 'cantidad',
            'detalles.*.id_motivoajuste' => 'motivo',
        ]);

        $datos['detalles'] = array_values($datos['detalles']);
        // Composite PK is (id_ajuste, id_material, id_deposito).
        $this->rechazarDetallesDuplicados($datos['detalles'], ['id_material', 'id_deposito']);

        return $datos;
    }
}

<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Estado;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Helpers shared by the purchasing header+detail documents (pedido, orden de
 * compra, factura de compra, remision, ajuste, nota de credito/debito).
 *
 * The detail tables all use composite primary keys, so rows are always written
 * with explicit ->where() / ->insert() calls instead of Eloquent's id-based
 * helpers, and an update replaces the whole detail set inside a transaction.
 */
trait ManejaDocumentos
{
    /** `estado` row used as the "cancelled" state (legacy *_anular.php). */
    private const ESTADO_ANULADO = 0;

    /** `estado` row a freshly created document starts in (legacy *_control.php case 1). */
    private const ESTADO_PENDIENTE = 2;

    /**
     * Reject a detail set that repeats the same key, which would violate the
     * composite primary key with a raw SQL error instead of a friendly message.
     *
     * @param  array<int, array<string, mixed>>  $detalles
     * @param  array<int, string>  $claves
     */
    protected function rechazarDetallesDuplicados(array $detalles, array $claves): void
    {
        $vistos = [];

        foreach ($detalles as $i => $fila) {
            $clave = implode('|', array_map(fn ($c) => (string) ($fila[$c] ?? ''), $claves));

            if (isset($vistos[$clave])) {
                throw ValidationException::withMessages([
                    'detalles.'.$i.'.id_material' => 'El material se repite en el detalle; agrúpelo en una sola línea.',
                ]);
            }

            $vistos[$clave] = true;
        }
    }

    /**
     * `detalle_ajuste`, `detalle_ncreditocomp` and `detalle_ndebitocomp` all
     * carry an FK to stock(id_material, id_deposito), so the stock row has to
     * exist before the detail row can be inserted. golden_zeus ships with an
     * empty `stock` table, so we create the missing row at zero rather than
     * blocking the module.
     */
    protected function asegurarStock(int $idMaterial, int $idDeposito): void
    {
        $existe = DB::table('stock')
            ->where('id_material', $idMaterial)
            ->where('id_deposito', $idDeposito)
            ->exists();

        if (! $existe) {
            DB::table('stock')->insert([
                'id_material' => $idMaterial,
                'id_deposito' => $idDeposito,
                'cantidad' => '0',
            ]);
        }
    }

    /**
     * Apply a signed delta to stock.cantidad (stored as varchar in golden_zeus).
     */
    protected function moverStock(int $idMaterial, int $idDeposito, int $delta): void
    {
        $this->asegurarStock($idMaterial, $idDeposito);

        $actual = (int) DB::table('stock')
            ->where('id_material', $idMaterial)
            ->where('id_deposito', $idDeposito)
            ->value('cantidad');

        DB::table('stock')
            ->where('id_material', $idMaterial)
            ->where('id_deposito', $idDeposito)
            ->update(['cantidad' => (string) ($actual + $delta)]);
    }

    /** Materials, ordered for the line-item selects. */
    protected function materiales()
    {
        return Material::with('impuesto')->orderBy('descripcion')->get();
    }

    /** Shape used by the vanilla-JS line editor in the Blade forms. */
    protected function materialesParaJs()
    {
        return $this->materiales()->map(fn ($m) => [
            'id' => $m->id_material,
            'descripcion' => $m->descripcion,
            'precio' => (int) $m->precio,
            'impuesto' => $m->impuesto->imp_des ?? '',
        ])->values();
    }

    protected function estados()
    {
        return Estado::orderBy('id_estado')->get();
    }
}

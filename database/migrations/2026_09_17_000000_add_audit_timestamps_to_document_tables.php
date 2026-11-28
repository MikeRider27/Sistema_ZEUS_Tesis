<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Audit trail (created_at / updated_at) on the transactional document tables.
 *
 * These columns were originally added by hand on the development database,
 * but docker/postgres/init.sql predates that change. Since the matching
 * Eloquent models have $timestamps = true, any database restored from the
 * dump would fail on every insert. This migration brings any database
 * (the bundled container or an external server) to the expected schema.
 *
 * Idempotent: columns that already exist are skipped. Existing rows keep
 * NULL timestamps, since that history was never recorded.
 */
return new class extends Migration
{
    private const TABLES = [
        'pedido',
        'ord_compra',
        'factura_compra',
        'remision',
        'ajuste',
        'nota_creditocomp',
        'nota_debitocomp',
        'recepcion',
        'diagnostico',
        'presupuesto',
        'orden_trabajo',
        'gest_material',
        'trabajos_realizados',
        'control_calidad',
        'garantia',
        'aperturacierrecaja',
        'factura',
        'cobros',
        'arqueo',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (! Schema::hasColumn($table, 'created_at')) {
                    $blueprint->timestamp('created_at')->nullable();
                }
                if (! Schema::hasColumn($table, 'updated_at')) {
                    $blueprint->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $columns = array_values(array_filter(
                    ['created_at', 'updated_at'],
                    fn (string $column) => Schema::hasColumn($table, $column),
                ));

                if ($columns !== []) {
                    $blueprint->dropColumn($columns);
                }
            });
        }
    }
};

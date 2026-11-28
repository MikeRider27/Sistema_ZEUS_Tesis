<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The legacy data stored menu labels without Spanish accents
 * ("Gestion de Facturacion", "Nota de Credito"…). Only display names
 * change; routes use pag_direc, which stays the same.
 *
 * Each row is updated only while it still holds the original legacy text,
 * so names an administrator already edited are left alone.
 */
return new class extends Migration
{
    private const MODULOS = [
        2 => ['Gestion de Compras', 'Gestión de Compras'],
        3 => ['Gestion de Servicios', 'Gestión de Servicios'],
        4 => ['Gestion de Facturacion', 'Gestión de Facturación'],
        5 => ['Gestion de Informes', 'Gestión de Informes'],
    ];

    private const PAGINAS = [
        10 => ['Nota de Remision', 'Nota de Remisión'],
        12 => ['Nota de Credito', 'Nota de Crédito'],
        13 => ['Nota de Debito', 'Nota de Débito'],
        14 => ['Recepcion', 'Recepción'],
        15 => ['Diagnostico', 'Diagnóstico'],
        21 => ['Garantia', 'Garantía'],
        28 => ['Informes de Facturacion', 'Informes de Facturación'],
        33 => ['Modulos', 'Módulos'],
        34 => ['Paginas', 'Páginas'],
        40 => ['Vehiculo', 'Vehículo'],
    ];

    public function up(): void
    {
        $this->rename(fn (array $pair) => $pair);
    }

    public function down(): void
    {
        $this->rename(fn (array $pair) => array_reverse($pair));
    }

    private function rename(callable $direction): void
    {
        DB::transaction(function () use ($direction) {
            foreach (self::MODULOS as $id => $pair) {
                [$from, $to] = $direction($pair);
                // trim(): some legacy names carry a trailing space ("Gestion de Compras ")
                DB::table('modulos')->where('id_modulo', $id)->whereRaw('trim(modu_nombre) = ?', [$from])->update(['modu_nombre' => $to]);
            }

            foreach (self::PAGINAS as $id => $pair) {
                [$from, $to] = $direction($pair);
                DB::table('paginas')->where('id_pag', $id)->whereRaw('trim(pag_nombre) = ?', [$from])->update(['pag_nombre' => $to]);
            }
        });
    }
};

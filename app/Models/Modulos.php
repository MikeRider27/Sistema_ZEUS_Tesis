<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulos extends Model
{
    protected $table = 'modulos';
    protected $primaryKey = 'id_modulo';
    public $timestamps = false;
    protected $guarded = ['id_modulo'];

    /** Font Awesome icon per legacy module id (sidebar and dashboard). */
    private const ICONOS = [
        1 => 'fa-cogs',            // Mantenimiento y Seguridad
        2 => 'fa-shopping-cart',   // Gestión de Compras
        3 => 'fa-wrench',          // Gestión de Servicios
        4 => 'fa-money',           // Gestión de Facturación
        5 => 'fa-bar-chart',       // Gestión de Informes
        6 => 'fa-sliders',         // Configuraciones
        7 => 'fa-shield',          // Administrar Accesos
    ];

    public function icono(): string
    {
        return self::ICONOS[$this->id_modulo] ?? 'fa-folder-o';
    }

    public function paginas()
    {
        return $this->hasMany(\App\Models\Paginas::class, 'id_modulo', 'id_modulo');
    }
}

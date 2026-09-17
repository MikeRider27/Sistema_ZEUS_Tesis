<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piezas extends Model
{
    protected $table = 'piezas';
    protected $primaryKey = 'id_piezas';
    public $timestamps = false;
    protected $guarded = ['id_piezas'];

    public function impuesto()
    {
        return $this->belongsTo(\App\Models\Impuesto::class, 'id_impuesto', 'id_impuesto');
    }

    public function tipoVehiculo()
    {
        return $this->belongsTo(\App\Models\TipoVehiculo::class, 'id_tipvehiculo', 'id_tipvehiculo');
    }

    public function detPrepPzas()
    {
        return $this->hasMany(\App\Models\DetPrepPza::class, 'id_piezas', 'id_piezas');
    }

    public function detalleDiagnosticos()
    {
        return $this->hasMany(\App\Models\DetalleDiagnostico::class, 'id_piezas', 'id_piezas');
    }

    public function detalleFacturas()
    {
        return $this->hasMany(\App\Models\DetalleFactura::class, 'id_piezas', 'id_piezas');
    }

    public function detalleOrdPiezas()
    {
        return $this->hasMany(\App\Models\DetalleOrdPiezas::class, 'id_piezas', 'id_piezas');
    }

    public function detalleTrabReales()
    {
        return $this->hasMany(\App\Models\DetalleTrabReal::class, 'id_piezas', 'id_piezas');
    }
}

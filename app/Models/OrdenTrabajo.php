<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenTrabajo extends Model
{
    protected $table = 'orden_trabajo';
    protected $primaryKey = 'id_ordtrab';
    public $timestamps = false;
    protected $guarded = ['id_ordtrab'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function presupuesto()
    {
        return $this->belongsTo(\App\Models\Presupuesto::class, 'id_presupuesto', 'id_presupuesto');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function vehiculo()
    {
        return $this->belongsTo(\App\Models\Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }

    public function detalleOrdPiezas()
    {
        return $this->hasMany(\App\Models\DetalleOrdPiezas::class, 'id_ordtrab', 'id_ordtrab');
    }

    public function gestMateriales()
    {
        return $this->hasMany(\App\Models\GestMaterial::class, 'id_ordtrab', 'id_ordtrab');
    }

    public function trabajosRealizados()
    {
        return $this->hasMany(\App\Models\TrabajosRealizados::class, 'id_ordtrab', 'id_ordtrab');
    }
}

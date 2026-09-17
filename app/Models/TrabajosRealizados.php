<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrabajosRealizados extends Model
{
    protected $table = 'trabajos_realizados';
    protected $primaryKey = 'id_trabreal';
    public $timestamps = false;
    protected $guarded = ['id_trabreal'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function ordenTrabajo()
    {
        return $this->belongsTo(\App\Models\OrdenTrabajo::class, 'id_ordtrab', 'id_ordtrab');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function controlCalidades()
    {
        return $this->hasMany(\App\Models\ControlCalidad::class, 'id_trabreal', 'id_trabreal');
    }

    public function detalleTrabReales()
    {
        return $this->hasMany(\App\Models\DetalleTrabReal::class, 'id_trabreal', 'id_trabreal');
    }
}

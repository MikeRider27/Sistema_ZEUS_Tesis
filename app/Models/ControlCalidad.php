<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlCalidad extends Model
{
    protected $table = 'control_calidad';
    protected $primaryKey = 'id_ccalidad';
    public $timestamps = false;
    protected $guarded = ['id_ccalidad'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function trabajosRealizados()
    {
        return $this->belongsTo(\App\Models\TrabajosRealizados::class, 'id_trabreal', 'id_trabreal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleCcalidades()
    {
        return $this->hasMany(\App\Models\DetalleCcalidad::class, 'id_ccalidad', 'id_ccalidad');
    }
}

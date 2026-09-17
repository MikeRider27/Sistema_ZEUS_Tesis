<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
    protected $table = 'ajuste';
    protected $primaryKey = 'id_ajuste';
    public $timestamps = false;
    protected $guarded = ['id_ajuste'];

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleAjustes()
    {
        return $this->hasMany(\App\Models\DetalleAjuste::class, 'id_ajuste', 'id_ajuste');
    }
}

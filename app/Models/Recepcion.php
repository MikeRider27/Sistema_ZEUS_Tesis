<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recepcion extends Model
{
    protected $table = 'recepcion';
    protected $primaryKey = 'id_recepcion';
    public $timestamps = false;
    protected $guarded = ['id_recepcion'];

    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function combustible()
    {
        return $this->belongsTo(\App\Models\Combustible::class, 'id_combustible', 'id_combustible');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function nivel()
    {
        return $this->belongsTo(\App\Models\Nivel::class, 'id_nivel', 'id_nivel');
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

    public function diagnosticos()
    {
        return $this->hasMany(\App\Models\Diagnostico::class, 'id_recepcion', 'id_recepcion');
    }

    public function garantias()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'id_recepcion', 'id_recepcion');
    }

    public function gestMateriales()
    {
        return $this->hasMany(\App\Models\GestMaterial::class, 'id_recepcion', 'id_recepcion');
    }
}

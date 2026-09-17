<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GestMaterial extends Model
{
    protected $table = 'gest_material';
    protected $primaryKey = 'id_gmaterial';
    public $timestamps = false;
    protected $guarded = ['id_gmaterial'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function funcionario()
    {
        return $this->belongsTo(\App\Models\Funcionario::class, 'id_funcionario', 'id_funcionario');
    }

    public function ordenTrabajo()
    {
        return $this->belongsTo(\App\Models\OrdenTrabajo::class, 'id_ordtrab', 'id_ordtrab');
    }

    public function recepcion()
    {
        return $this->belongsTo(\App\Models\Recepcion::class, 'id_recepcion', 'id_recepcion');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleGmates()
    {
        return $this->hasMany(\App\Models\DetalleGmat::class, 'id_gmaterial', 'id_gmaterial');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    protected $table = 'presupuesto';
    protected $primaryKey = 'id_presupuesto';
    public $timestamps = false;
    protected $guarded = ['id_presupuesto'];

    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function diagnostico()
    {
        return $this->belongsTo(\App\Models\Diagnostico::class, 'id_diagnostico', 'id_diagnostico');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detPrepPzas()
    {
        return $this->hasMany(\App\Models\DetPrepPza::class, 'id_presupuesto', 'id_presupuesto');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_presupuesto', 'id_presupuesto');
    }

    public function ordenTrabajos()
    {
        return $this->hasMany(\App\Models\OrdenTrabajo::class, 'id_presupuesto', 'id_presupuesto');
    }
}

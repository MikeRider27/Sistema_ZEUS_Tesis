<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    protected $table = 'diagnostico';
    protected $primaryKey = 'id_diagnostico';
    public $timestamps = false;
    protected $guarded = ['id_diagnostico'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function recepcion()
    {
        return $this->belongsTo(\App\Models\Recepcion::class, 'id_recepcion', 'id_recepcion');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleDiagnosticos()
    {
        return $this->hasMany(\App\Models\DetalleDiagnostico::class, 'id_diagnostico', 'id_diagnostico');
    }

    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'id_diagnostico', 'id_diagnostico');
    }
}

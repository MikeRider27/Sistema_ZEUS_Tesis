<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Garantia extends Model
{
    protected $table = 'garantia';
    protected $primaryKey = 'id_garantia';
    public $timestamps = false;
    protected $guarded = ['id_garantia'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function motivoGarantia()
    {
        return $this->belongsTo(\App\Models\MotivoGarantia::class, 'id_motgar', 'id_motgar');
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
}

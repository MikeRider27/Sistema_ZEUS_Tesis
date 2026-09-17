<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remision extends Model
{
    protected $table = 'remision';
    protected $primaryKey = 'id_remision';
    public $timestamps = false;
    protected $guarded = ['id_remision'];

    public function deposito()
    {
        return $this->belongsTo(\App\Models\Deposito::class, 'id_depositoorigen', 'id_deposito');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleRemisiones()
    {
        return $this->hasMany(\App\Models\DetalleRemision::class, 'id_remision', 'id_remision');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aperturacierrecaja extends Model
{
    protected $table = 'aperturacierrecaja';
    protected $primaryKey = 'id_apcica';
    public $timestamps = false;
    protected $guarded = ['id_apcica'];

    public function caja()
    {
        return $this->belongsTo(\App\Models\Caja::class, 'id_caja', 'id_caja');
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

    public function arqueos()
    {
        return $this->hasMany(\App\Models\Arqueo::class, 'id_apcica', 'id_apcica');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_apcica', 'id_apcica');
    }
}

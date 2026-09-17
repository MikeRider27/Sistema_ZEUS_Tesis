<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cobros extends Model
{
    protected $table = 'cobros';
    protected $primaryKey = 'id_cobros';
    public $timestamps = false;
    protected $guarded = ['id_cobros'];

    public function aperturacierrecaja()
    {
        return $this->belongsTo(\App\Models\Aperturacierrecaja::class, 'id_apcica', 'id_apcica');
    }

    public function banco()
    {
        return $this->belongsTo(\App\Models\Banco::class, 'id_banco', 'id_banco');
    }

    public function cuentasAcobrar()
    {
        return $this->belongsTo(\App\Models\CuentasAcobrar::class, 'id_ctacobrar', 'id_ctacobrar');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function formapago()
    {
        return $this->belongsTo(\App\Models\Formapago::class, 'id_forma', 'id_forma');
    }

    public function tarjetas()
    {
        return $this->belongsTo(\App\Models\Tarjetas::class, 'id_tarjetas', 'id_tarjetas');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }
}

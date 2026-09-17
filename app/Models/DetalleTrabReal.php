<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleTrabReal extends Model
{
    protected $table = 'detalle_trab_real';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function funcionario()
    {
        return $this->belongsTo(\App\Models\Funcionario::class, 'id_funcionario', 'id_funcionario');
    }

    public function piezas()
    {
        return $this->belongsTo(\App\Models\Piezas::class, 'id_piezas', 'id_piezas');
    }

    public function trabajosRealizados()
    {
        return $this->belongsTo(\App\Models\TrabajosRealizados::class, 'id_trabreal', 'id_trabreal');
    }
}

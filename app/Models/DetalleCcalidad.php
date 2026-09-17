<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCcalidad extends Model
{
    protected $table = 'detalle_ccalidad';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function controlCalidad()
    {
        return $this->belongsTo(\App\Models\ControlCalidad::class, 'id_ccalidad', 'id_ccalidad');
    }

    public function etapas()
    {
        return $this->belongsTo(\App\Models\Etapas::class, 'id_etapa', 'id_etapa');
    }
}

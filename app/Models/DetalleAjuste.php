<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleAjuste extends Model
{
    protected $table = 'detalle_ajuste';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function ajuste()
    {
        return $this->belongsTo(\App\Models\Ajuste::class, 'id_ajuste', 'id_ajuste');
    }

    public function motivoAjuste()
    {
        return $this->belongsTo(\App\Models\MotivoAjuste::class, 'id_motivoajuste', 'id_motivoajuste');
    }
}

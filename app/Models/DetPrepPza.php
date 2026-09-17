<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetPrepPza extends Model
{
    protected $table = 'det_prep_pza';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function damage()
    {
        return $this->belongsTo(\App\Models\Damage::class, 'id_damage', 'id_damage');
    }

    public function piezas()
    {
        return $this->belongsTo(\App\Models\Piezas::class, 'id_piezas', 'id_piezas');
    }

    public function presupuesto()
    {
        return $this->belongsTo(\App\Models\Presupuesto::class, 'id_presupuesto', 'id_presupuesto');
    }
}

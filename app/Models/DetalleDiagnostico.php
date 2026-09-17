<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleDiagnostico extends Model
{
    protected $table = 'detalle_diagnostico';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function damage()
    {
        return $this->belongsTo(\App\Models\Damage::class, 'id_damage', 'id_damage');
    }

    public function diagnostico()
    {
        return $this->belongsTo(\App\Models\Diagnostico::class, 'id_diagnostico', 'id_diagnostico');
    }

    public function piezas()
    {
        return $this->belongsTo(\App\Models\Piezas::class, 'id_piezas', 'id_piezas');
    }
}

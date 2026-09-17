<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrdPiezas extends Model
{
    protected $table = 'detalle_ord_piezas';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function damage()
    {
        return $this->belongsTo(\App\Models\Damage::class, 'id_damage', 'id_damage');
    }

    public function ordenTrabajo()
    {
        return $this->belongsTo(\App\Models\OrdenTrabajo::class, 'id_ordtrab', 'id_ordtrab');
    }

    public function piezas()
    {
        return $this->belongsTo(\App\Models\Piezas::class, 'id_piezas', 'id_piezas');
    }
}

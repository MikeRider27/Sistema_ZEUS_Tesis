<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleNcreditocomp extends Model
{
    protected $table = 'detalle_ncreditocomp';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function notaCreditocomp()
    {
        return $this->belongsTo(\App\Models\NotaCreditocomp::class, 'id_ncredcomp', 'id_ncredcomp');
    }
}

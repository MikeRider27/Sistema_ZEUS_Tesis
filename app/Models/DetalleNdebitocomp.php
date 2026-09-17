<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleNdebitocomp extends Model
{
    protected $table = 'detalle_ndebitocomp';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function notaDebitocomp()
    {
        return $this->belongsTo(\App\Models\NotaDebitocomp::class, 'id_ndebcomp', 'id_ndebcomp');
    }
}

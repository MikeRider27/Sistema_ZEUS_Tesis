<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleGmat extends Model
{
    protected $table = 'detalle_gmat';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function gestMaterial()
    {
        return $this->belongsTo(\App\Models\GestMaterial::class, 'id_gmaterial', 'id_gmaterial');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleRemision extends Model
{
    protected $table = 'detalle_remision';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class, 'id_material', 'id_material');
    }

    public function remision()
    {
        return $this->belongsTo(\App\Models\Remision::class, 'id_remision', 'id_remision');
    }
}

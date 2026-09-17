<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    protected $table = 'detalle_compra';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function facturaCompra()
    {
        return $this->belongsTo(\App\Models\FacturaCompra::class, 'id_compra', 'id_compra');
    }

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class, 'id_material', 'id_material');
    }
}

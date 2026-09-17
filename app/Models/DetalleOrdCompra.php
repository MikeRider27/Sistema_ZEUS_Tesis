<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrdCompra extends Model
{
    protected $table = 'detalle_ord_compra';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class, 'id_material', 'id_material');
    }

    public function ordCompra()
    {
        return $this->belongsTo(\App\Models\OrdCompra::class, 'id_ord_compra', 'id_ord_compra');
    }
}

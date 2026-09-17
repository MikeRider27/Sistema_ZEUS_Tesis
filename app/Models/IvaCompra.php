<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvaCompra extends Model
{
    protected $table = 'iva_compra';
    protected $primaryKey = 'id_numero';
    public $timestamps = false;
    protected $guarded = ['id_numero'];

    public function facturaCompra()
    {
        return $this->belongsTo(\App\Models\FacturaCompra::class, 'id_compra', 'id_compra');
    }
}

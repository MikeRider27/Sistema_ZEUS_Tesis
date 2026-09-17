<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvaVenta extends Model
{
    protected $table = 'iva_venta';
    protected $primaryKey = 'id_num';
    public $timestamps = false;
    protected $guarded = ['id_num'];

    public function factura()
    {
        return $this->belongsTo(\App\Models\Factura::class, 'id_factura', 'id_factura');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleFactura extends Model
{
    protected $table = 'detalle_factura';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function factura()
    {
        return $this->belongsTo(\App\Models\Factura::class, 'id_factura', 'id_factura');
    }

    public function piezas()
    {
        return $this->belongsTo(\App\Models\Piezas::class, 'id_piezas', 'id_piezas');
    }
}

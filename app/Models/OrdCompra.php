<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdCompra extends Model
{
    protected $table = 'ord_compra';
    protected $primaryKey = 'id_ord_compra';
    public $timestamps = false;
    protected $guarded = ['id_ord_compra'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function pedido()
    {
        return $this->belongsTo(\App\Models\Pedido::class, 'id_pedido', 'id_pedido');
    }

    public function proveedor()
    {
        return $this->belongsTo(\App\Models\Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleOrdCompras()
    {
        return $this->hasMany(\App\Models\DetalleOrdCompra::class, 'id_ord_compra', 'id_ord_compra');
    }

    public function facturaCompras()
    {
        return $this->hasMany(\App\Models\FacturaCompra::class, 'id_ord_compra', 'id_ord_compra');
    }
}

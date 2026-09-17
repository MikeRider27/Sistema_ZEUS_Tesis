<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacturaCompra extends Model
{
    protected $table = 'factura_compra';
    protected $primaryKey = 'id_compra';
    public $timestamps = false;
    protected $guarded = ['id_compra'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function ordCompra()
    {
        return $this->belongsTo(\App\Models\OrdCompra::class, 'id_ord_compra', 'id_ord_compra');
    }

    public function proveedor()
    {
        return $this->belongsTo(\App\Models\Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function cuentasApagares()
    {
        return $this->hasMany(\App\Models\CuentasApagar::class, 'id_compra', 'id_compra');
    }

    public function detalleCompras()
    {
        return $this->hasMany(\App\Models\DetalleCompra::class, 'id_compra', 'id_compra');
    }

    public function ivaCompras()
    {
        return $this->hasMany(\App\Models\IvaCompra::class, 'id_compra', 'id_compra');
    }

    public function notaCreditocompes()
    {
        return $this->hasMany(\App\Models\NotaCreditocomp::class, 'id_compra', 'id_compra');
    }

    public function notaDebitocompes()
    {
        return $this->hasMany(\App\Models\NotaDebitocomp::class, 'id_compra', 'id_compra');
    }
}

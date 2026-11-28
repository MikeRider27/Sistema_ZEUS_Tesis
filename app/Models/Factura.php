<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'id_factura';
    public $timestamps = true;
    protected $guarded = ['id_factura'];

    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function presupuesto()
    {
        return $this->belongsTo(\App\Models\Presupuesto::class, 'id_presupuesto', 'id_presupuesto');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function timbrado()
    {
        return $this->belongsTo(\App\Models\Timbrado::class, 'id_timbrado', 'id_timbrado');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function cuentasAcobrares()
    {
        return $this->hasMany(\App\Models\CuentasAcobrar::class, 'id_factura', 'id_factura');
    }

    public function detalleFacturas()
    {
        return $this->hasMany(\App\Models\DetalleFactura::class, 'id_factura', 'id_factura');
    }

    public function ivaVentas()
    {
        return $this->hasMany(\App\Models\IvaVenta::class, 'id_factura', 'id_factura');
    }

    /** SIFEN electronic-invoice state (App\Services\Sifen). */
    public function facturaElectronica()
    {
        return $this->hasOne(\App\Models\FacturaElectronica::class, 'id_factura', 'id_factura');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaCreditocomp extends Model
{
    protected $table = 'nota_creditocomp';
    protected $primaryKey = 'id_ncredcomp';
    public $timestamps = false;
    protected $guarded = ['id_ncredcomp'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function facturaCompra()
    {
        return $this->belongsTo(\App\Models\FacturaCompra::class, 'id_compra', 'id_compra');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleNcreditocompes()
    {
        return $this->hasMany(\App\Models\DetalleNcreditocomp::class, 'id_ncredcomp', 'id_ncredcomp');
    }
}

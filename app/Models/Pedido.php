<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedido';
    protected $primaryKey = 'id_pedido';
    public $timestamps = false;
    protected $guarded = ['id_pedido'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detallePedidos()
    {
        return $this->hasMany(\App\Models\DetallePedido::class, 'id_pedido', 'id_pedido');
    }

    public function ordCompras()
    {
        return $this->hasMany(\App\Models\OrdCompra::class, 'id_pedido', 'id_pedido');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursal';
    protected $primaryKey = 'id_sucursal';
    public $timestamps = false;
    protected $guarded = ['id_sucursal'];

    public function ajustes()
    {
        return $this->hasMany(\App\Models\Ajuste::class, 'id_sucursal', 'id_sucursal');
    }

    public function facturaCompras()
    {
        return $this->hasMany(\App\Models\FacturaCompra::class, 'id_sucursal', 'id_sucursal');
    }

    public function ordCompras()
    {
        return $this->hasMany(\App\Models\OrdCompra::class, 'id_sucursal', 'id_sucursal');
    }

    public function aperturacierrecajas()
    {
        return $this->hasMany(\App\Models\Aperturacierrecaja::class, 'id_sucursal', 'id_sucursal');
    }

    public function controlCalidades()
    {
        return $this->hasMany(\App\Models\ControlCalidad::class, 'id_sucursal', 'id_sucursal');
    }

    public function depositos()
    {
        return $this->hasMany(\App\Models\Deposito::class, 'id_sucursal', 'id_sucursal');
    }

    public function diagnosticos()
    {
        return $this->hasMany(\App\Models\Diagnostico::class, 'id_sucursal', 'id_sucursal');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_sucursal', 'id_sucursal');
    }

    public function garantias()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'id_sucursal', 'id_sucursal');
    }

    public function notaCreditocompes()
    {
        return $this->hasMany(\App\Models\NotaCreditocomp::class, 'id_sucursal', 'id_sucursal');
    }

    public function ordenTrabajos()
    {
        return $this->hasMany(\App\Models\OrdenTrabajo::class, 'id_sucursal', 'id_sucursal');
    }

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'id_sucursal', 'id_sucursal');
    }

    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'id_sucursal', 'id_sucursal');
    }

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_sucursal', 'id_sucursal');
    }

    public function trabajosRealizados()
    {
        return $this->hasMany(\App\Models\TrabajosRealizados::class, 'id_sucursal', 'id_sucursal');
    }

    public function usuarios()
    {
        return $this->hasMany(\App\Models\Usuario::class, 'id_sucursal', 'id_sucursal');
    }
}

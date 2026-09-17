<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'estado';
    protected $primaryKey = 'id_estado';
    public $timestamps = false;
    protected $guarded = ['id_estado'];

    public function ajustes()
    {
        return $this->hasMany(\App\Models\Ajuste::class, 'id_estado', 'id_estado');
    }

    public function aperturacierrecajas()
    {
        return $this->hasMany(\App\Models\Aperturacierrecaja::class, 'id_estado', 'id_estado');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_estado', 'id_estado');
    }

    public function controlCalidades()
    {
        return $this->hasMany(\App\Models\ControlCalidad::class, 'id_estado', 'id_estado');
    }

    public function cuentasAcobrares()
    {
        return $this->hasMany(\App\Models\CuentasAcobrar::class, 'id_estado', 'id_estado');
    }

    public function diagnosticos()
    {
        return $this->hasMany(\App\Models\Diagnostico::class, 'id_estado', 'id_estado');
    }

    public function facturaCompras()
    {
        return $this->hasMany(\App\Models\FacturaCompra::class, 'id_estado', 'id_estado');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_estado', 'id_estado');
    }

    public function garantias()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'id_estado', 'id_estado');
    }

    public function gestMateriales()
    {
        return $this->hasMany(\App\Models\GestMaterial::class, 'id_estado', 'id_estado');
    }

    public function notaCreditocompes()
    {
        return $this->hasMany(\App\Models\NotaCreditocomp::class, 'id_estado', 'id_estado');
    }

    public function notaDebitocompes()
    {
        return $this->hasMany(\App\Models\NotaDebitocomp::class, 'id_estado', 'id_estado');
    }

    public function ordCompras()
    {
        return $this->hasMany(\App\Models\OrdCompra::class, 'id_estado', 'id_estado');
    }

    public function ordenTrabajos()
    {
        return $this->hasMany(\App\Models\OrdenTrabajo::class, 'id_estado', 'id_estado');
    }

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'id_estado', 'id_estado');
    }

    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'id_estado', 'id_estado');
    }

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_estado', 'id_estado');
    }

    public function remisiones()
    {
        return $this->hasMany(\App\Models\Remision::class, 'id_estado', 'id_estado');
    }

    public function trabajosRealizados()
    {
        return $this->hasMany(\App\Models\TrabajosRealizados::class, 'id_estado', 'id_estado');
    }

    public function usuarios()
    {
        return $this->hasMany(\App\Models\Usuario::class, 'id_estado', 'id_estado');
    }
}

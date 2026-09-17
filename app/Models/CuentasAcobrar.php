<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentasAcobrar extends Model
{
    protected $table = 'cuentas_acobrar';
    protected $primaryKey = 'id_ctacobrar';
    public $timestamps = false;
    protected $guarded = ['id_ctacobrar'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function factura()
    {
        return $this->belongsTo(\App\Models\Factura::class, 'id_factura', 'id_factura');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_ctacobrar', 'id_ctacobrar');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedor';
    protected $primaryKey = 'id_proveedor';
    public $timestamps = false;
    protected $guarded = ['id_proveedor'];

    public function ciudad()
    {
        return $this->belongsTo(\App\Models\Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    public function facturaCompras()
    {
        return $this->hasMany(\App\Models\FacturaCompra::class, 'id_proveedor', 'id_proveedor');
    }

    public function ordCompras()
    {
        return $this->hasMany(\App\Models\OrdCompra::class, 'id_proveedor', 'id_proveedor');
    }
}

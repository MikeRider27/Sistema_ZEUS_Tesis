<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentasApagar extends Model
{
    protected $table = 'cuentas_apagar';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function facturaCompra()
    {
        return $this->belongsTo(\App\Models\FacturaCompra::class, 'id_compra', 'id_compra');
    }
}

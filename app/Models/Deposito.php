<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deposito extends Model
{
    protected $table = 'deposito';
    protected $primaryKey = 'id_deposito';
    public $timestamps = false;
    protected $guarded = ['id_deposito'];

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function remisiones()
    {
        return $this->hasMany(\App\Models\Remision::class, 'id_depositoorigen', 'id_deposito');
    }

    public function stockes()
    {
        return $this->hasMany(\App\Models\Stock::class, 'id_deposito', 'id_deposito');
    }
}

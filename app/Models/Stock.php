<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stock';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function deposito()
    {
        return $this->belongsTo(\App\Models\Deposito::class, 'id_deposito', 'id_deposito');
    }

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class, 'id_material', 'id_material');
    }
}

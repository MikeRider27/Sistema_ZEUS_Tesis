<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'material';
    protected $primaryKey = 'id_material';
    public $timestamps = false;
    protected $guarded = ['id_material'];

    public function impuesto()
    {
        return $this->belongsTo(\App\Models\Impuesto::class, 'id_impuesto', 'id_impuesto');
    }

    public function unidadMedida()
    {
        return $this->belongsTo(\App\Models\UnidadMedida::class, 'id_unidad', 'id_unidad');
    }

    public function detalleOrdCompras()
    {
        return $this->hasMany(\App\Models\DetalleOrdCompra::class, 'id_material', 'id_material');
    }

    public function detalleCompras()
    {
        return $this->hasMany(\App\Models\DetalleCompra::class, 'id_material', 'id_material');
    }

    public function detallePedidos()
    {
        return $this->hasMany(\App\Models\DetallePedido::class, 'id_material', 'id_material');
    }

    public function detalleRemisiones()
    {
        return $this->hasMany(\App\Models\DetalleRemision::class, 'id_material', 'id_material');
    }

    public function stockes()
    {
        return $this->hasMany(\App\Models\Stock::class, 'id_material', 'id_material');
    }
}

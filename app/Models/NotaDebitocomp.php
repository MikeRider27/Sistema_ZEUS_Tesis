<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaDebitocomp extends Model
{
    protected $table = 'nota_debitocomp';
    protected $primaryKey = 'id_ndebcomp';
    public $timestamps = false;
    protected $guarded = ['id_ndebcomp'];

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function facturaCompra()
    {
        return $this->belongsTo(\App\Models\FacturaCompra::class, 'id_compra', 'id_compra');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usu', 'id_usu');
    }

    public function detalleNdebitocompes()
    {
        return $this->hasMany(\App\Models\DetalleNdebitocomp::class, 'id_ndebcomp', 'id_ndebcomp');
    }
}

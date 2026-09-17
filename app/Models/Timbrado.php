<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timbrado extends Model
{
    protected $table = 'timbrado';
    protected $primaryKey = 'id_timbrado';
    public $timestamps = false;
    protected $guarded = ['id_timbrado'];

    public function tipoDocumento()
    {
        return $this->belongsTo(\App\Models\TipoDocumento::class, 'id_tipo', 'id_tipo');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_timbrado', 'id_timbrado');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;
    protected $guarded = ['id_cliente'];

    public function barrio()
    {
        return $this->belongsTo(\App\Models\Barrio::class, 'id_barrio', 'id_barrio');
    }

    public function ciudad()
    {
        return $this->belongsTo(\App\Models\Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    public function nacionalidad()
    {
        return $this->belongsTo(\App\Models\Nacionalidad::class, 'id_nacionalidad', 'id_nacionalidad');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_cliente', 'id_cliente');
    }

    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'id_cliente', 'id_cliente');
    }

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_cliente', 'id_cliente');
    }
}

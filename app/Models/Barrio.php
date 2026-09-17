<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barrio extends Model
{
    protected $table = 'barrio';
    protected $primaryKey = 'id_barrio';
    public $timestamps = false;
    protected $guarded = ['id_barrio'];

    public function ciudad()
    {
        return $this->belongsTo(\App\Models\Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    public function clientes()
    {
        return $this->hasMany(\App\Models\Cliente::class, 'id_barrio', 'id_barrio');
    }
}

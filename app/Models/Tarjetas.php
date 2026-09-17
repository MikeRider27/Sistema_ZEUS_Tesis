<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarjetas extends Model
{
    protected $table = 'tarjetas';
    protected $primaryKey = 'id_tarjetas';
    public $timestamps = false;
    protected $guarded = ['id_tarjetas'];

    public function marcaTarjeta()
    {
        return $this->belongsTo(\App\Models\MarcaTarjeta::class, 'id_martarje', 'id_martarje');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_tarjetas', 'id_tarjetas');
    }
}

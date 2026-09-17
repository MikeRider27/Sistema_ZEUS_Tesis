<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarcaTarjeta extends Model
{
    protected $table = 'marca_tarjeta';
    protected $primaryKey = 'id_martarje';
    public $timestamps = false;
    protected $guarded = ['id_martarje'];

    public function tarjetas()
    {
        return $this->hasMany(\App\Models\Tarjetas::class, 'id_martarje', 'id_martarje');
    }
}

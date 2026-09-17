<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $table = 'color';
    protected $primaryKey = 'id_color';
    public $timestamps = false;
    protected $guarded = ['id_color'];

    public function vehiculos()
    {
        return $this->hasMany(\App\Models\Vehiculo::class, 'id_color', 'id_color');
    }
}

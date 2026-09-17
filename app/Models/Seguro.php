<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seguro extends Model
{
    protected $table = 'seguro';
    protected $primaryKey = 'id_seguro';
    public $timestamps = false;
    protected $guarded = ['id_seguro'];

    public function vehiculos()
    {
        return $this->hasMany(\App\Models\Vehiculo::class, 'id_seguro', 'id_seguro');
    }
}

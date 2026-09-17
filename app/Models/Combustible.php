<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Combustible extends Model
{
    protected $table = 'combustible';
    protected $primaryKey = 'id_combustible';
    public $timestamps = false;
    protected $guarded = ['id_combustible'];

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_combustible', 'id_combustible');
    }
}

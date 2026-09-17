<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $table = 'nivel';
    protected $primaryKey = 'id_nivel';
    public $timestamps = false;
    protected $guarded = ['id_nivel'];

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_nivel', 'id_nivel');
    }
}

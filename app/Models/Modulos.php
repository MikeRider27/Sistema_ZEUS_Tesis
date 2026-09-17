<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulos extends Model
{
    protected $table = 'modulos';
    protected $primaryKey = 'id_modulo';
    public $timestamps = false;
    protected $guarded = ['id_modulo'];

    public function paginas()
    {
        return $this->hasMany(\App\Models\Paginas::class, 'id_modulo', 'id_modulo');
    }
}

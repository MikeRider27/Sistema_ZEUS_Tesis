<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paginas extends Model
{
    protected $table = 'paginas';
    protected $primaryKey = 'id_pag';
    public $timestamps = false;
    protected $guarded = ['id_pag'];

    public function modulos()
    {
        return $this->belongsTo(\App\Models\Modulos::class, 'id_modulo', 'id_modulo');
    }

    public function permisos()
    {
        return $this->hasMany(\App\Models\Permisos::class, 'id_pag', 'id_pag');
    }
}

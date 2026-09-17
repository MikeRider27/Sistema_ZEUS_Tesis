<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupo';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;
    protected $guarded = ['id_grupo'];

    public function permisos()
    {
        return $this->hasMany(\App\Models\Permisos::class, 'id_grupo', 'id_grupo');
    }

    public function usuarios()
    {
        return $this->hasMany(\App\Models\Usuario::class, 'id_grupo', 'id_grupo');
    }
}

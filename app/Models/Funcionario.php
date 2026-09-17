<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    protected $table = 'funcionario';
    protected $primaryKey = 'id_funcionario';
    public $timestamps = false;
    protected $guarded = ['id_funcionario'];

    public function cargo()
    {
        return $this->belongsTo(\App\Models\Cargo::class, 'id_cargo', 'id_cargo');
    }

    public function ciudad()
    {
        return $this->belongsTo(\App\Models\Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    public function detalleTrabReales()
    {
        return $this->hasMany(\App\Models\DetalleTrabReal::class, 'id_funcionario', 'id_funcionario');
    }

    public function gestMateriales()
    {
        return $this->hasMany(\App\Models\GestMaterial::class, 'id_funcionario', 'id_funcionario');
    }

    public function usuarios()
    {
        return $this->hasMany(\App\Models\Usuario::class, 'id_funcionario', 'id_funcionario');
    }
}

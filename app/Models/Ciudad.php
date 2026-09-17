<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'ciudad';
    protected $primaryKey = 'id_ciudad';
    public $timestamps = false;
    protected $guarded = ['id_ciudad'];

    public function barrios()
    {
        return $this->hasMany(\App\Models\Barrio::class, 'id_ciudad', 'id_ciudad');
    }

    public function clientes()
    {
        return $this->hasMany(\App\Models\Cliente::class, 'id_ciudad', 'id_ciudad');
    }

    public function funcionarios()
    {
        return $this->hasMany(\App\Models\Funcionario::class, 'id_ciudad', 'id_ciudad');
    }

    public function proveedores()
    {
        return $this->hasMany(\App\Models\Proveedor::class, 'id_ciudad', 'id_ciudad');
    }
}

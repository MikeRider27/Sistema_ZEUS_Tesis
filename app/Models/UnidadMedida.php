<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnidadMedida extends Model
{
    protected $table = 'unidad_medida';
    protected $primaryKey = 'id_unidad';
    public $timestamps = false;
    protected $guarded = ['id_unidad'];

    public function materiales()
    {
        return $this->hasMany(\App\Models\Material::class, 'id_unidad', 'id_unidad');
    }
}

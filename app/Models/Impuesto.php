<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impuesto extends Model
{
    protected $table = 'impuesto';
    protected $primaryKey = 'id_impuesto';
    public $timestamps = false;
    protected $guarded = ['id_impuesto'];

    public function materiales()
    {
        return $this->hasMany(\App\Models\Material::class, 'id_impuesto', 'id_impuesto');
    }

    public function piezas()
    {
        return $this->hasMany(\App\Models\Piezas::class, 'id_impuesto', 'id_impuesto');
    }
}

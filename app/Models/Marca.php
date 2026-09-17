<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $table = 'marca';
    protected $primaryKey = 'id_marca';
    public $timestamps = false;
    protected $guarded = ['id_marca'];

    public function modelos()
    {
        return $this->hasMany(\App\Models\Modelo::class, 'id_marca', 'id_marca');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{
    protected $table = 'modelo';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function marca()
    {
        return $this->belongsTo(\App\Models\Marca::class, 'id_marca', 'id_marca');
    }
}

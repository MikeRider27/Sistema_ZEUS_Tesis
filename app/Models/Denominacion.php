<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denominacion extends Model
{
    protected $table = 'denominacion';
    protected $primaryKey = 'id_deno';
    public $timestamps = false;
    protected $guarded = ['id_deno'];

    public function arqueos()
    {
        return $this->hasMany(\App\Models\Arqueo::class, 'id_deno', 'id_deno');
    }
}

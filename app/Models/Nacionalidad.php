<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nacionalidad extends Model
{
    protected $table = 'nacionalidad';
    protected $primaryKey = 'id_nacionalidad';
    public $timestamps = false;
    protected $guarded = ['id_nacionalidad'];

    public function clientes()
    {
        return $this->hasMany(\App\Models\Cliente::class, 'id_nacionalidad', 'id_nacionalidad');
    }
}

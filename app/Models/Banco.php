<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banco extends Model
{
    protected $table = 'banco';
    protected $primaryKey = 'id_banco';
    public $timestamps = false;
    protected $guarded = ['id_banco'];

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_banco', 'id_banco');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $table = 'cargo';
    protected $primaryKey = 'id_cargo';
    public $timestamps = false;
    protected $guarded = ['id_cargo'];

    public function funcionarios()
    {
        return $this->hasMany(\App\Models\Funcionario::class, 'id_cargo', 'id_cargo');
    }
}

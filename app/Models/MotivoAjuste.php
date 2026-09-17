<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivoAjuste extends Model
{
    protected $table = 'motivo_ajuste';
    protected $primaryKey = 'id_motivoajuste';
    public $timestamps = false;
    protected $guarded = ['id_motivoajuste'];

    public function detalleAjustes()
    {
        return $this->hasMany(\App\Models\DetalleAjuste::class, 'id_motivoajuste', 'id_motivoajuste');
    }
}

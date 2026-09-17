<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etapas extends Model
{
    protected $table = 'etapas';
    protected $primaryKey = 'id_etapa';
    public $timestamps = false;
    protected $guarded = ['id_etapa'];

    public function detalleCcalidades()
    {
        return $this->hasMany(\App\Models\DetalleCcalidad::class, 'id_etapa', 'id_etapa');
    }
}

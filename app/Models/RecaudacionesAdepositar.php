<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecaudacionesAdepositar extends Model
{
    protected $table = 'recaudaciones_adepositar';
    protected $primaryKey = 'id_recaudaciones';
    public $timestamps = false;
    protected $guarded = ['id_recaudaciones'];

    public function arqueo()
    {
        return $this->belongsTo(\App\Models\Arqueo::class, 'id_arqueo', 'id_arqueo');
    }

    public function formapago()
    {
        return $this->belongsTo(\App\Models\Formapago::class, 'id_forma', 'id_forma');
    }
}

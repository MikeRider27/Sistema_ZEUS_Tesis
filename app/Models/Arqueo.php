<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model
{
    protected $table = 'arqueo';
    protected $primaryKey = 'id_arqueo';
    public $timestamps = false;
    protected $guarded = ['id_arqueo'];

    public function aperturacierrecaja()
    {
        return $this->belongsTo(\App\Models\Aperturacierrecaja::class, 'id_apcica', 'id_apcica');
    }

    public function denominacion()
    {
        return $this->belongsTo(\App\Models\Denominacion::class, 'id_deno', 'id_deno');
    }

    public function formapago()
    {
        return $this->belongsTo(\App\Models\Formapago::class, 'id_forma', 'id_forma');
    }

    public function recaudacionesAdepositares()
    {
        return $this->hasMany(\App\Models\RecaudacionesAdepositar::class, 'id_arqueo', 'id_arqueo');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formapago extends Model
{
    protected $table = 'formapago';
    protected $primaryKey = 'id_forma';
    public $timestamps = false;
    protected $guarded = ['id_forma'];

    public function arqueos()
    {
        return $this->hasMany(\App\Models\Arqueo::class, 'id_forma', 'id_forma');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_forma', 'id_forma');
    }

    public function recaudacionesAdepositares()
    {
        return $this->hasMany(\App\Models\RecaudacionesAdepositar::class, 'id_forma', 'id_forma');
    }
}

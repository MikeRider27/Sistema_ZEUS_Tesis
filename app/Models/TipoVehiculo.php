<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoVehiculo extends Model
{
    protected $table = 'tipo_vehiculo';
    protected $primaryKey = 'id_tipvehiculo';
    public $timestamps = false;
    protected $guarded = ['id_tipvehiculo'];

    public function detModelos()
    {
        return $this->hasMany(\App\Models\DetModelo::class, 'id_tipvehiculo', 'id_tipvehiculo');
    }

    public function piezas()
    {
        return $this->hasMany(\App\Models\Piezas::class, 'id_tipvehiculo', 'id_tipvehiculo');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetModelo extends Model
{
    protected $table = 'det_modelo';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function tipoVehiculo()
    {
        return $this->belongsTo(\App\Models\TipoVehiculo::class, 'id_tipvehiculo', 'id_tipvehiculo');
    }
}

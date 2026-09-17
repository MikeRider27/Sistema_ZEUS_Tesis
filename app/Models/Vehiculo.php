<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $table = 'vehiculo';
    protected $primaryKey = 'id_vehiculo';
    public $timestamps = false;
    protected $guarded = ['id_vehiculo'];

    public function color()
    {
        return $this->belongsTo(\App\Models\Color::class, 'id_color', 'id_color');
    }

    public function seguro()
    {
        return $this->belongsTo(\App\Models\Seguro::class, 'id_seguro', 'id_seguro');
    }

    public function ordenTrabajos()
    {
        return $this->hasMany(\App\Models\OrdenTrabajo::class, 'id_vehiculo', 'id_vehiculo');
    }

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_vehiculo', 'id_vehiculo');
    }
}

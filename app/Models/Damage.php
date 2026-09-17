<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Damage extends Model
{
    protected $table = 'damage';
    protected $primaryKey = 'id_damage';
    public $timestamps = false;
    protected $guarded = ['id_damage'];

    public function detPrepPzas()
    {
        return $this->hasMany(\App\Models\DetPrepPza::class, 'id_damage', 'id_damage');
    }

    public function detalleDiagnosticos()
    {
        return $this->hasMany(\App\Models\DetalleDiagnostico::class, 'id_damage', 'id_damage');
    }

    public function detalleOrdPiezas()
    {
        return $this->hasMany(\App\Models\DetalleOrdPiezas::class, 'id_damage', 'id_damage');
    }
}

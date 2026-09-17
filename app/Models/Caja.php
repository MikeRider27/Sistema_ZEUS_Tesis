<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'caja';
    protected $primaryKey = 'id_caja';
    public $timestamps = false;
    protected $guarded = ['id_caja'];

    public function aperturacierrecajas()
    {
        return $this->hasMany(\App\Models\Aperturacierrecaja::class, 'id_caja', 'id_caja');
    }
}

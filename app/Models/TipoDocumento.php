<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipo_documento';
    protected $primaryKey = 'id_tipo';
    public $timestamps = false;
    protected $guarded = ['id_tipo'];

    public function timbrados()
    {
        return $this->hasMany(\App\Models\Timbrado::class, 'id_tipo', 'id_tipo');
    }
}

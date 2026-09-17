<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivoGarantia extends Model
{
    protected $table = 'motivo_garantia';
    protected $primaryKey = 'id_motgar';
    public $timestamps = false;
    protected $guarded = ['id_motgar'];

    public function garantias()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'id_motgar', 'id_motgar');
    }
}

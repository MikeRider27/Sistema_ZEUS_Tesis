<?php

namespace App\Models;

use App\Services\Sifen\EstadoSifen;
use Illuminate\Database\Eloquent\Model;

/**
 * SIFEN state of one invoice (see App\Services\Sifen).
 */
class FacturaElectronica extends Model
{
    protected $table = 'factura_electronica';

    protected $guarded = ['id'];

    protected $casts = [
        'estado' => EstadoSifen::class,
        'respuesta' => 'array',
        'enviado_at' => 'datetime',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'id_factura', 'id_factura');
    }
}

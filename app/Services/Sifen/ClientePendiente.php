<?php

namespace App\Services\Sifen;

use App\Services\Sifen\Contracts\ClienteSifen;

/**
 * Placeholder used until a real SIFEN integration exists: nothing leaves
 * the system and every invoice stays "Pendiente de integración con la
 * SIFEN", ready to be sent later with `php artisan sifen:enviar-pendientes`.
 */
class ClientePendiente implements ClienteSifen
{
    public const MENSAJE = 'Pendiente de integración con la SIFEN.';

    public function enviar(array $documento): ResultadoSifen
    {
        return new ResultadoSifen(EstadoSifen::PendienteIntegracion, self::MENSAJE);
    }

    public function consultar(string $cdc): ResultadoSifen
    {
        return new ResultadoSifen(EstadoSifen::PendienteIntegracion, self::MENSAJE, $cdc);
    }

    public function cancelar(string $cdc, string $motivo): ResultadoSifen
    {
        return new ResultadoSifen(EstadoSifen::PendienteIntegracion, self::MENSAJE, $cdc);
    }

    public function integrado(): bool
    {
        return false;
    }
}

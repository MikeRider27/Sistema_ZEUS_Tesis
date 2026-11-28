<?php

namespace App\Services\Sifen\Contracts;

use App\Services\Sifen\ResultadoSifen;

/**
 * A connection to SIFEN. The rest of the system only talks to this
 * interface, so the real integration (direct SET web services, or a
 * third-party API) can be plugged in via config/sifen.php without touching
 * controllers, views or the queue job.
 */
interface ClienteSifen
{
    /**
     * Send one electronic invoice.
     *
     * @param  array  $documento  Data built by ConstructorDocumento::desdeFactura()
     */
    public function enviar(array $documento): ResultadoSifen;

    /** Ask SIFEN for the current state of a document by its CDC. */
    public function consultar(string $cdc): ResultadoSifen;

    /** Send the cancellation event for an approved document. */
    public function cancelar(string $cdc, string $motivo): ResultadoSifen;

    /** True when this client really talks to SIFEN. */
    public function integrado(): bool;
}

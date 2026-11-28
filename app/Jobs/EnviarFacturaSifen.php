<?php

namespace App\Jobs;

use App\Models\FacturaElectronica;
use App\Services\Sifen\EstadoSifen;
use App\Services\Sifen\FacturacionElectronica;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Sends one invoice to SIFEN in the background (zeus_queue container).
 * Technical errors are retried with growing back-off.
 */
class EnviarFacturaSifen implements ShouldQueue
{
    use Queueable;

    public int $tries;

    public function __construct(public int $idRegistro)
    {
        $this->tries = (int) config('sifen.reintentos', 5);
    }

    /** Seconds between retries: 1 min, 5 min, 15 min, 1 h. */
    public function backoff(): array
    {
        return [60, 300, 900, 3600];
    }

    public function handle(FacturacionElectronica $servicio): void
    {
        $registro = FacturaElectronica::find($this->idRegistro);

        if (! $registro) {
            return;
        }

        $registro = $servicio->enviar($registro);

        // Let the queue retry network/certificate failures.
        if ($registro->estado === EstadoSifen::Error && $this->attempts() < $this->tries) {
            $this->release($this->backoff()[min($this->attempts() - 1, 3)]);
        }
    }
}

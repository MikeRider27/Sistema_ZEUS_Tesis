<?php

namespace App\Console\Commands;

use App\Jobs\EnviarFacturaSifen;
use App\Models\FacturaElectronica;
use App\Services\Sifen\Contracts\ClienteSifen;
use App\Services\Sifen\EstadoSifen;
use App\Services\Sifen\FacturacionElectronica;
use Illuminate\Console\Command;

/**
 * Sends the backlog to SIFEN: invoices created while there was no
 * integration, or whose previous send failed.
 */
class SifenEnviarPendientes extends Command
{
    protected $signature = 'sifen:enviar-pendientes
        {--sync : Send now instead of queueing}
        {--limite=500 : Maximum number of invoices to process}';

    protected $description = 'Envía a la SIFEN las facturas pendientes de integración, pendientes de envío o con error';

    public function handle(ClienteSifen $cliente, FacturacionElectronica $servicio): int
    {
        if (! $cliente->integrado()) {
            $this->warn('No hay integración con la SIFEN configurada (SIFEN_DRIVER='.config('sifen.driver').'). Nada que enviar.');

            return self::SUCCESS;
        }

        $pendientes = FacturaElectronica::whereIn('estado', [
            EstadoSifen::PendienteIntegracion->value,
            EstadoSifen::PendienteEnvio->value,
            EstadoSifen::Error->value,
        ])->orderBy('id')->limit((int) $this->option('limite'))->get();

        if ($pendientes->isEmpty()) {
            $this->info('No hay facturas pendientes.');

            return self::SUCCESS;
        }

        foreach ($pendientes as $registro) {
            if ($this->option('sync')) {
                $registro = $servicio->enviar($registro);
                $this->line("Factura {$registro->id_factura}: {$registro->estado->etiqueta()}");
            } else {
                $registro->update(['estado' => EstadoSifen::PendienteEnvio, 'mensaje' => 'En cola para enviarse a la SIFEN.']);
                EnviarFacturaSifen::dispatch($registro->id)->onQueue(config('sifen.cola'));
            }
        }

        $this->info($pendientes->count().' factura(s) '.($this->option('sync') ? 'procesadas.' : 'encoladas.'));

        return self::SUCCESS;
    }
}

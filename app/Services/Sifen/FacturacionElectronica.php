<?php

namespace App\Services\Sifen;

use App\Jobs\EnviarFacturaSifen;
use App\Models\Factura;
use App\Models\FacturaElectronica;
use App\Services\Sifen\Contracts\ClienteSifen;
use Throwable;

/**
 * Entry point used by the rest of the system. The invoice is always saved
 * first; this only tracks and sends its electronic version, so a SIFEN
 * outage (or the lack of an integration) never blocks a sale.
 */
class FacturacionElectronica
{
    public function __construct(
        private ClienteSifen $cliente,
        private ConstructorDocumento $constructor,
    ) {}

    /** A new or edited invoice: (re)queue it for SIFEN. */
    public function registrar(Factura $factura): FacturaElectronica
    {
        $registro = FacturaElectronica::firstOrNew(['id_factura' => $factura->id_factura]);

        // Once SIFEN accepted it, changes require events, not a resend.
        if ($registro->exists && $registro->estado?->aceptadoPorSifen()) {
            return $registro;
        }

        $registro->fill([
            'estado' => $this->cliente->integrado() ? EstadoSifen::PendienteEnvio : EstadoSifen::PendienteIntegracion,
            'mensaje' => $this->cliente->integrado() ? 'En cola para enviarse a la SIFEN.' : ClientePendiente::MENSAJE,
        ])->save();

        if ($this->cliente->integrado()) {
            EnviarFacturaSifen::dispatch($registro->id)
                ->onQueue(config('sifen.cola'))
                ->afterCommit();
        }

        return $registro;
    }

    /** Called by the queue job (and by sifen:enviar-pendientes --sync). */
    public function enviar(FacturaElectronica $registro): FacturaElectronica
    {
        if (! $registro->estado->debeEnviarse()) {
            return $registro;
        }

        try {
            $documento = $this->constructor->desdeFactura($registro->factura);
            $resultado = $this->cliente->enviar($documento);
        } catch (Throwable $e) {
            $resultado = new ResultadoSifen(EstadoSifen::Error, 'No se pudo enviar a la SIFEN: '.$e->getMessage());
        }

        $registro->fill([
            'estado' => $resultado->estado,
            'mensaje' => $resultado->mensaje,
            'cdc' => $resultado->cdc ?? $registro->cdc,
            'respuesta' => $resultado->respuesta ?: $registro->respuesta,
            'intentos' => $registro->intentos + ($this->cliente->integrado() ? 1 : 0),
            'enviado_at' => $this->cliente->integrado() ? now() : $registro->enviado_at,
        ])->save();

        return $registro;
    }

    /** The invoice was voided in ZEUS. */
    public function anular(Factura $factura, string $motivo = 'Factura anulada'): void
    {
        $registro = FacturaElectronica::firstOrNew(['id_factura' => $factura->id_factura]);

        if ($registro->exists && $registro->estado?->aceptadoPorSifen() && $registro->cdc) {
            // Approved documents are cancelled through a SIFEN event.
            $resultado = $this->cliente->cancelar($registro->cdc, $motivo);
            $registro->fill([
                'estado' => $resultado->estado === EstadoSifen::Cancelado ? EstadoSifen::Cancelado : $registro->estado,
                'mensaje' => $resultado->estado === EstadoSifen::Cancelado
                    ? 'Cancelada en la SIFEN.'
                    : 'Anulada en ZEUS; falta el evento de cancelación en la SIFEN. '.$resultado->mensaje,
                'respuesta' => $resultado->respuesta ?: $registro->respuesta,
            ])->save();

            return;
        }

        $registro->fill([
            'estado' => EstadoSifen::Cancelado,
            'mensaje' => 'Factura anulada antes de enviarse a la SIFEN.',
        ])->save();
    }
}

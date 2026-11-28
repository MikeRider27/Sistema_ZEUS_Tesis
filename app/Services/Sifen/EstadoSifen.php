<?php

namespace App\Services\Sifen;

/**
 * Lifecycle of an invoice's electronic document in SIFEN.
 */
enum EstadoSifen: string
{
    /** No SIFEN integration configured yet (SIFEN_DRIVER=pendiente). */
    case PendienteIntegracion = 'pendiente_integracion';

    /** Queued, waiting to be sent. */
    case PendienteEnvio = 'pendiente_envio';

    /** Sent in an async batch, waiting for SIFEN's answer. */
    case EnProceso = 'en_proceso';

    case Aprobado = 'aprobado';
    case AprobadoConObservacion = 'aprobado_observacion';
    case Rechazado = 'rechazado';

    /** Invoice voided: never sent, or a cancellation event was accepted. */
    case Cancelado = 'cancelado';

    /** Technical failure (network, certificate...); will be retried. */
    case Error = 'error';

    public function etiqueta(): string
    {
        return match ($this) {
            self::PendienteIntegracion => 'Pendiente de integración con la SIFEN',
            self::PendienteEnvio => 'Pendiente de envío',
            self::EnProceso => 'En proceso en la SIFEN',
            self::Aprobado => 'Aprobada por la SIFEN',
            self::AprobadoConObservacion => 'Aprobada con observaciones',
            self::Rechazado => 'Rechazada por la SIFEN',
            self::Cancelado => 'Cancelada',
            self::Error => 'Error de envío',
        };
    }

    /** Bootstrap label class (restyled as a pill by the theme). */
    public function clase(): string
    {
        return match ($this) {
            self::Aprobado => 'label-success',
            self::AprobadoConObservacion, self::PendienteIntegracion, self::PendienteEnvio, self::EnProceso => 'label-warning',
            self::Rechazado, self::Error => 'label-danger',
            self::Cancelado => 'label-default',
        };
    }

    /** States that still have to be (re)sent once an integration exists. */
    public function debeEnviarse(): bool
    {
        return in_array($this, [self::PendienteIntegracion, self::PendienteEnvio, self::Error], true);
    }

    /** SIFEN accepted the document: it can only change through a cancellation event. */
    public function aceptadoPorSifen(): bool
    {
        return in_array($this, [self::Aprobado, self::AprobadoConObservacion], true);
    }
}

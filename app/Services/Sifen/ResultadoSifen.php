<?php

namespace App\Services\Sifen;

/**
 * What a SIFEN client returns after sending or querying a document.
 */
final readonly class ResultadoSifen
{
    public function __construct(
        public EstadoSifen $estado,
        public string $mensaje,
        public ?string $cdc = null,
        /** Raw response (codes, protocol number...) kept for auditing. */
        public array $respuesta = [],
    ) {}
}

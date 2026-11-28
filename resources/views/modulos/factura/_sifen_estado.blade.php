{{-- SIFEN state badge for an invoice. Expects $factura (with facturaElectronica loaded). --}}
@php
    $fe = $factura->facturaElectronica;
    $estadoSifen = $fe?->estado ?? \App\Services\Sifen\EstadoSifen::PendienteIntegracion;
@endphp
<span class="label {{ $estadoSifen->clase() }}" title="{{ $fe?->mensaje ?? $estadoSifen->etiqueta() }}">{{ $estadoSifen->etiqueta() }}</span>

@extends('layouts.app')

@section('title', 'Arqueo Nº '.$arqueo->id_arqueo)

@php
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
    $inicial = (int) ($arqueo->aperturacierrecaja->monto_inicio ?? 0);
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-calculator"></i>
        <h3 class="box-title">Arqueo del {{ \Illuminate\Support\Carbon::parse($arqueo->fecha)->format('d/m/Y') }}</h3>
        <a href="{{ route('arqueo.index') }}" class="btn btn-default pull-right">Volver</a>
    </div>
    <div class="box-body">
        <dl class="dl-horizontal">
            <dt>Apertura</dt><dd>Nº {{ $arqueo->id_apcica }}</dd>
            <dt>Caja</dt><dd>{{ $arqueo->aperturacierrecaja->caja->caj_des ?? '' }}</dd>
            <dt>Forma de pago</dt><dd>{{ $arqueo->formapago->for_nombre ?? '' }}</dd>
        </dl>
    </div>
</div>

<div class="box box-info">
    <div class="box-header"><i class="fa fa-money"></i><h3 class="box-title">Recuento</h3></div>
    <div class="box-body no-padding">
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Denominación</th>
                        <th class="text-right">Valor</th>
                        <th class="text-right">Cantidad</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lineas as $linea)
                    <tr>
                        <td data-title="Denominación">{{ $linea['nombre'] }}</td>
                        <td data-title="Valor" class="text-right">{{ $gs($linea['valor']) }}</td>
                        <td data-title="Cantidad" class="text-right">{{ $linea['cantidad'] }}</td>
                        <td data-title="Subtotal" class="text-right">{{ $gs($linea['monto']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-right">TOTAL CONTADO</th><th class="text-right">{{ $gs($total) }}</th></tr>
                    <tr><th colspan="3" class="text-right">Monto inicial de la apertura</th><th class="text-right">{{ $gs($inicial) }}</th></tr>
                    <tr><th colspan="3" class="text-right">Diferencia</th><th class="text-right">{{ $gs($total - $inicial) }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Factura Nº '.$factura->nro_factura)

@php
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
    $iva = $factura->ivaVentas->first();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-file-text-o"></i>
        <h3 class="box-title">Factura Nº {{ $factura->nro_factura }}</h3>
        <a href="{{ route('factura.index') }}" class="btn btn-default pull-right">Volver</a>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="dl-horizontal">
                    <dt>Cliente</dt><dd>{{ trim(($factura->cliente->cli_nombre ?? '').' '.($factura->cliente->cli_apellido ?? '')) }}</dd>
                    <dt>Fecha</dt><dd>{{ $factura->fecha }}</dd>
                    <dt>Timbrado</dt><dd>{{ $factura->timbrado->tim_numero ?? '' }}</dd>
                    <dt>Presupuesto</dt><dd>Nº {{ $factura->id_presupuesto }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="dl-horizontal">
                    <dt>Condición</dt><dd>{{ $factura->tipo }} ({{ $factura->cantcuota }} cuota(s) c/{{ $factura->intervalo }} día(s))</dd>
                    <dt>Sucursal</dt><dd>{{ $factura->sucursal->suc_des ?? '' }}</dd>
                    <dt>Funcionario</dt><dd>{{ $factura->usuario->usu_nick ?? '' }}</dd>
                    <dt>Estado</dt><dd>{{ $factura->estado->est_des ?? '' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<div class="box box-info">
    <div class="box-header"><i class="fa fa-list"></i><h3 class="box-title">Detalle</h3></div>
    <div class="box-body no-padding">
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Pieza</th>
                        <th>Impuesto</th>
                        <th class="text-right">Precio</th>
                        <th class="text-right">Cantidad</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detalles as $detalle)
                    <tr>
                        <td data-title="Pieza">{{ $detalle->piezas->pie_descripcion ?? '' }}</td>
                        <td data-title="Impuesto">{{ $detalle->piezas->impuesto->imp_des ?? '' }}</td>
                        <td data-title="Precio" class="text-right">{{ $gs($detalle->piezas->pie_precio ?? 0) }}</td>
                        <td data-title="Cantidad" class="text-right">{{ $detalle->cantidad }}</td>
                        <td data-title="Subtotal" class="text-right">{{ $gs(($detalle->piezas->pie_precio ?? 0) * $detalle->cantidad) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-right">Exentas</th><th class="text-right">{{ $gs($iva->imp_siniva ?? 0) }}</th></tr>
                    <tr><th colspan="4" class="text-right">IVA 5%</th><th class="text-right">{{ $gs($iva->iva5 ?? 0) }}</th></tr>
                    <tr><th colspan="4" class="text-right">IVA 10%</th><th class="text-right">{{ $gs($iva->iva10 ?? 0) }}</th></tr>
                    <tr><th colspan="4" class="text-right">Total IVA</th><th class="text-right">{{ $gs($iva->imp_iva ?? 0) }}</th></tr>
                    <tr><th colspan="4" class="text-right">TOTAL</th><th class="text-right">{{ $gs($factura->monto) }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="box box-warning">
    <div class="box-header"><i class="fa fa-credit-card"></i><h3 class="box-title">Cuentas a cobrar</h3></div>
    <div class="box-body no-padding">
        @if ($factura->cuentasAcobrares->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr><th>Cuota</th><th>Vencimiento</th><th class="text-right">Monto</th><th class="text-right">Saldo</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @foreach ($factura->cuentasAcobrares as $i => $cuenta)
                    <tr>
                        <td data-title="Cuota">{{ $i + 1 }}</td>
                        <td data-title="Vencimiento">{{ $cuenta->vencimiento }}</td>
                        <td data-title="Monto" class="text-right">{{ $gs($cuenta->monto) }}</td>
                        <td data-title="Saldo" class="text-right">{{ $gs($cuenta->saldo) }}</td>
                        <td data-title="Estado">{{ $cuenta->estado->est_des ?? '' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">Sin cuotas registradas.</div>
        @endif
    </div>
</div>
@endsection

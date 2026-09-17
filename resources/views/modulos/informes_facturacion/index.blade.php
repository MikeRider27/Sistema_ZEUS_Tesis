@extends('layouts.app')

@section('title', 'Informes de Facturación')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Informes de Facturación</h3>
    </div>
    <div class="box-body">
        <form method="GET" class="form-inline" style="margin-bottom: 15px;">
            <div class="form-group">
                <label for="desde">Desde</label>
                <input type="date" id="desde" name="desde" class="form-control" value="{{ $desde }}">
            </div>
            <div class="form-group" style="margin-left: 10px;">
                <label for="hasta">Hasta</label>
                <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $hasta }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin-left: 10px;">
                <span class="fa fa-search"></span> Filtrar
            </button>
            <a href="{{ route('informes_facturacion.index') }}" class="btn btn-default">Limpiar</a>
        </form>

        <div class="row">
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="ion ion-cash"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total facturado (período)</span>
                        <span class="info-box-number">Gs. {{ number_format($totalGeneral, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="ion ion-clipboard"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Facturas emitidas</span>
                        <span class="info-box-number">{{ $cantFacturasGeneral }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="ion ion-alert-circled"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Saldo pendiente de cobro</span>
                        <span class="info-box-number">Gs. {{ number_format($totalSaldoPendiente, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <h4>Total facturado por cliente</h4>
        @if ($porCliente->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th class="text-right">Facturas</th>
                        <th class="text-right">Total (Gs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($porCliente as $fila)
                    <tr>
                        <td data-title="ID">{{ $fila->id_cliente }}</td>
                        <td data-title="Cliente">{{ $fila->cliente_nombre }}</td>
                        <td data-title="Facturas" class="text-right">{{ $fila->cant_facturas }}</td>
                        <td data-title="Total" class="text-right">{{ number_format($fila->total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total general</th>
                        <th class="text-right">{{ $cantFacturasGeneral }}</th>
                        <th class="text-right">{{ number_format($totalGeneral, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="alert alert-info flat">
            <span class="glyphicon glyphicon-info-sign"></span> No hay facturas registradas en el período seleccionado.
        </div>
        @endif

        <h4>Cuentas por cobrar con saldo pendiente</h4>
        <p class="text-muted">No depende del filtro de fechas: muestra todas las cuentas con saldo mayor a cero, ordenadas por vencimiento.</p>
        @if ($pendientes->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Cliente</th>
                        <th class="text-right">Monto</th>
                        <th class="text-right">Saldo</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendientes as $fila)
                    <tr>
                        <td data-title="Factura">{{ $fila->nro_factura }}</td>
                        <td data-title="Cliente">{{ $fila->cliente_nombre }}</td>
                        <td data-title="Monto" class="text-right">{{ number_format($fila->monto, 0, ',', '.') }}</td>
                        <td data-title="Saldo" class="text-right">{{ number_format($fila->saldo, 0, ',', '.') }}</td>
                        <td data-title="Vencimiento">{{ \Illuminate\Support\Carbon::parse($fila->vencimiento)->format('d/m/Y') }}</td>
                        <td data-title="Estado">{{ $fila->est_des }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info flat">
            <span class="glyphicon glyphicon-info-sign"></span> No hay cuentas por cobrar con saldo pendiente.
        </div>
        @endif
    </div>
</div>
@endsection

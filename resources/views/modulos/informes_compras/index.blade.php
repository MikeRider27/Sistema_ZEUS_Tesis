@extends('layouts.app')

@section('title', 'Informes de Compras')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Informes de Compras</h3>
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
            <a href="{{ route('informes_compras.index') }}" class="btn btn-default">Limpiar</a>
        </form>

        <div class="row">
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="ion ion-bag"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total comprado (período)</span>
                        <span class="info-box-number">Gs. {{ number_format($totalGeneral, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="ion ion-clipboard"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Órdenes de compra</span>
                        <span class="info-box-number">{{ $cantOrdenesGeneral }}</span>
                    </div>
                </div>
            </div>
        </div>

        <h4>Total comprado por proveedor</h4>
        <p class="text-muted">Calculado a partir del detalle de cada orden de compra (cantidad &times; precio del material).</p>
        @if ($porProveedor->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Proveedor</th>
                        <th class="text-right">Órdenes</th>
                        <th class="text-right">Total (Gs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($porProveedor as $fila)
                    <tr>
                        <td data-title="ID">{{ $fila->id_proveedor }}</td>
                        <td data-title="Proveedor">{{ $fila->prov_razon_social }}</td>
                        <td data-title="Órdenes" class="text-right">{{ $fila->cant_ordenes }}</td>
                        <td data-title="Total" class="text-right">{{ number_format($fila->total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total general</th>
                        <th class="text-right">{{ $cantOrdenesGeneral }}</th>
                        <th class="text-right">{{ number_format($totalGeneral, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="alert alert-info flat">
            <span class="glyphicon glyphicon-info-sign"></span> No hay compras registradas en el período seleccionado.
        </div>
        @endif

        <h4>Órdenes de compra por estado</h4>
        @if ($porEstado->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th class="text-right">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($porEstado as $fila)
                    <tr>
                        <td data-title="Estado">{{ $fila->est_des }}</td>
                        <td data-title="Cantidad" class="text-right">{{ $fila->cantidad }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info flat">
            <span class="glyphicon glyphicon-info-sign"></span> No hay datos para el período seleccionado.
        </div>
        @endif
    </div>
</div>
@endsection

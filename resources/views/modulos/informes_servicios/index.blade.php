@extends('layouts.app')

@section('title', 'Informes de Servicios')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Informes de Servicios</h3>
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
            <a href="{{ route('informes_servicios.index') }}" class="btn btn-default">Limpiar</a>
        </form>

        <div class="row">
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="ion ion-wrench"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Órdenes de trabajo (período)</span>
                        <span class="info-box-number">{{ $totalOrdenes }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="ion ion-clipboard"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Diagnósticos (período)</span>
                        <span class="info-box-number">{{ $totalDiagnosticos }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h4>Órdenes de trabajo por estado</h4>
                @if ($ordenesPorEstado->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th class="text-right">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordenesPorEstado as $fila)
                            <tr>
                                <td data-title="Estado">{{ $fila->est_des }}</td>
                                <td data-title="Cantidad" class="text-right">{{ $fila->cantidad }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th class="text-right">{{ $totalOrdenes }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div class="alert alert-info flat">
                    <span class="glyphicon glyphicon-info-sign"></span> No hay órdenes de trabajo en el período seleccionado.
                </div>
                @endif
            </div>

            <div class="col-md-6">
                <h4>Diagnósticos por estado</h4>
                @if ($diagnosticosPorEstado->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th class="text-right">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($diagnosticosPorEstado as $fila)
                            <tr>
                                <td data-title="Estado">{{ $fila->est_des }}</td>
                                <td data-title="Cantidad" class="text-right">{{ $fila->cantidad }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th class="text-right">{{ $totalDiagnosticos }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div class="alert alert-info flat">
                    <span class="glyphicon glyphicon-info-sign"></span> No hay diagnósticos en el período seleccionado.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

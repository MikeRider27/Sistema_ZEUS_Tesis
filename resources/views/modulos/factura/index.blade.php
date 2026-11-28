@extends('layouts.app')

@section('title', 'Factura')

@php
    $puede = auth()->user();
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-file-text-o"></i>
        <h3 class="box-title">Facturas de venta</h3>
        @if ($puede->puedeAcceder('factura', 'insertar'))
            <a href="{{ route('factura.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nueva factura
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nº, tipo o fecha...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($facturas->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nº Factura</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th class="text-right">Monto</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th>SIFEN</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facturas as $factura)
                    <tr>
                        <td data-title="ID">{{ $factura->id_factura }}</td>
                        <td data-title="Nº Factura">{{ $factura->nro_factura }}</td>
                        <td data-title="Fecha">{{ $factura->fecha }}</td>
                        <td data-title="Cliente">{{ trim(($factura->cliente->cli_nombre ?? '').' '.($factura->cliente->cli_apellido ?? '')) }}</td>
                        <td data-title="Tipo">{{ $factura->tipo }}</td>
                        <td data-title="Monto" class="text-right">{{ $gs($factura->monto) }}</td>
                        <td data-title="Sucursal">{{ $factura->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label label-{{ (int) $factura->id_estado === 0 ? 'danger' : 'success' }}">{{ $factura->estado->est_des ?? '' }}</span>
                        </td>
                        <td data-title="SIFEN">@include('modulos.factura._sifen_estado')</td>
                        <td data-title="Acciones" class="text-right">
                            <a href="{{ route('factura.show', $factura) }}" class="btn btn-xs btn-default" title="Detalles"><i class="fa fa-list"></i></a>
                            @if ((int) $factura->id_estado !== 0 && $puede->puedeAcceder('factura', 'editar'))
                                <a href="{{ route('factura.edit', $factura) }}" class="btn btn-xs btn-primary" title="Editar"><span class="glyphicon glyphicon-pencil"></span></a>
                            @endif
                            @if ((int) $factura->id_estado !== 0 && $puede->puedeAcceder('factura', 'borrar'))
                                <form action="{{ route('factura.destroy', $factura) }}" method="POST" style="display:inline" data-confirm="¿Anular la factura Nº {{ $factura->nro_factura }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" title="Anular"><i class="fa fa-close"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin:15px;">{{ $facturas->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado facturas...
        </div>
        @endif
    </div>
</div>
@endsection

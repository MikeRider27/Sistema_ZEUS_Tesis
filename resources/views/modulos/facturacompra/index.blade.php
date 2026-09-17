@extends('layouts.app')

@section('title', 'Factura de Compra')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Factura de Compra</h3>
        @if ($puede->puedeAcceder('facturacompra', 'insertar'))
            <a href="{{ route('facturacompra.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. de factura o condición...">
                <span class="input-group-btn">
                    <select class="form-control" name="estado" style="border-radius:0">
                        <option value="">-- Todos los estados --</option>
                        @foreach ($estados as $e)
                            <option value="{{ $e->id_estado }}" @selected((string) $estado === (string) $e->id_estado)>{{ $e->est_des }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($facturas->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Compra Nro.</th>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th>Proveedor</th>
                        <th>Condición</th>
                        <th class="text-right">Total</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facturas as $factura)
                    @php $iva = $factura->ivaCompras->first(); @endphp
                    <tr>
                        <td data-title="Compra Nro.">{{ $factura->id_compra }}</td>
                        <td data-title="Factura">{{ $factura->nrofactura }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($factura->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Proveedor">{{ $factura->proveedor->prov_razon_social ?? '' }}</td>
                        <td data-title="Condición">
                            {{ $factura->tipo }}
                            @if ($factura->tipo !== 'Contado')
                                ({{ $factura->cantcuota }} cuotas / {{ $factura->intervalo }} días)
                            @endif
                        </td>
                        <td data-title="Total" class="text-right">
                            {{ $iva ? number_format($iva->importe_total, 0, ',', '.') : '-' }}
                        </td>
                        <td data-title="Estado">
                            <span class="label {{ $factura->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $factura->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('facturacompra', 'editar'))
                                <a href="{{ route('facturacompra.edit', $factura) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('facturacompra', 'borrar') && $factura->id_estado != 0)
                                <form action="{{ route('facturacompra.destroy', $factura) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular la factura {{ $factura->nrofactura }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" title="Anular">
                                        <span class="glyphicon glyphicon-ban-circle"></span>
                                    </button>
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
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado facturas de compra...
        </div>
        @endif
    </div>
</div>
@endsection

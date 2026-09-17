@extends('layouts.app')

@section('title', 'Nota de Crédito')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Nota de Crédito de Compra</h3>
        @if ($puede->puedeAcceder('creditocompra', 'insertar'))
            <a href="{{ route('creditocompra.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. o motivo...">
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

        @if ($notas->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Factura de compra</th>
                        <th>Proveedor</th>
                        <th>Motivo</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notas as $nota)
                    <tr>
                        <td data-title="ID">{{ $nota->id_ncredcomp }}</td>
                        <td data-title="Nro.">{{ $nota->numero }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($nota->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Factura de compra">{{ $nota->facturaCompra->nrofactura ?? $nota->id_compra }}</td>
                        <td data-title="Proveedor">{{ $nota->facturaCompra->proveedor->prov_razon_social ?? '' }}</td>
                        <td data-title="Motivo">{{ $nota->motivo }}</td>
                        <td data-title="Sucursal">{{ $nota->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $nota->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $nota->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('creditocompra', 'editar'))
                                <a href="{{ route('creditocompra.edit', $nota) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('creditocompra', 'borrar') && $nota->id_estado != 0)
                                <form action="{{ route('creditocompra.destroy', $nota) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular la nota de crédito Nro. {{ $nota->numero }}?');">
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
        <div style="margin:15px;">{{ $notas->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado notas de crédito...
        </div>
        @endif
    </div>
</div>
@endsection

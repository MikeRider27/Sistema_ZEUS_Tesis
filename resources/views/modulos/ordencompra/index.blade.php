@extends('layouts.app')

@section('title', 'Orden de Compra')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Orden de Compra</h3>
        @if ($puede->puedeAcceder('ordencompra', 'insertar'))
            <a href="{{ route('ordencompra.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. de orden o pedido...">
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

        @if ($ordenes->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Funcionario</th>
                        <th>Sucursal</th>
                        <th>Proveedor</th>
                        <th>Pedido</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenes as $orden)
                    <tr>
                        <td data-title="Nro.">{{ $orden->id_ord_compra }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($orden->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Funcionario">{{ $orden->usuario->usu_nick ?? '' }}</td>
                        <td data-title="Sucursal">{{ $orden->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Proveedor">{{ $orden->proveedor->prov_razon_social ?? '' }}</td>
                        <td data-title="Pedido">
                            {{ $orden->id_pedido }} &mdash; {{ $orden->pedido->observacion ?? '' }}
                        </td>
                        <td data-title="Estado">
                            <span class="label {{ $orden->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $orden->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('ordencompra', 'editar'))
                                <a href="{{ route('ordencompra.edit', $orden) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('ordencompra', 'borrar') && $orden->id_estado != 0)
                                <form action="{{ route('ordencompra.destroy', $orden) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular la orden Nro. {{ $orden->id_ord_compra }}?');">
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
        <div style="margin:15px;">{{ $ordenes->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado órdenes de compra...
        </div>
        @endif
    </div>
</div>
@endsection

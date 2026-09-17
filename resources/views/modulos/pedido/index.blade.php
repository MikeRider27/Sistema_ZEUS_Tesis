@extends('layouts.app')

@section('title', 'Pedidos')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Pedidos</h3>
        @if ($puede->puedeAcceder('pedido', 'insertar'))
            <a href="{{ route('pedido.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. u observación...">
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

        @if ($pedidos->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Funcionario</th>
                        <th>Sucursal</th>
                        <th>Observación</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pedidos as $pedido)
                    <tr>
                        <td data-title="Nro.">{{ $pedido->id_pedido }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Funcionario">{{ $pedido->usuario->usu_nick ?? '' }}</td>
                        <td data-title="Sucursal">{{ $pedido->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Observación">{{ $pedido->observacion }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $pedido->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $pedido->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('pedido', 'editar'))
                                <a href="{{ route('pedido.edit', $pedido) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('pedido', 'borrar') && $pedido->id_estado != 0)
                                <form action="{{ route('pedido.destroy', $pedido) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular el pedido Nro. {{ $pedido->id_pedido }}?');">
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
        <div style="margin:15px;">{{ $pedidos->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado pedidos...
        </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Orden de Trabajo')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Orden de Trabajo</h3>
        @if ($puede->puedeAcceder('ordentrabajo', 'insertar'))
            <a href="{{ route('ordentrabajo.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nueva orden
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., presupuesto o chapa...">
                <span class="input-group-btn">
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
                        <th>Numero</th>
                        <th>Fecha</th>
                        <th>Presupuesto</th>
                        <th>Cliente</th>
                        <th>Vehiculo</th>
                        <th>Piezas</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenes as $orden)
                    <tr>
                        <td data-title="Nro.">{{ $orden->id_ordtrab }}</td>
                        <td data-title="Numero">{{ $orden->numero }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($orden->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Presupuesto">{{ $orden->id_presupuesto }}</td>
                        <td data-title="Cliente">{{ trim(($orden->presupuesto->cliente->cli_nombre ?? '').' '.($orden->presupuesto->cliente->cli_apellido ?? '')) }}</td>
                        <td data-title="Vehiculo">{{ $orden->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Piezas">{{ $orden->detalleOrdPiezas->count() }}</td>
                        <td data-title="Sucursal">{{ $orden->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $orden->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $orden->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('ordentrabajo', 'editar'))
                                <a href="{{ route('ordentrabajo.edit', $orden->id_ordtrab) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('ordentrabajo', 'borrar') && $orden->id_estado != 0)
                                <form action="{{ route('ordentrabajo.destroy', $orden->id_ordtrab) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular la orden de trabajo Nro. {{ $orden->id_ordtrab }}?');">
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
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado ordenes de trabajo...
        </div>
        @endif
    </div>
</div>
@endsection

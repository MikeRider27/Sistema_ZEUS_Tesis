@extends('layouts.app')

@section('title', 'Control de Calidad')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Control de Calidad</h3>
        @if ($puede->puedeAcceder('controlcalidad', 'insertar'))
            <a href="{{ route('controlcalidad.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nuevo control
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. o trabajo realizado...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($controles->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Trabajo realizado</th>
                        <th>Orden trabajo</th>
                        <th>Vehiculo</th>
                        <th>Etapas</th>
                        <th>Aprobadas</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($controles as $control)
                    <tr>
                        <td data-title="Nro.">{{ $control->id_ccalidad }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($control->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Trabajo realizado">{{ $control->id_trabreal }}</td>
                        <td data-title="Orden trabajo">{{ $control->trabajosRealizados->id_ordtrab ?? '' }}</td>
                        <td data-title="Vehiculo">{{ $control->trabajosRealizados->ordenTrabajo->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Etapas">{{ $control->detalleCcalidades->count() }}</td>
                        <td data-title="Aprobadas">{{ $control->detalleCcalidades->where('paso_control', true)->count() }}</td>
                        <td data-title="Sucursal">{{ $control->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $control->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $control->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('controlcalidad', 'editar'))
                                <a href="{{ route('controlcalidad.edit', $control->id_ccalidad) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('controlcalidad', 'borrar') && $control->id_estado != 0)
                                <form action="{{ route('controlcalidad.destroy', $control->id_ccalidad) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular el control de calidad Nro. {{ $control->id_ccalidad }}?');">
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
        <div style="margin:15px;">{{ $controles->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado controles de calidad...
        </div>
        @endif
    </div>
</div>
@endsection

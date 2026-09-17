@extends('layouts.app')

@section('title', 'Diagnostico')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Diagnostico</h3>
        @if ($puede->puedeAcceder('diagnostico', 'insertar'))
            <a href="{{ route('diagnostico.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nuevo diagnostico
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., recepcion o cliente...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($diagnosticos->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Recepcion</th>
                        <th>Cliente</th>
                        <th>Vehiculo</th>
                        <th>Piezas</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($diagnosticos as $diagnostico)
                    <tr>
                        <td data-title="Nro.">{{ $diagnostico->id_diagnostico }}</td>
                        <td data-title="Fecha">{{ $diagnostico->fecha ? \Illuminate\Support\Carbon::parse($diagnostico->fecha)->format('d/m/Y') : '' }}</td>
                        <td data-title="Hora">{{ substr((string) $diagnostico->hora, 0, 5) }}</td>
                        <td data-title="Recepcion">{{ $diagnostico->id_recepcion }}</td>
                        <td data-title="Cliente">{{ trim(($diagnostico->recepcion->cliente->cli_nombre ?? '').' '.($diagnostico->recepcion->cliente->cli_apellido ?? '')) }}</td>
                        <td data-title="Vehiculo">{{ $diagnostico->recepcion->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Piezas">{{ $diagnostico->detalleDiagnosticos->count() }}</td>
                        <td data-title="Sucursal">{{ $diagnostico->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $diagnostico->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $diagnostico->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('diagnostico', 'editar'))
                                <a href="{{ route('diagnostico.edit', $diagnostico->id_diagnostico) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('diagnostico', 'borrar') && $diagnostico->id_estado != 0)
                                <form action="{{ route('diagnostico.destroy', $diagnostico->id_diagnostico) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular el diagnostico Nro. {{ $diagnostico->id_diagnostico }}?');">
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
        <div style="margin:15px;">{{ $diagnosticos->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado diagnosticos...
        </div>
        @endif
    </div>
</div>
@endsection

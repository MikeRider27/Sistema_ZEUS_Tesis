@extends('layouts.app')

@section('title', 'Trabajos Realizados')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Trabajos Realizados</h3>
        @if ($puede->puedeAcceder('trabajorealizado', 'insertar'))
            <a href="{{ route('trabajorealizado.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nuevo registro
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., orden de trabajo u observacion...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($trabajos->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Numero</th>
                        <th>Orden trabajo</th>
                        <th>Vehiculo</th>
                        <th>Observacion</th>
                        <th>Piezas</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trabajos as $trabajo)
                    <tr>
                        <td data-title="Nro.">{{ $trabajo->id_trabreal }}</td>
                        <td data-title="Numero">{{ $trabajo->numero }}</td>
                        <td data-title="Orden trabajo">{{ $trabajo->id_ordtrab }}</td>
                        <td data-title="Vehiculo">{{ $trabajo->ordenTrabajo->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Observacion">{{ $trabajo->observacion }}</td>
                        <td data-title="Piezas">{{ $trabajo->detalleTrabReales->count() }}</td>
                        <td data-title="Sucursal">{{ $trabajo->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $trabajo->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $trabajo->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('trabajorealizado', 'editar'))
                                <a href="{{ route('trabajorealizado.edit', $trabajo->id_trabreal) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('trabajorealizado', 'borrar') && $trabajo->id_estado != 0)
                                <form action="{{ route('trabajorealizado.destroy', $trabajo->id_trabreal) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular el trabajo realizado Nro. {{ $trabajo->id_trabreal }}?');">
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
        <div style="margin:15px;">{{ $trabajos->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado trabajos realizados...
        </div>
        @endif
    </div>
</div>
@endsection

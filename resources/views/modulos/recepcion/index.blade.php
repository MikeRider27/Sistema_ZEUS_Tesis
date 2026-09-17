@extends('layouts.app')

@section('title', 'Recepcion')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Recepcion de vehiculos</h3>
        @if ($puede->puedeAcceder('recepcion', 'insertar'))
            <a href="{{ route('recepcion.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nueva recepcion
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., cliente o chapa...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($recepciones->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Vehiculo</th>
                        <th>Kilometraje</th>
                        <th>Inventario</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recepciones as $recepcion)
                    <tr>
                        <td data-title="Nro.">{{ $recepcion->id_recepcion }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($recepcion->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Cliente">{{ trim(($recepcion->cliente->cli_nombre ?? '').' '.($recepcion->cliente->cli_apellido ?? '')) }}</td>
                        <td data-title="Vehiculo">{{ $recepcion->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Kilometraje">{{ number_format($recepcion->kilometraje, 0, ',', '.') }}</td>
                        <td data-title="Inventario">
                            @php
                                $presentes = collect($checklist)->filter(fn ($etiqueta, $campo) => (bool) $recepcion->{$campo});
                            @endphp
                            <small>{{ $presentes->isEmpty() ? '—' : $presentes->implode(', ') }}</small>
                        </td>
                        <td data-title="Sucursal">{{ $recepcion->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $recepcion->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $recepcion->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('recepcion', 'editar'))
                                <a href="{{ route('recepcion.edit', $recepcion->id_recepcion) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('recepcion', 'borrar') && $recepcion->id_estado != 0)
                                <form action="{{ route('recepcion.destroy', $recepcion->id_recepcion) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular la recepcion Nro. {{ $recepcion->id_recepcion }}?');">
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
        <div style="margin:15px;">{{ $recepciones->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado recepciones...
        </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Gestionar Materiales')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Gestion de Materiales</h3>
        @if ($puede->puedeAcceder('gestionmateriales', 'insertar'))
            <a href="{{ route('gestionmateriales.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nueva entrega
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., orden de trabajo o funcionario...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($gestiones->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha / hora</th>
                        <th>Orden trabajo</th>
                        <th>Recepcion</th>
                        <th>Vehiculo</th>
                        <th>Funcionario</th>
                        <th>Items</th>
                        <th class="text-right">Cantidad total</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gestiones as $gestion)
                    <tr>
                        <td data-title="Nro.">{{ $gestion->id_gmaterial }}</td>
                        <td data-title="Fecha / hora">{{ \Illuminate\Support\Carbon::parse($gestion->fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td data-title="Orden trabajo">{{ $gestion->id_ordtrab }}</td>
                        <td data-title="Recepcion">{{ $gestion->id_recepcion }}</td>
                        <td data-title="Vehiculo">{{ $gestion->recepcion->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Funcionario">{{ trim(($gestion->funcionario->fun_nombre ?? '').' '.($gestion->funcionario->fun_apellido ?? '')) }}</td>
                        <td data-title="Items">{{ $gestion->detalleGmates->count() }}</td>
                        <td data-title="Cantidad total" class="text-right">{{ $gestion->detalleGmates->sum('cantidad') }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $gestion->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $gestion->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('gestionmateriales', 'editar'))
                                <a href="{{ route('gestionmateriales.edit', $gestion->id_gmaterial) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('gestionmateriales', 'borrar') && $gestion->id_estado != 0)
                                <form action="{{ route('gestionmateriales.destroy', $gestion->id_gmaterial) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular la gestion Nro. {{ $gestion->id_gmaterial }} y devolver el stock?');">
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
        <div style="margin:15px;">{{ $gestiones->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado gestiones de materiales...
        </div>
        @endif
    </div>
</div>
@endsection

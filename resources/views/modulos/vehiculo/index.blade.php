@extends('layouts.app')

@section('title', 'Vehiculo')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Vehiculo</h3>
        @if ($puede->puedeAcceder('vehiculo', 'insertar'))
            <a href="{{ route('vehiculo.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por chapa o chasis...">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($vehiculos->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Tipo</th>
                                <th>Año</th>
                                <th>Chapa</th>
                                <th>Chasis</th>
                                <th>Color</th>
                                <th>Seguro</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vehiculos as $vehiculo)
                            <tr>
                                <td data-title="ID">{{ $vehiculo->id_vehiculo }}</td>
                                <td data-title="Marca">{{ $vehiculo->marca_des }}</td>
                                <td data-title="Modelo">{{ $vehiculo->modelo_des }}</td>
                                <td data-title="Tipo">{{ $vehiculo->tipo_des }}</td>
                                <td data-title="Año">{{ $vehiculo->veh_amo }}</td>
                                <td data-title="Chapa">{{ $vehiculo->veh_chapa }}</td>
                                <td data-title="Chasis">{{ $vehiculo->veh_chasis }}</td>
                                <td data-title="Color">{{ $vehiculo->color->col_des ?? '' }}</td>
                                <td data-title="Seguro">{{ $vehiculo->seguro->seg_descripcion ?? '' }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('vehiculo', 'editar'))
                                        <a href="{{ route('vehiculo.edit', $vehiculo) }}" class="btn btn-xs btn-primary">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('vehiculo', 'borrar'))
                                        <form action="{{ route('vehiculo.destroy', $vehiculo) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el vehiculo {{ $vehiculo->veh_chapa }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger">
                                                <span class="glyphicon glyphicon-trash"></span>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin:15px;">{{ $vehiculos->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se ha registrado vehiculos...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

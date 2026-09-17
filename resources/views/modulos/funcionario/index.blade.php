@extends('layouts.app')

@section('title', 'Funcionario')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Funcionario</h3>
        @if ($puede->puedeAcceder('funcionario', 'insertar'))
            <a href="{{ route('funcionario.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre, apellido o C.I....">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($funcionarios->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Cargo</th>
                                <th>C.I.</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Direccion</th>
                                <th>Telefono</th>
                                <th>Fecha Nacimiento</th>
                                <th>Ciudad</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($funcionarios as $funcionario)
                            <tr>
                                <td data-title="ID">{{ $funcionario->id_funcionario }}</td>
                                <td data-title="Cargo">{{ $funcionario->cargo->car_des ?? '' }}</td>
                                <td data-title="C.I.">{{ $funcionario->fun_ci }}</td>
                                <td data-title="Nombre">{{ $funcionario->fun_nombre }}</td>
                                <td data-title="Apellido">{{ $funcionario->fun_apellido }}</td>
                                <td data-title="Direccion">{{ $funcionario->fun_direccion }}</td>
                                <td data-title="Telefono">{{ $funcionario->fun_telefono }}</td>
                                <td data-title="Fecha Nacimiento">{{ optional($funcionario->fun_fecha_nacimieto)->format('Y-m-d') }}</td>
                                <td data-title="Ciudad">{{ $funcionario->ciudad->ciu_des ?? '' }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('funcionario', 'editar'))
                                        <a href="{{ route('funcionario.edit', $funcionario) }}" class="btn btn-xs btn-primary">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('funcionario', 'borrar'))
                                        <form action="{{ route('funcionario.destroy', $funcionario) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el funcionario {{ $funcionario->fun_nombre }}?');">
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
                <div style="margin:15px;">{{ $funcionarios->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se ha registrado funcionario...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

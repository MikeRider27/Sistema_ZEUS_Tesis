@extends('layouts.app')

@section('title', 'Usuarios')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Usuarios</h3>
        @if ($puede->puedeAcceder('usuario', 'insertar'))
            <a href="{{ route('usuario.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por usuario...">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($usuarios->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Usuario</th>
                                <th>Funcionario</th>
                                <th>Grupo</th>
                                <th>Sucursal</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                            <tr>
                                <td data-title="ID">{{ $usuario->id_usu }}</td>
                                <td data-title="Usuario">{{ $usuario->usu_nick }}</td>
                                <td data-title="Funcionario">{{ trim(($usuario->funcionario->fun_nombre ?? '').' '.($usuario->funcionario->fun_apellido ?? '')) }}</td>
                                <td data-title="Grupo">{{ $usuario->grupo->gru_nombre ?? '' }}</td>
                                <td data-title="Sucursal">{{ $usuario->sucursal->suc_des ?? '' }}</td>
                                <td data-title="Estado">{{ $usuario->estado->est_des ?? '' }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('usuario', 'editar'))
                                        <a href="{{ route('usuario.edit', $usuario) }}" class="btn btn-xs btn-primary">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('usuario', 'borrar'))
                                        <form action="{{ route('usuario.destroy', $usuario) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el usuario {{ $usuario->usu_nick }}?');">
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
                <div style="margin:15px;">{{ $usuarios->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se han registrado usuarios...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

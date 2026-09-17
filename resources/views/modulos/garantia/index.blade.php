@extends('layouts.app')

@section('title', 'Garantia')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Garantia</h3>
        @if ($puede->puedeAcceder('garantia', 'insertar'))
            <a href="{{ route('garantia.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro...">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($garantias->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Recepcion</th>
                                <th>Sucursal</th>
                                <th>Usuario</th>
                                <th>Motivo</th>
                                <th>Estado</th>
                                <th>Costo</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($garantias as $garantia)
                            <tr>
                                <td data-title="ID">{{ $garantia->id_garantia }}</td>
                                <td data-title="Fecha">{{ optional($garantia->fecha)->format('Y-m-d') }}</td>
                                <td data-title="Recepcion">{{ $garantia->id_recepcion }}</td>
                                <td data-title="Sucursal">{{ $garantia->sucursal->suc_des ?? '' }}</td>
                                <td data-title="Usuario">{{ $garantia->usuario->usu_nick ?? '' }}</td>
                                <td data-title="Motivo">{{ $garantia->motivo_des }}</td>
                                <td data-title="Estado">{{ $garantia->estado->est_des ?? '' }}</td>
                                <td data-title="Costo">{{ $garantia->costo }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('garantia', 'editar'))
                                        <a href="{{ route('garantia.edit', $garantia) }}" class="btn btn-xs btn-primary">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('garantia', 'borrar'))
                                        <form action="{{ route('garantia.destroy', $garantia) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar la garantia {{ $garantia->id_garantia }}?');">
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
                <div style="margin:15px;">{{ $garantias->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se han registrado garantias...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

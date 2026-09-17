@extends('layouts.app')

@section('title', 'Arqueo de Caja')

@php
    $puede = auth()->user();
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-calculator"></i>
        <h3 class="box-title">Arqueo de Caja</h3>
        @if ($puede->puedeAcceder('arqueo', 'insertar'))
            <a href="{{ route('arqueo.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nuevo arqueo
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por apertura, caja, forma o fecha...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($grupos->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nº</th>
                        <th>Fecha</th>
                        <th>Apertura</th>
                        <th>Caja</th>
                        <th>Forma de pago</th>
                        <th class="text-right">Denominaciones</th>
                        <th class="text-right">Total contado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($grupos as $grupo)
                    <tr>
                        <td data-title="Nº">{{ $grupo->id_arqueo }}</td>
                        <td data-title="Fecha">{{ $grupo->fecha }}</td>
                        <td data-title="Apertura">Nº {{ $grupo->id_apcica }}</td>
                        <td data-title="Caja">{{ $grupo->caj_des }}</td>
                        <td data-title="Forma de pago">{{ $grupo->for_nombre }}</td>
                        <td data-title="Denominaciones" class="text-right">{{ $grupo->lineas }}</td>
                        <td data-title="Total contado" class="text-right">{{ $gs($grupo->total) }}</td>
                        <td data-title="Acciones" class="text-right">
                            <a href="{{ route('arqueo.show', $grupo->id_arqueo) }}" class="btn btn-xs btn-default" title="Detalles"><i class="fa fa-list"></i></a>
                            @if ($puede->puedeAcceder('arqueo', 'editar'))
                                <a href="{{ route('arqueo.edit', $grupo->id_arqueo) }}" class="btn btn-xs btn-primary" title="Editar"><span class="glyphicon glyphicon-pencil"></span></a>
                            @endif
                            @if ($puede->puedeAcceder('arqueo', 'borrar'))
                                <form action="{{ route('arqueo.destroy', $grupo->id_arqueo) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar el arqueo del {{ $grupo->fecha }} (apertura Nº {{ $grupo->id_apcica }})?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" title="Eliminar"><span class="glyphicon glyphicon-trash"></span></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin:15px;">{{ $grupos->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado arqueos...
        </div>
        @endif
    </div>
</div>
@endsection

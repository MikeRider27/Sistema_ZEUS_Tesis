@extends('layouts.app')

@section('title', 'Nota de Remisión')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Nota de Remisión</h3>
        @if ($puede->puedeAcceder('remision', 'insertar'))
            <a href="{{ route('remision.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. u observación...">
                <span class="input-group-btn">
                    <select class="form-control" name="estado" style="border-radius:0">
                        <option value="">-- Todos los estados --</option>
                        @foreach ($estados as $e)
                            <option value="{{ $e->id_estado }}" @selected((string) $estado === (string) $e->id_estado)>{{ $e->est_des }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($remisiones->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Transferencia</th>
                        <th>Recepción</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Funcionario</th>
                        <th>Observación</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($remisiones as $remision)
                    <tr>
                        <td data-title="Nro.">{{ $remision->id_remision }}</td>
                        <td data-title="Transferencia">{{ \Illuminate\Support\Carbon::parse($remision->fecha_transferencia)->format('d/m/Y') }}</td>
                        <td data-title="Recepción">{{ \Illuminate\Support\Carbon::parse($remision->fecha_recibido)->format('d/m/Y') }}</td>
                        <td data-title="Origen">{{ $remision->deposito->depo_des ?? $remision->id_depositoorigen }}</td>
                        <td data-title="Destino">{{ $depositos[(int) $remision->id_depositodestino]->depo_des ?? $remision->id_depositodestino }}</td>
                        <td data-title="Funcionario">{{ $remision->usuario->usu_nick ?? '' }}</td>
                        <td data-title="Observación">{{ $remision->observacion }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $remision->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $remision->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('remision', 'editar'))
                                <a href="{{ route('remision.edit', $remision) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('remision', 'borrar') && $remision->id_estado != 0)
                                <form action="{{ route('remision.destroy', $remision) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular la remisión Nro. {{ $remision->id_remision }}?');">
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
        <div style="margin:15px;">{{ $remisiones->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado notas de remisión...
        </div>
        @endif
    </div>
</div>
@endsection

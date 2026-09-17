@extends('layouts.app')

@section('title', 'Ajustes')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Ajustes de inventario</h3>
        @if ($puede->puedeAcceder('ajuste', 'insertar'))
            <a href="{{ route('ajuste.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-inline" style="margin:15px;">
            <div class="input-group custom-search-form" style="width:100%">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro. de ajuste...">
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

        @if ($ajustes->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Funcionario</th>
                        <th>Sucursal</th>
                        <th class="text-center">Ítems</th>
                        <th class="text-right">Unidades netas</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ajustes as $ajuste)
                    @php
                        $filas = $lineas[$ajuste->id_ajuste] ?? collect();
                        $neto = $filas->sum(fn ($l) => (int) $l->cantidad_ajuste);
                    @endphp
                    <tr>
                        <td data-title="Nro.">{{ $ajuste->id_ajuste }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($ajuste->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Funcionario">{{ $ajuste->usuario->usu_nick ?? '' }}</td>
                        <td data-title="Sucursal">{{ $ajuste->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Ítems" class="text-center">{{ $filas->count() }}</td>
                        <td data-title="Unidades netas" class="text-right">{{ $neto > 0 ? '+'.$neto : $neto }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $ajuste->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $ajuste->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('ajuste', 'editar') && $ajuste->id_estado != 0)
                                <a href="{{ route('ajuste.edit', $ajuste) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('ajuste', 'borrar') && $ajuste->id_estado != 0)
                                <form action="{{ route('ajuste.destroy', $ajuste) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular el ajuste Nro. {{ $ajuste->id_ajuste }}? Se revertirá el stock.');">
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
        <div style="margin:15px;">{{ $ajustes->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado ajustes...
        </div>
        @endif
    </div>
</div>
@endsection

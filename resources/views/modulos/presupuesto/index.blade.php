@extends('layouts.app')

@section('title', 'Presupuesto')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Presupuesto</h3>
        @if ($puede->puedeAcceder('presupuesto', 'insertar'))
            <a href="{{ route('presupuesto.create') }}" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Nuevo presupuesto
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nro., diagnostico o cliente...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($presupuestos->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nro.</th>
                        <th>Fecha</th>
                        <th>Diagnostico</th>
                        <th>Cliente</th>
                        <th>Vehiculo</th>
                        <th>Piezas</th>
                        <th class="text-right">Total estimado</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($presupuestos as $presupuesto)
                    @php
                        $total = $presupuesto->detPrepPzas->sum(fn ($d) => (int) ($d->piezas->pie_precio ?? 0));
                    @endphp
                    <tr>
                        <td data-title="Nro.">{{ $presupuesto->id_presupuesto }}</td>
                        <td data-title="Fecha">{{ \Illuminate\Support\Carbon::parse($presupuesto->fecha)->format('d/m/Y') }}</td>
                        <td data-title="Diagnostico">{{ $presupuesto->id_diagnostico }}</td>
                        <td data-title="Cliente">{{ trim(($presupuesto->cliente->cli_nombre ?? '').' '.($presupuesto->cliente->cli_apellido ?? '')) }}</td>
                        <td data-title="Vehiculo">{{ $presupuesto->diagnostico->recepcion->vehiculo->veh_chapa ?? '' }}</td>
                        <td data-title="Piezas">{{ $presupuesto->detPrepPzas->count() }}</td>
                        <td data-title="Total estimado" class="text-right">{{ number_format($total, 0, ',', '.') }}</td>
                        <td data-title="Sucursal">{{ $presupuesto->sucursal->suc_des ?? '' }}</td>
                        <td data-title="Estado">
                            <span class="label {{ $presupuesto->id_estado == 0 ? 'label-danger' : 'label-primary' }}">
                                {{ $presupuesto->estado->est_des ?? '' }}
                            </span>
                        </td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('presupuesto', 'editar'))
                                <a href="{{ route('presupuesto.edit', $presupuesto->id_presupuesto) }}" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('presupuesto', 'borrar') && $presupuesto->id_estado != 0)
                                <form action="{{ route('presupuesto.destroy', $presupuesto->id_presupuesto) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('¿Anular el presupuesto Nro. {{ $presupuesto->id_presupuesto }}?');">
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
        <div style="margin:15px;">{{ $presupuestos->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado presupuestos...
        </div>
        @endif
    </div>
</div>
@endsection

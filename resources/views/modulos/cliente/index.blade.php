@extends('layouts.app')

@section('title', 'Cliente')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Cliente</h3>
        @if ($puede->puedeAcceder('cliente', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre, apellido o C.I....">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($clientes->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>C.I.</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clientes as $cliente)
                    <tr>
                        <td data-title="ID">{{ $cliente->id_cliente }}</td>
                        <td data-title="Nombre">{{ $cliente->cli_nombre }}</td>
                        <td data-title="Apellido">{{ $cliente->cli_apellido }}</td>
                        <td data-title="C.I.">{{ $cliente->cli_ci }}</td>
                        <td data-title="Teléfono">{{ $cliente->cli_telefono }}</td>
                        <td data-title="Ciudad">{{ $cliente->ciudad->ciu_des ?? '' }}</td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('cliente', 'editar'))
                                <a href="#" class="btn btn-xs btn-primary btn-editar"
                                   data-id="{{ $cliente->id_cliente }}"
                                   data-nombre="{{ $cliente->cli_nombre }}"
                                   data-apellido="{{ $cliente->cli_apellido }}"
                                   data-ci="{{ $cliente->cli_ci }}"
                                   data-telefono="{{ $cliente->cli_telefono }}"
                                   data-direccion="{{ $cliente->cli_direccion }}"
                                   data-nacimiento="{{ optional($cliente->cli_fecha_nacimiento)->format('Y-m-d') }}"
                                   data-nacionalidad="{{ $cliente->id_nacionalidad }}"
                                   data-ciudad="{{ $cliente->id_ciudad }}"
                                   data-barrio="{{ $cliente->id_barrio }}"
                                   data-toggle="modal" data-target="#editar">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('cliente', 'borrar'))
                                <form action="{{ route('cliente.destroy', $cliente) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el cliente {{ $cliente->cli_nombre }}?');">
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
        <div style="margin:15px;">{{ $clientes->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado clientes...
        </div>
        @endif
    </div>
</div>

@foreach (['registrar' => ['action' => route('cliente.store'), 'method' => 'POST', 'title' => 'Registrar cliente'], 'editar' => ['action' => '', 'method' => 'PUT', 'title' => 'Editar cliente']] as $modal => $cfg)
<div class="modal fade" id="{{ $modal }}" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>{{ $cfg['title'] }}</strong></h4>
            </div>
            <form id="form-{{ $modal }}" action="{{ $cfg['action'] }}" method="POST" class="form-horizontal">
                @csrf
                @if ($cfg['method'] === 'PUT') @method('PUT') @endif
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nombre</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="cli_nombre" id="{{ $modal }}-nombre" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Apellido</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="cli_apellido" id="{{ $modal }}-apellido" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">C.I.</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="cli_ci" id="{{ $modal }}-ci" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Teléfono</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="cli_telefono" id="{{ $modal }}-telefono" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Dirección</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="cli_direccion" id="{{ $modal }}-direccion" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Fecha nacimiento</label>
                        <div class="col-sm-9"><input type="date" class="form-control" name="cli_fecha_nacimiento" id="{{ $modal }}-nacimiento" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Nacionalidad</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="id_nacionalidad" id="{{ $modal }}-nacionalidad" required>
                                @foreach ($nacionalidades as $n)
                                    <option value="{{ $n->id_nacionalidad }}">{{ $n->nac_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Ciudad</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="id_ciudad" id="{{ $modal }}-ciudad" required>
                                @foreach ($ciudades as $c)
                                    <option value="{{ $c->id_ciudad }}">{{ $c->ciu_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Barrio</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="id_barrio" id="{{ $modal }}-barrio" required>
                                @foreach ($barrios as $b)
                                    <option value="{{ $b->id_barrio }}">{{ $b->barr_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">{{ $cfg['method'] === 'PUT' ? 'Actualizar' : 'Registrar' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-editar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editar-nombre').value = btn.dataset.nombre;
            document.getElementById('editar-apellido').value = btn.dataset.apellido;
            document.getElementById('editar-ci').value = btn.dataset.ci;
            document.getElementById('editar-telefono').value = btn.dataset.telefono;
            document.getElementById('editar-direccion').value = btn.dataset.direccion;
            document.getElementById('editar-nacimiento').value = btn.dataset.nacimiento;
            document.getElementById('editar-nacionalidad').value = btn.dataset.nacionalidad;
            document.getElementById('editar-ciudad').value = btn.dataset.ciudad;
            document.getElementById('editar-barrio').value = btn.dataset.barrio;
            document.getElementById('form-editar').action = '{{ url('cliente') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

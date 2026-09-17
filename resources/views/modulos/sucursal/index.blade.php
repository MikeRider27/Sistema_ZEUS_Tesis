@extends('layouts.app')

@section('title', 'Sucursal')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Sucursal</h3>
        @if ($puede->puedeAcceder('sucursal', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($sucursales->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Descripción</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Correo</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sucursales as $sucursal)
                    <tr>
                        <td data-title="ID">{{ $sucursal->id_sucursal }}</td>
                        <td data-title="Descripción">{{ $sucursal->suc_des }}</td>
                        <td data-title="Teléfono">{{ $sucursal->suc_telefono }}</td>
                        <td data-title="Dirección">{{ $sucursal->suc_direccion }}</td>
                        <td data-title="Correo">{{ $sucursal->suc_mail }}</td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('sucursal', 'editar'))
                                <a href="#" class="btn btn-xs btn-primary btn-editar"
                                   data-id="{{ $sucursal->id_sucursal }}"
                                   data-des="{{ $sucursal->suc_des }}"
                                   data-telefono="{{ $sucursal->suc_telefono }}"
                                   data-direccion="{{ $sucursal->suc_direccion }}"
                                   data-mail="{{ $sucursal->suc_mail }}"
                                   data-toggle="modal" data-target="#editar">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('sucursal', 'borrar'))
                                <form action="{{ route('sucursal.destroy', $sucursal) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar la sucursal {{ $sucursal->suc_des }}?');">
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
        <div style="margin:15px;">{{ $sucursales->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado sucursales...
        </div>
        @endif
    </div>
</div>

@foreach (['registrar' => ['action' => route('sucursal.store'), 'method' => 'POST', 'title' => 'Registrar sucursal'], 'editar' => ['action' => '', 'method' => 'PUT', 'title' => 'Editar sucursal']] as $modal => $cfg)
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
                        <label class="col-sm-3 control-label">Descripción</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="suc_des" id="{{ $modal }}-des" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Teléfono</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="suc_telefono" id="{{ $modal }}-telefono" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Dirección</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="suc_direccion" id="{{ $modal }}-direccion" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Correo</label>
                        <div class="col-sm-9"><input type="email" class="form-control" name="suc_mail" id="{{ $modal }}-mail" required></div>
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
            document.getElementById('editar-des').value = btn.dataset.des;
            document.getElementById('editar-telefono').value = btn.dataset.telefono;
            document.getElementById('editar-direccion').value = btn.dataset.direccion;
            document.getElementById('editar-mail').value = btn.dataset.mail;
            document.getElementById('form-editar').action = '{{ url('sucursal') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

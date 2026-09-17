@extends('layouts.app')

@section('title', 'Proveedor')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Proveedor</h3>
        @if ($puede->puedeAcceder('proveedor', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por razón social o RUC...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($proveedores->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Razón social</th>
                        <th>RUC</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($proveedores as $proveedor)
                    <tr>
                        <td data-title="ID">{{ $proveedor->id_proveedor }}</td>
                        <td data-title="Razón social">{{ $proveedor->prov_razon_social }}</td>
                        <td data-title="RUC">{{ $proveedor->prov_ruc }}{{ $proveedor->prov_digito !== null ? '-'.$proveedor->prov_digito : '' }}</td>
                        <td data-title="Dirección">{{ $proveedor->prov_direccion }}</td>
                        <td data-title="Teléfono">{{ $proveedor->prov_telefono }}</td>
                        <td data-title="Ciudad">{{ $proveedor->ciudad->ciu_des ?? '' }}</td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('proveedor', 'editar'))
                                <a href="#" class="btn btn-xs btn-primary btn-editar"
                                   data-id="{{ $proveedor->id_proveedor }}"
                                   data-razon="{{ $proveedor->prov_razon_social }}"
                                   data-ruc="{{ $proveedor->prov_ruc }}"
                                   data-direccion="{{ $proveedor->prov_direccion }}"
                                   data-telefono="{{ $proveedor->prov_telefono }}"
                                   data-ciudad="{{ $proveedor->id_ciudad }}"
                                   data-toggle="modal" data-target="#editar">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('proveedor', 'borrar'))
                                <form action="{{ route('proveedor.destroy', $proveedor) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el proveedor {{ $proveedor->prov_razon_social }}?');">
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
        <div style="margin:15px;">{{ $proveedores->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado proveedores...
        </div>
        @endif
    </div>
</div>

@foreach (['registrar' => ['action' => route('proveedor.store'), 'method' => 'POST', 'title' => 'Registrar proveedor'], 'editar' => ['action' => '', 'method' => 'PUT', 'title' => 'Editar proveedor']] as $modal => $cfg)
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
                        <label class="col-sm-3 control-label">Razón social</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="prov_razon_social" id="{{ $modal }}-razon" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">RUC</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="prov_ruc" id="{{ $modal }}-ruc" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Dirección</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="prov_direccion" id="{{ $modal }}-direccion" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Teléfono</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="prov_telefono" id="{{ $modal }}-telefono" required></div>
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
            document.getElementById('editar-razon').value = btn.dataset.razon;
            document.getElementById('editar-ruc').value = btn.dataset.ruc;
            document.getElementById('editar-direccion').value = btn.dataset.direccion;
            document.getElementById('editar-telefono').value = btn.dataset.telefono;
            document.getElementById('editar-ciudad').value = btn.dataset.ciudad;
            document.getElementById('form-editar').action = '{{ url('proveedor') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

@extends('layouts.app')

@section('title', 'Modulos')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Modulos</h3>
        @if ($puede->puedeAcceder('modulos', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar...">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($modulos->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Modulo</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modulos as $modulo)
                            <tr>
                                <td data-title="ID">{{ $modulo->id_modulo }}</td>
                                <td data-title="Modulo">{{ $modulo->modu_nombre }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('modulos', 'editar'))
                                        <a href="#" class="btn btn-xs btn-primary btn-editar"
                                           data-id="{{ $modulo->id_modulo }}"
                                           data-nombre="{{ $modulo->modu_nombre }}"
                                           data-toggle="modal" data-target="#editar">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('modulos', 'borrar'))
                                        <form action="{{ route('modulos.destroy', $modulo) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el modulo {{ $modulo->modu_nombre }}?');">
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
                <div style="margin:15px;">{{ $modulos->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se han registrado modulos...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registrar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Registrar modulo</strong></h4>
            </div>
            <form action="{{ route('modulos.store') }}" method="POST" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Nombre</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="modu_nombre" required>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Editar modulo</strong></h4>
            </div>
            <form id="form-editar" action="" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Nombre</label>
                        <div class="col-sm-10">
                            <input id="editar-nombre" type="text" class="form-control" name="modu_nombre" required>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-editar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editar-nombre').value = btn.dataset.nombre;
            document.getElementById('form-editar').action = '{{ url('modulos') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

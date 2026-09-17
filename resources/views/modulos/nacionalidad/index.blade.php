@extends('layouts.app')

@section('title', 'Nacionalidad')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Nacionalidad</h3>
        @if ($puede->puedeAcceder('nacionalidad', 'insertar'))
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

                @if ($nacionalidades->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nacionalidad</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($nacionalidades as $nacionalidad)
                            <tr>
                                <td data-title="ID">{{ $nacionalidad->id_nacionalidad }}</td>
                                <td data-title="Nacionalidad">{{ $nacionalidad->nac_des }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('nacionalidad', 'editar'))
                                        <a href="#" class="btn btn-xs btn-primary btn-editar"
                                           data-id="{{ $nacionalidad->id_nacionalidad }}"
                                           data-des="{{ $nacionalidad->nac_des }}"
                                           data-toggle="modal" data-target="#editar">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('nacionalidad', 'borrar'))
                                        <form action="{{ route('nacionalidad.destroy', $nacionalidad) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar la nacionalidad {{ $nacionalidad->nac_des }}?');">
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
                <div style="margin:15px;">{{ $nacionalidades->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se han registrado nacionalidades...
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
                <h4 class="modal-title"><strong>Registrar nacionalidad</strong></h4>
            </div>
            <form action="{{ route('nacionalidad.store') }}" method="POST" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Nombre</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="nac_des" required>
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
                <h4 class="modal-title"><strong>Editar nacionalidad</strong></h4>
            </div>
            <form id="form-editar" action="" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Nombre</label>
                        <div class="col-sm-10">
                            <input id="editar-des" type="text" class="form-control" name="nac_des" required>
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
            document.getElementById('editar-des').value = btn.dataset.des;
            document.getElementById('form-editar').action = '{{ url('nacionalidad') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

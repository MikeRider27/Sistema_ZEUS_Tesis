@extends('layouts.app')

@section('title', 'Timbrado')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-money"></i>
        <h3 class="box-title">Timbrado</h3>
        @if ($puede->puedeAcceder('timbrado', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por número...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($timbrados->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Número</th>
                        <th>Fecha inicio</th>
                        <th>Fecha vencimiento</th>
                        <th>Rango inicio</th>
                        <th>Rango fin</th>
                        <th>Actual</th>
                        <th>RUC</th>
                        <th>Tipo documento</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($timbrados as $timbrado)
                    <tr>
                        <td data-title="ID">{{ $timbrado->id_timbrado }}</td>
                        <td data-title="Número">{{ $timbrado->tim_numero }}</td>
                        <td data-title="Fecha inicio">{{ $timbrado->tim_fechainicio }}</td>
                        <td data-title="Fecha vencimiento">{{ $timbrado->tim_fechavecimiento }}</td>
                        <td data-title="Rango inicio">{{ $timbrado->tim_inicio }}</td>
                        <td data-title="Rango fin">{{ $timbrado->tim_ultimo }}</td>
                        <td data-title="Actual">{{ $timbrado->tim_actual }}</td>
                        <td data-title="RUC">{{ $timbrado->tim_ruc }}</td>
                        <td data-title="Tipo documento">{{ $timbrado->tipoDocumento->tipo_des ?? '' }}</td>
                        <td data-title="Acciones" class="text-right">
                            @if ($puede->puedeAcceder('timbrado', 'editar'))
                                <a href="#" class="btn btn-xs btn-primary btn-editar"
                                   data-id="{{ $timbrado->id_timbrado }}"
                                   data-numero="{{ $timbrado->tim_numero }}"
                                   data-fechainicio="{{ $timbrado->tim_fechainicio }}"
                                   data-fechavencimiento="{{ $timbrado->tim_fechavecimiento }}"
                                   data-inicio="{{ $timbrado->tim_inicio }}"
                                   data-ultimo="{{ $timbrado->tim_ultimo }}"
                                   data-ruc="{{ $timbrado->tim_ruc }}"
                                   data-tipo="{{ $timbrado->id_tipo }}"
                                   data-toggle="modal" data-target="#editar">
                                    <span class="glyphicon glyphicon-pencil"></span>
                                </a>
                            @endif
                            @if ($puede->puedeAcceder('timbrado', 'borrar'))
                                <form action="{{ route('timbrado.destroy', $timbrado) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar el timbrado {{ $timbrado->tim_numero }}?');">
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
        <div style="margin:15px;">{{ $timbrados->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado timbrados...
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="registrar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Registrar timbrado</strong></h4>
            </div>
            <form action="{{ route('timbrado.store') }}" method="POST" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Número</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="tim_numero" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Fecha inicio</label>
                        <div class="col-sm-9"><input type="date" class="form-control" name="tim_fechainicio" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Fecha vencimiento</label>
                        <div class="col-sm-9"><input type="date" class="form-control" name="tim_fechavecimiento" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rango inicio</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="tim_inicio" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rango fin</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="tim_ultimo" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">RUC</label>
                        <div class="col-sm-9"><input type="text" class="form-control" name="tim_ruc"></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tipo documento</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="id_tipo">
                                <option value="">-- Seleccione --</option>
                                @foreach ($tiposDocumento as $t)
                                    <option value="{{ $t->id_tipo }}">{{ $t->tipo_des }}</option>
                                @endforeach
                            </select>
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
                <h4 class="modal-title"><strong>Editar timbrado</strong></h4>
            </div>
            <form id="form-editar" action="" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Número</label>
                        <div class="col-sm-9"><input id="editar-numero" type="text" class="form-control" name="tim_numero" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Fecha inicio</label>
                        <div class="col-sm-9"><input id="editar-fechainicio" type="date" class="form-control" name="tim_fechainicio" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Fecha vencimiento</label>
                        <div class="col-sm-9"><input id="editar-fechavencimiento" type="date" class="form-control" name="tim_fechavecimiento" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rango inicio</label>
                        <div class="col-sm-9"><input id="editar-inicio" type="text" class="form-control" name="tim_inicio" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Rango fin</label>
                        <div class="col-sm-9"><input id="editar-ultimo" type="text" class="form-control" name="tim_ultimo" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">RUC</label>
                        <div class="col-sm-9"><input id="editar-ruc" type="text" class="form-control" name="tim_ruc"></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Tipo documento</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="id_tipo" id="editar-tipo">
                                <option value="">-- Seleccione --</option>
                                @foreach ($tiposDocumento as $t)
                                    <option value="{{ $t->id_tipo }}">{{ $t->tipo_des }}</option>
                                @endforeach
                            </select>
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
            document.getElementById('editar-numero').value = btn.dataset.numero;
            document.getElementById('editar-fechainicio').value = btn.dataset.fechainicio;
            document.getElementById('editar-fechavencimiento').value = btn.dataset.fechavencimiento;
            document.getElementById('editar-inicio').value = btn.dataset.inicio;
            document.getElementById('editar-ultimo').value = btn.dataset.ultimo;
            document.getElementById('editar-ruc').value = btn.dataset.ruc || '';
            document.getElementById('editar-tipo').value = btn.dataset.tipo || '';
            document.getElementById('form-editar').action = '{{ url('timbrado') }}/' + btn.dataset.id;
        });
    });
</script>
@endpush

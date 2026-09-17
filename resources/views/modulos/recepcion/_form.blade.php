@php
    $esEdicion = (bool) $recepcion->id_recepcion;
    $valor = fn ($campo, $defecto = null) => old($campo, $recepcion->{$campo} ?? $defecto);
    // Un checkbox desmarcado no viaja en el request: para repoblar tras un error
    // de validacion hay que distinguir "formulario reenviado" de "primera carga".
    $reenviado = old('checklist_enviado') !== null;
    $marcado = fn ($campo) => $reenviado ? old($campo) !== null : (bool) ($recepcion->{$campo} ?? false);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar recepcion Nro. '.$recepcion->id_recepcion : 'Registrar recepcion' }}</h3>
        <a href="{{ route('recepcion.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('recepcion.update', $recepcion->id_recepcion) : route('recepcion.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif
        <input type="hidden" name="checklist_enviado" value="1">

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Fecha</label>
                <div class="col-sm-4">
                    <input type="date" class="form-control" name="fecha" value="{{ $valor('fecha') }}" required>
                </div>
                <label class="col-sm-2 control-label">Sucursal</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}" @selected($valor('id_sucursal') == $s->id_sucursal)>{{ $s->suc_des }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Cliente</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_cliente" required>
                        <option value="">-- Seleccione --</option>
                        @foreach ($clientes as $c)
                            <option value="{{ $c->id_cliente }}" @selected($valor('id_cliente') == $c->id_cliente)>{{ $c->cli_nombre }} {{ $c->cli_apellido }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="col-sm-2 control-label">Vehiculo</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_vehiculo" required>
                        <option value="">-- Seleccione --</option>
                        @foreach ($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" @selected($valor('id_vehiculo') == $v->id_vehiculo)>{{ $v->veh_chapa }} — {{ $v->veh_amo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Combustible</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_combustible" required>
                        @foreach ($combustibles as $co)
                            <option value="{{ $co->id_combustible }}" @selected($valor('id_combustible') == $co->id_combustible)>{{ $co->comb_des }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="col-sm-2 control-label">Nivel</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_nivel" required>
                        @foreach ($niveles as $n)
                            <option value="{{ $n->id_nivel }}" @selected($valor('id_nivel') == $n->id_nivel)>{{ $n->niv_des }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Kilometraje</label>
                <div class="col-sm-4">
                    <input type="number" min="0" class="form-control" name="kilometraje" value="{{ $valor('kilometraje', 0) }}" required>
                </div>
                <label class="col-sm-2 control-label">Estado</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_estado" required>
                        @foreach ($estados as $e)
                            <option value="{{ $e->id_estado }}" @selected($valor('id_estado') == $e->id_estado)>{{ $e->est_des }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Inventario</label>
                <div class="col-sm-10">
                    <div class="row">
                        @foreach ($checklist as $campo => $etiqueta)
                            <div class="col-sm-4">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="{{ $campo }}" value="1"
                                               @checked($marcado($campo))>
                                        {{ $etiqueta }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="help-block">Elementos que acompañan al vehiculo al momento de la recepcion.</p>
                </div>
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('recepcion.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right">
                <i class="fa fa-floppy-o"></i> {{ $esEdicion ? 'Actualizar' : 'Registrar' }}
            </button>
        </div>
    </form>
</div>

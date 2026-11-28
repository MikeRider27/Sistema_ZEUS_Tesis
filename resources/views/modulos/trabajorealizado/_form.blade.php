@php
    $esEdicion = (bool) $trabajo->id_trabreal;
    $valor = fn ($campo, $defecto = null) => old($campo, $trabajo->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
    $hoy = now()->toDateString();
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar trabajo realizado Nro. '.$trabajo->id_trabreal : 'Registrar trabajo realizado' }}</h3>
        <a href="{{ route('trabajorealizado.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('trabajorealizado.update', $trabajo->id_trabreal) : route('trabajorealizado.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Orden de trabajo</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_ordtrab" id="id_ordtrab" required>
                        <option value="">-- Seleccione la orden de trabajo ejecutada --</option>
                        @foreach ($ordenes as $o)
                            <option value="{{ $o->id_ordtrab }}" @selected($valor('id_ordtrab') == $o->id_ordtrab)>
                                Nro. {{ $o->id_ordtrab }} (Nro. interno {{ $o->numero }}) —
                                {{ $o->vehiculo->veh_chapa ?? 's/chapa' }} —
                                {{ trim(($o->presupuesto->cliente->cli_nombre ?? '').' '.($o->presupuesto->cliente->cli_apellido ?? '')) }}
                                — {{ $o->estado->est_des ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Numero</label>
                <div class="col-sm-4">
                    <input type="number" min="0" class="form-control" name="numero" value="{{ $valor('numero', 0) }}" required>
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
                <label class="col-sm-2 control-label">Observacion</label>
                <div class="col-sm-4">
                    <input type="text" maxlength="255" class="form-control" name="observacion" value="{{ $valor('observacion') }}" required>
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
        </div>

        <div class="box-header with-border">
            <h3 class="box-title">Mano de obra por pieza</h3>
            <div class="pull-right">
                <button type="button" id="traer-orden" class="btn btn-default btn-sm">
                    <i class="fa fa-download"></i> Traer piezas de la orden
                </button>
                <button type="button" id="agregar-fila" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Agregar pieza
                </button>
            </div>
        </div>
        <div class="box-body no-padding">
            @if ($piezas->isEmpty() || $funcionarios->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    Faltan datos de referencia (piezas y/o funcionarios) para detallar el trabajo.
                </div>
            @endif
            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:32%">Pieza</th>
                            <th style="width:28%">Funcionario</th>
                            <th style="width:17%">Inicio</th>
                            <th style="width:17%">Fin</th>
                            <th style="width:6%" class="text-center">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="detalles">
                        @foreach ($filas as $i => $fila)
                        <tr>
                            <td data-title="Pieza">
                                <select class="form-control pieza" name="detalles[{{ $i }}][id_piezas]" required>
                                    @foreach ($piezas as $p)
                                        <option value="{{ $p->id_piezas }}" @selected(($fila['id_piezas'] ?? null) == $p->id_piezas)>{{ $p->pie_descripcion }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td data-title="Funcionario">
                                <select class="form-control" name="detalles[{{ $i }}][id_funcionario]" required>
                                    @foreach ($funcionarios as $f)
                                        <option value="{{ $f->id_funcionario }}" @selected(($fila['id_funcionario'] ?? null) == $f->id_funcionario)>{{ $f->fun_nombre }} {{ $f->fun_apellido }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td data-title="Inicio">
                                <input type="date" class="form-control" name="detalles[{{ $i }}][fecha_inicio]" value="{{ $fila['fecha_inicio'] ?? $hoy }}" required>
                            </td>
                            <td data-title="Fin">
                                <input type="date" class="form-control" name="detalles[{{ $i }}][fecha_fin]" value="{{ $fila['fecha_fin'] ?? $hoy }}" required>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="sin-detalles" class="alert alert-info flat" style="margin:15px; {{ count($filas) ? 'display:none' : '' }}">
                <span class="glyphicon glyphicon-info-sign"></span> Agregue al menos una pieza trabajada.
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('trabajorealizado.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right">
                <i class="fa fa-floppy-o"></i> {{ $esEdicion ? 'Actualizar' : 'Registrar' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function () {
    var cuerpo = document.getElementById('detalles');
    var aviso = document.getElementById('sin-detalles');
    var indice = {{ count($filas) }};
    var hoy = @json($hoy);

    var opcionesPiezas = @json($piezas->map(fn ($p) => ['id' => $p->id_piezas, 'texto' => $p->pie_descripcion])->values());
    var opcionesFuncionarios = @json($funcionarios->map(fn ($f) => ['id' => $f->id_funcionario, 'texto' => trim($f->fun_nombre.' '.$f->fun_apellido)])->values());
    var piezasPorOrden = @json($piezasPorOrden);

    function select(nombre, opciones, clase, seleccionado) {
        var html = '<select class="form-control ' + (clase || '') + '" name="' + nombre + '" required>';
        opciones.forEach(function (o) {
            html += '<option value="' + o.id + '"' + (String(o.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(o.texto) + '</option>';
        });
        return html + '</select>';
    }

    function refrescarAviso() {
        aviso.style.display = cuerpo.rows.length ? 'none' : '';
    }

    function agregar(idPieza) {
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Pieza">' + select('detalles[' + indice + '][id_piezas]', opcionesPiezas, 'pieza', idPieza) + '</td>' +
            '<td data-title="Funcionario">' + select('detalles[' + indice + '][id_funcionario]', opcionesFuncionarios, '', null) + '</td>' +
            '<td data-title="Inicio"><input type="date" class="form-control" name="detalles[' + indice + '][fecha_inicio]" value="' + hoy + '" required></td>' +
            '<td data-title="Fin"><input type="date" class="form-control" name="detalles[' + indice + '][fecha_fin]" value="' + hoy + '" required></td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button></td>';
        cuerpo.appendChild(fila);
        indice++;
        refrescarAviso();
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!opcionesPiezas.length || !opcionesFuncionarios.length) {
            alert('Faltan piezas o funcionarios cargados.');
            return;
        }
        agregar(null);
    });

    document.getElementById('traer-orden').addEventListener('click', function () {
        var id = document.getElementById('id_ordtrab').value;
        if (!id) {
            alert('Seleccione primero una orden de trabajo.');
            return;
        }
        var origen = piezasPorOrden[id] || [];
        if (!origen.length) {
            alert('La orden Nro. ' + id + ' no tiene piezas cargadas.');
            return;
        }
        var existentes = Array.prototype.map.call(cuerpo.querySelectorAll('.pieza'), function (s) { return String(s.value); });
        origen.forEach(function (idPieza) {
            if (existentes.indexOf(String(idPieza)) === -1) {
                agregar(idPieza);
            }
        });
    });

    cuerpo.addEventListener('click', function (evento) {
        var boton = evento.target.closest('.quitar-fila');
        if (!boton) {
            return;
        }
        boton.closest('tr').remove();
        refrescarAviso();
    });

    refrescarAviso();
})();
</script>
@endpush

@php
    $esEdicion = (bool) $orden->id_ordtrab;
    $valor = fn ($campo, $defecto = null) => old($campo, $orden->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar orden de trabajo Nro. '.$orden->id_ordtrab : 'Registrar orden de trabajo' }}</h3>
        <a href="{{ route('ordentrabajo.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('ordentrabajo.update', $orden->id_ordtrab) : route('ordentrabajo.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Presupuesto</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_presupuesto" id="id_presupuesto" required>
                        <option value="">-- Seleccione el presupuesto a autorizar --</option>
                        @foreach ($presupuestos as $p)
                            <option value="{{ $p->id_presupuesto }}" @selected($valor('id_presupuesto') == $p->id_presupuesto)>
                                Nro. {{ $p->id_presupuesto }} —
                                {{ \Illuminate\Support\Carbon::parse($p->fecha)->format('d/m/Y') }} —
                                {{ trim(($p->cliente->cli_nombre ?? '').' '.($p->cliente->cli_apellido ?? '')) }}
                                — {{ $p->estado->est_des ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="help-block">Se listan los presupuestos no anulados; el estado figura en cada opcion.</p>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Numero</label>
                <div class="col-sm-4">
                    <input type="number" min="0" class="form-control" name="numero" value="{{ $valor('numero', 0) }}" required>
                </div>
                <label class="col-sm-2 control-label">Fecha</label>
                <div class="col-sm-4">
                    <input type="date" class="form-control" name="fecha" value="{{ $valor('fecha') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Vehiculo</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_vehiculo" id="id_vehiculo" required>
                        <option value="">-- Seleccione --</option>
                        @foreach ($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" @selected($valor('id_vehiculo') == $v->id_vehiculo)>{{ $v->veh_chapa }} — {{ $v->veh_amo }}</option>
                        @endforeach
                    </select>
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
            <h3 class="box-title">Piezas a reparar</h3>
            <div class="pull-right">
                <button type="button" id="traer-presupuesto" class="btn btn-default btn-sm">
                    <i class="fa fa-download"></i> Traer piezas del presupuesto
                </button>
                <button type="button" id="agregar-fila" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Agregar pieza
                </button>
            </div>
        </div>
        <div class="box-body no-padding">
            @if ($piezas->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    No hay piezas cargadas en el catalogo (tabla <code>piezas</code>); no es posible detallar la orden.
                </div>
            @endif
            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:55%">Pieza</th>
                            <th style="width:35%">Gravedad del dano</th>
                            <th style="width:10%" class="text-center">Quitar</th>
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
                            <td data-title="Gravedad">
                                <select class="form-control" name="detalles[{{ $i }}][id_damage]" required>
                                    @foreach ($damages as $d)
                                        <option value="{{ $d->id_damage }}" @selected(($fila['id_damage'] ?? null) == $d->id_damage)>{{ $d->dama_des }}</option>
                                    @endforeach
                                </select>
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
                <span class="glyphicon glyphicon-info-sign"></span> Agregue al menos una pieza a la orden.
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('ordentrabajo.index') }}" class="btn btn-default">Cancelar</a>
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

    var opcionesPiezas = @json($piezas->map(fn ($p) => ['id' => $p->id_piezas, 'texto' => $p->pie_descripcion])->values());
    var opcionesDamage = @json($damages->map(fn ($d) => ['id' => $d->id_damage, 'texto' => $d->dama_des])->values());
    var piezasPorPresupuesto = @json($piezasPorPresupuesto);
    var vehiculoPorPresupuesto = @json($vehiculoPorPresupuesto);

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

    function agregar(idPieza, idDamage) {
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Pieza">' + select('detalles[' + indice + '][id_piezas]', opcionesPiezas, 'pieza', idPieza) + '</td>' +
            '<td data-title="Gravedad">' + select('detalles[' + indice + '][id_damage]', opcionesDamage, '', idDamage) + '</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button></td>';
        cuerpo.appendChild(fila);
        indice++;
        refrescarAviso();
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!opcionesPiezas.length) {
            alert('No hay piezas en el catalogo.');
            return;
        }
        agregar(null, null);
    });

    document.getElementById('traer-presupuesto').addEventListener('click', function () {
        var id = document.getElementById('id_presupuesto').value;
        if (!id) {
            alert('Seleccione primero un presupuesto.');
            return;
        }
        var origen = piezasPorPresupuesto[id] || [];
        if (!origen.length) {
            alert('El presupuesto Nro. ' + id + ' no tiene piezas cargadas.');
            return;
        }
        var existentes = Array.prototype.map.call(cuerpo.querySelectorAll('.pieza'), function (s) { return String(s.value); });
        origen.forEach(function (fila) {
            if (existentes.indexOf(String(fila.id_piezas)) === -1) {
                agregar(fila.id_piezas, fila.id_damage);
            }
        });
    });

    document.getElementById('id_presupuesto').addEventListener('change', function () {
        var vehiculo = vehiculoPorPresupuesto[this.value];
        if (vehiculo) {
            document.getElementById('id_vehiculo').value = vehiculo;
        }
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

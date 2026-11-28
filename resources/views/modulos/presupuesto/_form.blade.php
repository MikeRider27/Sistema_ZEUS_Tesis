@php
    $esEdicion = (bool) $presupuesto->id_presupuesto;
    $valor = fn ($campo, $defecto = null) => old($campo, $presupuesto->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar presupuesto Nro. '.$presupuesto->id_presupuesto : 'Registrar presupuesto' }}</h3>
        <a href="{{ route('presupuesto.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('presupuesto.update', $presupuesto->id_presupuesto) : route('presupuesto.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Diagnostico</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_diagnostico" id="id_diagnostico" required>
                        <option value="">-- Seleccione el diagnostico a presupuestar --</option>
                        @foreach ($diagnosticos as $d)
                            <option value="{{ $d->id_diagnostico }}"
                                    data-cliente="{{ $d->recepcion->id_cliente ?? '' }}"
                                    @selected($valor('id_diagnostico') == $d->id_diagnostico)>
                                Nro. {{ $d->id_diagnostico }} —
                                Recepcion {{ $d->id_recepcion }} —
                                {{ trim(($d->recepcion->cliente->cli_nombre ?? '').' '.($d->recepcion->cliente->cli_apellido ?? '')) }}
                                ({{ $d->recepcion->vehiculo->veh_chapa ?? 's/chapa' }}) — {{ $d->estado->est_des ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Cliente</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_cliente" id="id_cliente" required>
                        <option value="">-- Seleccione --</option>
                        @foreach ($clientes as $c)
                            <option value="{{ $c->id_cliente }}" @selected($valor('id_cliente') == $c->id_cliente)>{{ $c->cli_nombre }} {{ $c->cli_apellido }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="col-sm-2 control-label">Fecha</label>
                <div class="col-sm-4">
                    <input type="date" class="form-control" name="fecha" value="{{ $valor('fecha') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Sucursal</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}" @selected($valor('id_sucursal') == $s->id_sucursal)>{{ $s->suc_des }}</option>
                        @endforeach
                    </select>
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
            <h3 class="box-title">Piezas presupuestadas</h3>
            <div class="pull-right">
                <button type="button" id="traer-diagnostico" class="btn btn-default btn-sm">
                    <i class="fa fa-download"></i> Traer piezas del diagnostico
                </button>
                <button type="button" id="agregar-fila" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Agregar pieza
                </button>
            </div>
        </div>
        <div class="box-body no-padding">
            @if ($piezas->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    No hay piezas cargadas en el catalogo (tabla <code>piezas</code>); no es posible detallar el presupuesto.
                </div>
            @endif
            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:45%">Pieza</th>
                            <th style="width:25%">Gravedad del dano</th>
                            <th style="width:20%" class="text-right">Precio</th>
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
                            <td data-title="Precio" class="text-right precio">0</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Total estimado</th>
                            <th class="text-right" id="total">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div id="sin-detalles" class="alert alert-info flat" style="margin:15px; {{ count($filas) ? 'display:none' : '' }}">
                <span class="glyphicon glyphicon-info-sign"></span> Agregue al menos una pieza al presupuesto.
            </div>
            <p class="help-block" style="margin:0 15px 15px;">
                El total es informativo: se recalcula en el servidor a partir de <code>piezas.pie_precio</code> y la tabla
                <code>presupuesto</code> no lo almacena.
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('presupuesto.index') }}" class="btn btn-default">Cancelar</a>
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
    var total = document.getElementById('total');
    var indice = {{ count($filas) }};

    var opcionesPiezas = @json($piezas->map(fn ($p) => ['id' => $p->id_piezas, 'texto' => $p->pie_descripcion])->values());
    var opcionesDamage = @json($damages->map(fn ($d) => ['id' => $d->id_damage, 'texto' => $d->dama_des])->values());
    var precios = @json($precios);
    var piezasPorDiagnostico = @json($piezasPorDiagnostico);

    function select(nombre, opciones, clase, seleccionado) {
        var html = '<select class="form-control ' + (clase || '') + '" name="' + nombre + '" required>';
        opciones.forEach(function (o) {
            html += '<option value="' + o.id + '"' + (String(o.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(o.texto) + '</option>';
        });
        return html + '</select>';
    }

    function miles(n) {
        return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function recalcular() {
        var suma = 0;
        Array.prototype.forEach.call(cuerpo.rows, function (fila) {
            var pieza = fila.querySelector('.pieza');
            var celda = fila.querySelector('.precio');
            var precio = pieza ? parseInt(precios[pieza.value] || 0, 10) : 0;
            if (celda) {
                celda.textContent = miles(precio);
            }
            suma += precio;
        });
        total.textContent = miles(suma);
        aviso.style.display = cuerpo.rows.length ? 'none' : '';
    }

    function agregar(idPieza, idDamage) {
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Pieza">' + select('detalles[' + indice + '][id_piezas]', opcionesPiezas, 'pieza', idPieza) + '</td>' +
            '<td data-title="Gravedad">' + select('detalles[' + indice + '][id_damage]', opcionesDamage, '', idDamage) + '</td>' +
            '<td data-title="Precio" class="text-right precio">0</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button></td>';
        cuerpo.appendChild(fila);
        indice++;
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!opcionesPiezas.length) {
            alert('No hay piezas en el catalogo.');
            return;
        }
        agregar(null, null);
        recalcular();
    });

    document.getElementById('traer-diagnostico').addEventListener('click', function () {
        var id = document.getElementById('id_diagnostico').value;
        var origen = piezasPorDiagnostico[id] || [];
        if (!id) {
            alert('Seleccione primero un diagnostico.');
            return;
        }
        if (!origen.length) {
            alert('El diagnostico Nro. ' + id + ' no tiene piezas cargadas.');
            return;
        }
        var existentes = Array.prototype.map.call(cuerpo.querySelectorAll('.pieza'), function (s) { return String(s.value); });
        origen.forEach(function (fila) {
            if (existentes.indexOf(String(fila.id_piezas)) === -1) {
                agregar(fila.id_piezas, fila.id_damage);
            }
        });
        recalcular();
    });

    document.getElementById('id_diagnostico').addEventListener('change', function () {
        var opcion = this.options[this.selectedIndex];
        var cliente = opcion ? opcion.getAttribute('data-cliente') : '';
        if (cliente) {
            document.getElementById('id_cliente').value = cliente;
        }
    });

    cuerpo.addEventListener('click', function (evento) {
        var boton = evento.target.closest('.quitar-fila');
        if (!boton) {
            return;
        }
        boton.closest('tr').remove();
        recalcular();
    });

    cuerpo.addEventListener('change', recalcular);

    recalcular();
})();
</script>
@endpush

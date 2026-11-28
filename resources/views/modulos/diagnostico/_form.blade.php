@php
    $esEdicion = (bool) $diagnostico->id_diagnostico;
    $valor = fn ($campo, $defecto = null) => old($campo, $diagnostico->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
    $hora = substr((string) $valor('hora', ''), 0, 5);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar diagnostico Nro. '.$diagnostico->id_diagnostico : 'Registrar diagnostico' }}</h3>
        <a href="{{ route('diagnostico.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('diagnostico.update', $diagnostico->id_diagnostico) : route('diagnostico.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Recepcion</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_recepcion" required>
                        <option value="">-- Seleccione la recepcion a diagnosticar --</option>
                        @foreach ($recepciones as $r)
                            <option value="{{ $r->id_recepcion }}" @selected($valor('id_recepcion') == $r->id_recepcion)>
                                Nro. {{ $r->id_recepcion }} —
                                {{ \Illuminate\Support\Carbon::parse($r->fecha)->format('d/m/Y') }} —
                                {{ trim(($r->cliente->cli_nombre ?? '').' '.($r->cliente->cli_apellido ?? '')) }}
                                ({{ $r->vehiculo->veh_chapa ?? 's/chapa' }})
                            </option>
                        @endforeach
                    </select>
                    <p class="help-block">Al registrar, la recepcion seleccionada pasa a estado PROCESADO.</p>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Fecha</label>
                <div class="col-sm-4">
                    <input type="date" class="form-control" name="fecha" value="{{ $valor('fecha') }}" required>
                </div>
                <label class="col-sm-2 control-label">Hora</label>
                <div class="col-sm-4">
                    <input type="time" class="form-control" name="hora" value="{{ $hora }}" required>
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
            <h3 class="box-title">Piezas diagnosticadas</h3>
            <button type="button" id="agregar-fila" class="btn btn-success btn-sm pull-right">
                <i class="fa fa-plus"></i> Agregar pieza
            </button>
        </div>
        <div class="box-body no-padding">
            @if ($piezas->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    No hay piezas cargadas en el catalogo (tabla <code>piezas</code>); no es posible detallar el diagnostico.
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
                                <select class="form-control" name="detalles[{{ $i }}][id_piezas]" required>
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
                <span class="glyphicon glyphicon-info-sign"></span> Agregue al menos una pieza al diagnostico.
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('diagnostico.index') }}" class="btn btn-default">Cancelar</a>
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

    function select(nombre, opciones) {
        var html = '<select class="form-control" name="' + nombre + '" required>';
        opciones.forEach(function (o) {
            html += '<option value="' + o.id + '">' + zeusEsc(o.texto) + '</option>';
        });
        return html + '</select>';
    }

    function refrescarAviso() {
        aviso.style.display = cuerpo.rows.length ? 'none' : '';
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!opcionesPiezas.length) {
            alert('No hay piezas en el catalogo.');
            return;
        }
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Pieza">' + select('detalles[' + indice + '][id_piezas]', opcionesPiezas) + '</td>' +
            '<td data-title="Gravedad">' + select('detalles[' + indice + '][id_damage]', opcionesDamage) + '</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button></td>';
        cuerpo.appendChild(fila);
        indice++;
        refrescarAviso();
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

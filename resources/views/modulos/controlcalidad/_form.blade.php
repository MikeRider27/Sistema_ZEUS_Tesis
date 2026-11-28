@php
    $esEdicion = (bool) $control->id_ccalidad;
    $valor = fn ($campo, $defecto = null) => old($campo, $control->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar control de calidad Nro. '.$control->id_ccalidad : 'Registrar control de calidad' }}</h3>
        <a href="{{ route('controlcalidad.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('controlcalidad.update', $control->id_ccalidad) : route('controlcalidad.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Trabajo realizado</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_trabreal" required>
                        <option value="">-- Seleccione el trabajo a controlar --</option>
                        @foreach ($trabajos as $t)
                            <option value="{{ $t->id_trabreal }}" @selected($valor('id_trabreal') == $t->id_trabreal)>
                                Nro. {{ $t->id_trabreal }} —
                                Orden {{ $t->id_ordtrab }} —
                                {{ $t->ordenTrabajo->vehiculo->veh_chapa ?? 's/chapa' }} —
                                {{ \Illuminate\Support\Str::limit($t->observacion, 40) }}
                                — {{ $t->estado->est_des ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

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
            <h3 class="box-title">Checklist de etapas</h3>
            <button type="button" id="agregar-fila" class="btn btn-success btn-sm pull-right">
                <i class="fa fa-plus"></i> Agregar etapa
            </button>
        </div>
        <div class="box-body no-padding">
            @if ($etapas->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-warning-sign"></span>
                    La tabla de referencia <code>etapas</code> esta vacia en la base de datos, por lo que no hay etapas
                    para controlar. El control se puede registrar igual (sin detalle) y completarse cuando se carguen
                    las etapas.
                </div>
            @endif
            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:65%">Etapa</th>
                            <th style="width:25%" class="text-center">¿Paso el control?</th>
                            <th style="width:10%" class="text-center">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="detalles">
                        @foreach ($filas as $i => $fila)
                        <tr>
                            <td data-title="Etapa">
                                <select class="form-control" name="detalles[{{ $i }}][id_etapa]" required>
                                    @foreach ($etapas as $e)
                                        <option value="{{ $e->id_etapa }}" @selected(($fila['id_etapa'] ?? null) == $e->id_etapa)>{{ $e->eta_des }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td data-title="Paso" class="text-center">
                                <input type="hidden" name="detalles[{{ $i }}][paso_control]" value="0">
                                <input type="checkbox" name="detalles[{{ $i }}][paso_control]" value="1"
                                       @checked(filter_var($fila['paso_control'] ?? false, FILTER_VALIDATE_BOOLEAN))>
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
                <span class="glyphicon glyphicon-info-sign"></span> Sin etapas controladas.
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('controlcalidad.index') }}" class="btn btn-default">Cancelar</a>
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

    var opcionesEtapas = @json($etapas->map(fn ($e) => ['id' => $e->id_etapa, 'texto' => $e->eta_des])->values());

    function refrescarAviso() {
        aviso.style.display = cuerpo.rows.length ? 'none' : '';
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!opcionesEtapas.length) {
            alert('No hay etapas cargadas en la tabla "etapas".');
            return;
        }
        var opciones = '';
        opcionesEtapas.forEach(function (o) {
            opciones += '<option value="' + o.id + '">' + zeusEsc(o.texto) + '</option>';
        });

        var fila = document.createElement('tr');
        // El hidden en 0 garantiza que una etapa no tildada viaje igual como false.
        fila.innerHTML =
            '<td data-title="Etapa"><select class="form-control" name="detalles[' + indice + '][id_etapa]" required>' + opciones + '</select></td>' +
            '<td data-title="Paso" class="text-center">' +
                '<input type="hidden" name="detalles[' + indice + '][paso_control]" value="0">' +
                '<input type="checkbox" name="detalles[' + indice + '][paso_control]" value="1">' +
            '</td>' +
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

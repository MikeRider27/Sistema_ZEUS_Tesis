@php
    $esEdicion = (bool) $gestion->id_gmaterial;
    $valor = fn ($campo, $defecto = null) => old($campo, $gestion->{$campo} ?? $defecto);
    $filas = old('detalles', $detalles);
    $fechaHora = str_replace(' ', 'T', substr((string) $valor('fecha_hora', ''), 0, 16));
    // Se precalcula aca (y no dentro de @json) porque el compilador de Blade no
    // admite un argumento de directiva repartido en varias lineas.
    $existenciasJs = $existencias->map(fn ($x) => [
        'material' => (int) $x->id_material,
        'deposito' => (int) $x->id_deposito,
        'disponible' => (int) $x->cantidad,
        'texto' => $x->descripcion.' ('.$x->depo_des.')',
    ])->values();
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">{{ $esEdicion ? 'Editar gestion de materiales Nro. '.$gestion->id_gmaterial : 'Registrar gestion de materiales' }}</h3>
        <a href="{{ route('gestionmateriales.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $esEdicion ? route('gestionmateriales.update', $gestion->id_gmaterial) : route('gestionmateriales.store') }}" class="form-horizontal">
        @csrf
        @if ($esEdicion) @method('PUT') @endif

        <div class="box-body">
            <div class="form-group">
                <label class="col-sm-2 control-label">Orden de trabajo</label>
                <div class="col-sm-10">
                    <select class="form-control" name="id_ordtrab" id="id_ordtrab" required>
                        <option value="">-- Seleccione la orden de trabajo --</option>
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
                <label class="col-sm-2 control-label">Recepcion</label>
                <div class="col-sm-4">
                    <input type="number" class="form-control" name="id_recepcion" id="id_recepcion" value="{{ $valor('id_recepcion') }}" required readonly>
                    <p class="help-block">Se deduce de la orden de trabajo seleccionada.</p>
                </div>
                <label class="col-sm-2 control-label">Fecha / hora</label>
                <div class="col-sm-4">
                    <input type="datetime-local" class="form-control" name="fecha_hora" value="{{ $fechaHora }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Funcionario</label>
                <div class="col-sm-4">
                    <select class="form-control" name="id_funcionario" required>
                        <option value="">-- Seleccione --</option>
                        @foreach ($funcionarios as $f)
                            <option value="{{ $f->id_funcionario }}" @selected($valor('id_funcionario') == $f->id_funcionario)>{{ $f->fun_nombre }} {{ $f->fun_apellido }}</option>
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
            <h3 class="box-title">Materiales entregados</h3>
            <button type="button" id="agregar-fila" class="btn btn-success btn-sm pull-right">
                <i class="fa fa-plus"></i> Agregar material
            </button>
        </div>
        <div class="box-body no-padding">
            @if ($existencias->isEmpty())
                <div class="alert alert-warning flat" style="margin:15px;">
                    No hay existencias cargadas (tabla <code>stock</code> vacia). El detalle de esta gestion referencia
                    <code>stock(id_material, id_deposito)</code> por clave foranea, de modo que primero debe existir stock.
                </div>
            @endif
            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:60%">Material / deposito</th>
                            <th style="width:20%">Disponible</th>
                            <th style="width:12%">Cantidad</th>
                            <th style="width:8%" class="text-center">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="detalles">
                        @foreach ($filas as $i => $fila)
                        @php
                            $clave = ($fila['id_material'] ?? '').'-'.($fila['id_deposito'] ?? '');
                            $existencia = $existencias->first(fn ($x) => $x->id_material.'-'.$x->id_deposito === $clave);
                        @endphp
                        <tr>
                            <td data-title="Material">
                                <select class="form-control existencia" required>
                                    @foreach ($existencias as $x)
                                        <option value="{{ $x->id_material }}-{{ $x->id_deposito }}"
                                                data-material="{{ $x->id_material }}"
                                                data-deposito="{{ $x->id_deposito }}"
                                                data-disponible="{{ (int) $x->cantidad }}"
                                                @selected($x->id_material.'-'.$x->id_deposito === $clave)>
                                            {{ $x->descripcion }} ({{ $x->depo_des }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="detalles[{{ $i }}][id_material]" class="id-material" value="{{ $fila['id_material'] ?? '' }}">
                                <input type="hidden" name="detalles[{{ $i }}][id_deposito]" class="id-deposito" value="{{ $fila['id_deposito'] ?? '' }}">
                            </td>
                            <td data-title="Disponible" class="disponible">{{ $existencia ? (int) $existencia->cantidad : 0 }}</td>
                            <td data-title="Cantidad">
                                <input type="number" min="1" class="form-control" name="detalles[{{ $i }}][cantidad]" value="{{ $fila['cantidad'] ?? 1 }}" required>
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
                <span class="glyphicon glyphicon-info-sign"></span> Agregue al menos un material a entregar.
            </div>
            <p class="help-block" style="margin:0 15px 15px;">
                Al guardar se descuenta el stock; al anular el documento se reintegra. En la edicion se devuelve el detalle
                anterior y se descuenta el nuevo, todo en la misma transaccion.
                @if ($esEdicion)
                    La columna "Disponible" no incluye lo ya entregado por este documento.
                @endif
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('gestionmateriales.index') }}" class="btn btn-default">Cancelar</a>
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

    var existencias = @json($existenciasJs);
    var recepcionPorOrden = @json($recepcionPorOrden);

    function refrescarAviso() {
        aviso.style.display = cuerpo.rows.length ? 'none' : '';
    }

    // El select maneja el par material+deposito; los campos que viajan al
    // servidor son los dos hidden, para que el detalle case con la FK compuesta
    // contra stock(id_material, id_deposito).
    function sincronizar(select) {
        var fila = select.closest('tr');
        var opcion = select.options[select.selectedIndex];
        if (!opcion) {
            return;
        }
        fila.querySelector('.id-material').value = opcion.getAttribute('data-material');
        fila.querySelector('.id-deposito').value = opcion.getAttribute('data-deposito');
        fila.querySelector('.disponible').textContent = opcion.getAttribute('data-disponible');
    }

    document.getElementById('agregar-fila').addEventListener('click', function () {
        if (!existencias.length) {
            alert('No hay existencias registradas en stock.');
            return;
        }
        var opciones = '';
        existencias.forEach(function (x) {
            opciones += '<option value="' + x.material + '-' + x.deposito + '"'
                + ' data-material="' + x.material + '"'
                + ' data-deposito="' + x.deposito + '"'
                + ' data-disponible="' + x.disponible + '">' + zeusEsc(x.texto) + '</option>';
        });

        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Material">' +
                '<select class="form-control existencia" required>' + opciones + '</select>' +
                '<input type="hidden" name="detalles[' + indice + '][id_material]" class="id-material">' +
                '<input type="hidden" name="detalles[' + indice + '][id_deposito]" class="id-deposito">' +
            '</td>' +
            '<td data-title="Disponible" class="disponible">0</td>' +
            '<td data-title="Cantidad"><input type="number" min="1" value="1" class="form-control" name="detalles[' + indice + '][cantidad]" required></td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger quitar-fila"><i class="fa fa-trash"></i></button></td>';
        cuerpo.appendChild(fila);
        sincronizar(fila.querySelector('.existencia'));
        indice++;
        refrescarAviso();
    });

    cuerpo.addEventListener('change', function (evento) {
        if (evento.target.classList.contains('existencia')) {
            sincronizar(evento.target);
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

    document.getElementById('id_ordtrab').addEventListener('change', function () {
        var recepcion = recepcionPorOrden[this.value];
        document.getElementById('id_recepcion').value = recepcion || '';
    });

    Array.prototype.forEach.call(cuerpo.querySelectorAll('.existencia'), sincronizar);
    refrescarAviso();
})();
</script>
@endpush

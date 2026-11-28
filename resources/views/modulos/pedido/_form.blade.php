@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar pedido Nro. '.$pedido->id_pedido : 'Registrar pedido' }}</h3>
        <a href="{{ route('pedido.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $editando ? route('pedido.update', $pedido) : route('pedido.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha" required
                           value="{{ old('fecha', $editando ? \Illuminate\Support\Carbon::parse($pedido->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Sucursal</label>
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}"
                                @selected((int) old('id_sucursal', $editando ? $pedido->id_sucursal : auth()->user()->id_sucursal) === $s->id_sucursal)>
                                {{ $s->suc_des }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Funcionario</label>
                    <input type="text" class="form-control" readonly value="{{ auth()->user()->usu_nick }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Estado</label>
                    <input type="text" class="form-control" readonly
                           value="{{ $editando ? ($pedido->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 form-group">
                    <label>Observación</label>
                    <input type="text" class="form-control" name="observacion" maxlength="255"
                           value="{{ old('observacion', $editando ? $pedido->observacion : '') }}">
                </div>
            </div>

            <hr>
            <h4>
                Detalle del pedido
                <button type="button" class="btn btn-info btn-sm pull-right" id="btn-agregar">
                    <i class="fa fa-plus"></i> Agregar ítem
                </button>
            </h4>

            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:45%">Material</th>
                            <th style="width:15%">Cantidad</th>
                            <th style="width:17%" class="text-right">Precio ref.</th>
                            <th style="width:17%" class="text-right">Subtotal ref.</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody id="detalles-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total referencial</th>
                            <th class="text-right" id="total-ref">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="text-muted">
                <small>
                    El pedido no almacena importes: los precios mostrados son los de la ficha del
                    material y sirven sólo como referencia para el solicitante.
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('pedido.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right">
                <i class="fa fa-floppy-o"></i> {{ $editando ? 'Actualizar' : 'Registrar' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function () {
    var MATERIALES = @json($materiales);
    var INICIALES = @json($detallesIniciales);
    var cuerpo = document.getElementById('detalles-body');
    var indice = 0;

    function opciones(seleccionado) {
        return MATERIALES.map(function (m) {
            return '<option value="' + m.id + '" data-precio="' + m.precio + '"' +
                (String(m.id) === String(seleccionado) ? ' selected' : '') + '>' +
                zeusEsc(m.descripcion) + ' (' + zeusEsc(m.impuesto) + ')</option>';
        }).join('');
    }

    function formato(n) {
        return new Intl.NumberFormat('es-PY').format(n);
    }

    function recalcular() {
        var total = 0;
        cuerpo.querySelectorAll('tr').forEach(function (fila) {
            var sel = fila.querySelector('select');
            var cant = parseInt(fila.querySelector('input[data-rol="cantidad"]').value, 10) || 0;
            var precio = parseInt(sel.options[sel.selectedIndex].dataset.precio, 10) || 0;
            var subtotal = precio * cant;
            fila.querySelector('[data-rol="precio"]').textContent = formato(precio);
            fila.querySelector('[data-rol="subtotal"]').textContent = formato(subtotal);
            total += subtotal;
        });
        document.getElementById('total-ref').textContent = formato(total);
    }

    function agregarFila(datos) {
        datos = datos || {};
        var i = indice++;
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Material"><select class="form-control input-sm" name="detalles[' + i + '][id_material]" required>' +
                opciones(datos.id_material) + '</select></td>' +
            '<td data-title="Cantidad"><input type="number" min="1" step="1" required data-rol="cantidad" ' +
                'class="form-control input-sm" name="detalles[' + i + '][cantidad]" value="' + (datos.cantidad || 1) + '"></td>' +
            '<td data-title="Precio ref." class="text-right" data-rol="precio">0</td>' +
            '<td data-title="Subtotal ref." class="text-right" data-rol="subtotal">0</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger" data-rol="quitar">' +
                '<span class="glyphicon glyphicon-trash"></span></button></td>';
        cuerpo.appendChild(fila);
        fila.querySelector('select').addEventListener('change', recalcular);
        fila.querySelector('input[data-rol="cantidad"]').addEventListener('input', recalcular);
        fila.querySelector('[data-rol="quitar"]').addEventListener('click', function () {
            fila.remove();
            recalcular();
        });
        recalcular();
    }

    document.getElementById('btn-agregar').addEventListener('click', function () { agregarFila(); });

    if (INICIALES && INICIALES.length) {
        INICIALES.forEach(agregarFila);
    } else {
        agregarFila();
    }
})();
</script>
@endpush

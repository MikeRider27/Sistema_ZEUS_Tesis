@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar orden de compra Nro. '.$ordencompra->id_ord_compra : 'Registrar orden de compra' }}</h3>
        <a href="{{ route('ordencompra.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $editando ? route('ordencompra.update', $ordencompra) : route('ordencompra.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha" required
                           value="{{ old('fecha', $editando ? \Illuminate\Support\Carbon::parse($ordencompra->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Sucursal</label>
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}"
                                @selected((int) old('id_sucursal', $editando ? $ordencompra->id_sucursal : auth()->user()->id_sucursal) === $s->id_sucursal)>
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
                           value="{{ $editando ? ($ordencompra->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Proveedor</label>
                    <select class="form-control" name="id_proveedor" required>
                        @foreach ($proveedores as $p)
                            <option value="{{ $p->id_proveedor }}"
                                @selected((int) old('id_proveedor', $editando ? $ordencompra->id_proveedor : 0) === $p->id_proveedor)>
                                {{ $p->prov_razon_social }} ({{ $p->prov_ruc }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Pedido</label>
                    <div class="input-group">
                        <select class="form-control" name="id_pedido" id="id-pedido" required>
                            @forelse ($pedidos as $p)
                                <option value="{{ $p->id_pedido }}"
                                    @selected((int) old('id_pedido', $editando ? $ordencompra->id_pedido : 0) === $p->id_pedido)>
                                    Nro. {{ $p->id_pedido }} &mdash; {{ $p->observacion }}
                                </option>
                            @empty
                                <option value="">No hay pedidos pendientes...</option>
                            @endforelse
                        </select>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default" id="btn-traer-pedido" title="Cargar los materiales del pedido seleccionado">
                                <i class="fa fa-download"></i> Traer líneas
                            </button>
                        </span>
                    </div>
                </div>
            </div>

            <hr>
            <h4>
                Detalle de la orden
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
                    La orden de compra no almacena importes; los importes se registran recién en la
                    factura de compra. Los precios mostrados son los de la ficha del material.
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('ordencompra.index') }}" class="btn btn-default">Cancelar</a>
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
    var LINEAS_PEDIDO = @json($lineasPedido);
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

    document.getElementById('btn-traer-pedido').addEventListener('click', function () {
        var id = document.getElementById('id-pedido').value;
        var lineas = LINEAS_PEDIDO[id] || [];
        if (!lineas.length) {
            alert('El pedido seleccionado no tiene materiales cargados.');
            return;
        }
        if (cuerpo.children.length && !confirm('Se reemplazarán las líneas cargadas. ¿Continuar?')) {
            return;
        }
        cuerpo.innerHTML = '';
        lineas.forEach(agregarFila);
    });

    if (INICIALES && INICIALES.length) {
        INICIALES.forEach(agregarFila);
    } else {
        agregarFila();
    }
})();
</script>
@endpush

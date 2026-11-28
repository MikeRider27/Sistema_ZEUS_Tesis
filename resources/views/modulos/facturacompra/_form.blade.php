@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
    $f = $editando ? $facturacompra : null;
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar factura de compra Nro. '.$f->nrofactura : 'Registrar factura de compra' }}</h3>
        <a href="{{ route('facturacompra.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $editando ? route('facturacompra.update', $f) : route('facturacompra.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Nro. de factura</label>
                    <input type="text" class="form-control" name="nrofactura" required maxlength="30"
                           placeholder="001-001-0000001" value="{{ old('nrofactura', $f->nrofactura ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Timbrado del proveedor</label>
                    <input type="text" class="form-control" name="timbprov" required maxlength="30"
                           value="{{ old('timbprov', $f->timbprov ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha" id="fecha" required
                           value="{{ old('fecha', $f ? \Illuminate\Support\Carbon::parse($f->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Sucursal</label>
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}"
                                @selected((int) old('id_sucursal', $f->id_sucursal ?? auth()->user()->id_sucursal) === $s->id_sucursal)>
                                {{ $s->suc_des }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Proveedor</label>
                    <select class="form-control" name="id_proveedor" required>
                        @foreach ($proveedores as $p)
                            <option value="{{ $p->id_proveedor }}"
                                @selected((int) old('id_proveedor', $f->id_proveedor ?? 0) === $p->id_proveedor)>
                                {{ $p->prov_razon_social }} ({{ $p->prov_ruc }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5 form-group">
                    <label>Orden de compra</label>
                    <div class="input-group">
                        <select class="form-control" name="id_ord_compra" id="id-orden" required>
                            @forelse ($ordenes as $o)
                                <option value="{{ $o->id_ord_compra }}"
                                    @selected((int) old('id_ord_compra', $f->id_ord_compra ?? 0) === $o->id_ord_compra)>
                                    Nro. {{ $o->id_ord_compra }} &mdash; {{ $o->proveedor->prov_razon_social ?? '' }}
                                </option>
                            @empty
                                <option value="">No hay órdenes de compra vigentes...</option>
                            @endforelse
                        </select>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default" id="btn-traer-orden" title="Cargar los materiales de la orden seleccionada">
                                <i class="fa fa-download"></i> Traer líneas
                            </button>
                        </span>
                    </div>
                </div>
                <div class="col-md-3 form-group">
                    <label>Estado</label>
                    <input type="text" class="form-control" readonly
                           value="{{ $editando ? ($f->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Condición</label>
                    <select class="form-control" name="tipo" id="tipo" required>
                        @foreach (['Contado', 'Credito'] as $t)
                            <option value="{{ $t }}" @selected(old('tipo', $f->tipo ?? 'Contado') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group credito">
                    <label>Cantidad de cuotas</label>
                    <input type="number" min="1" max="60" class="form-control" name="cantcuota"
                           value="{{ old('cantcuota', $f->cantcuota ?? 1) }}">
                </div>
                <div class="col-md-3 form-group credito">
                    <label>Intervalo (días)</label>
                    <input type="text" class="form-control" name="intervalo" maxlength="10"
                           value="{{ old('intervalo', $f->intervalo ?? '30') }}">
                </div>
                <div class="col-md-3 form-group credito">
                    <label>Vencimiento</label>
                    <input type="date" class="form-control" name="vencimiento"
                           value="{{ old('vencimiento', $f ? \Illuminate\Support\Carbon::parse($f->vencimiento)->format('Y-m-d') : '') }}">
                </div>
            </div>

            <hr>
            <h4>
                Detalle de la factura
                <button type="button" class="btn btn-info btn-sm pull-right" id="btn-agregar">
                    <i class="fa fa-plus"></i> Agregar ítem
                </button>
            </h4>

            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:40%">Material</th>
                            <th style="width:12%">Cantidad</th>
                            <th style="width:12%">Impuesto</th>
                            <th style="width:15%" class="text-right">Precio unit.</th>
                            <th style="width:15%" class="text-right">Subtotal</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody id="detalles-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Gravado 10% / IVA</th>
                            <th class="text-right"><span id="grav10">0</span> / <span id="iva10">0</span></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-right">Gravado 5% / IVA</th>
                            <th class="text-right"><span id="grav5">0</span> / <span id="iva5">0</span></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-right">Exentas</th>
                            <th class="text-right" id="exentas">0</th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-right">TOTAL</th>
                            <th class="text-right" id="total">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="text-muted">
                <small>
                    Los importes se toman de la ficha del material (precio con IVA incluido) y se
                    recalculan en el servidor al guardar; el detalle impositivo se registra en
                    <code>iva_compra</code>.
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('facturacompra.index') }}" class="btn btn-default">Cancelar</a>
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
    var LINEAS_ORDEN = @json($lineasOrden);
    var cuerpo = document.getElementById('detalles-body');
    var indice = 0;

    function opciones(seleccionado) {
        return MATERIALES.map(function (m) {
            return '<option value="' + m.id + '" data-precio="' + m.precio + '" data-impuesto="' + zeusEsc(m.impuesto) + '"' +
                (String(m.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(m.descripcion) + '</option>';
        }).join('');
    }

    function formato(n) {
        return new Intl.NumberFormat('es-PY', {maximumFractionDigits: 0}).format(Math.round(n));
    }

    function recalcular() {
        var grav10 = 0, grav5 = 0, exentas = 0;

        cuerpo.querySelectorAll('tr').forEach(function (fila) {
            var sel = fila.querySelector('select');
            var opt = sel.options[sel.selectedIndex];
            var cant = parseInt(fila.querySelector('input[data-rol="cantidad"]').value, 10) || 0;
            var precio = parseInt(opt.dataset.precio, 10) || 0;
            var impuesto = opt.dataset.impuesto || '';
            var subtotal = precio * cant;

            fila.querySelector('[data-rol="impuesto"]').textContent = impuesto;
            fila.querySelector('[data-rol="precio"]').textContent = formato(precio);
            fila.querySelector('[data-rol="subtotal"]').textContent = formato(subtotal);

            if (impuesto.indexOf('10') !== -1) { grav10 += subtotal; }
            else if (impuesto.indexOf('5') !== -1) { grav5 += subtotal; }
            else { exentas += subtotal; }
        });

        document.getElementById('grav10').textContent = formato(grav10);
        document.getElementById('iva10').textContent = formato(grav10 / 11);
        document.getElementById('grav5').textContent = formato(grav5);
        document.getElementById('iva5').textContent = formato(grav5 / 21);
        document.getElementById('exentas').textContent = formato(exentas);
        document.getElementById('total').textContent = formato(grav10 + grav5 + exentas);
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
            '<td data-title="Impuesto" data-rol="impuesto"></td>' +
            '<td data-title="Precio unit." class="text-right" data-rol="precio">0</td>' +
            '<td data-title="Subtotal" class="text-right" data-rol="subtotal">0</td>' +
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

    document.getElementById('btn-traer-orden').addEventListener('click', function () {
        var id = document.getElementById('id-orden').value;
        var lineas = LINEAS_ORDEN[id] || [];
        if (!lineas.length) {
            alert('La orden seleccionada no tiene materiales cargados.');
            return;
        }
        if (cuerpo.children.length && !confirm('Se reemplazarán las líneas cargadas. ¿Continuar?')) {
            return;
        }
        cuerpo.innerHTML = '';
        lineas.forEach(agregarFila);
    });

    function alternarCredito() {
        var esCredito = document.getElementById('tipo').value === 'Credito';
        document.querySelectorAll('.credito').forEach(function (bloque) {
            bloque.style.display = esCredito ? '' : 'none';
            bloque.querySelectorAll('input').forEach(function (campo) { campo.required = esCredito; });
        });
    }

    document.getElementById('tipo').addEventListener('change', alternarCredito);
    alternarCredito();

    if (INICIALES && INICIALES.length) {
        INICIALES.forEach(agregarFila);
    } else {
        agregarFila();
    }
})();
</script>
@endpush

@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
    $n = $editando ? $creditocompra : null;
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar nota de crédito Nro. '.$n->numero : 'Registrar nota de crédito de compra' }}</h3>
        <a href="{{ route('creditocompra.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    @if ($facturas->isEmpty())
        <div class="alert alert-warning" style="margin:15px;">
            <span class="glyphicon glyphicon-warning-sign"></span>
            No hay facturas de compra vigentes sobre las cuales emitir una nota de crédito.
        </div>
    @endif

    <form method="POST" action="{{ $editando ? route('creditocompra.update', $n) : route('creditocompra.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-2 form-group">
                    <label>Nro. de nota</label>
                    <input type="number" min="1" class="form-control" name="numero" required
                           value="{{ old('numero', $n->numero ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha" required
                           value="{{ old('fecha', $n ? \Illuminate\Support\Carbon::parse($n->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Sucursal</label>
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}"
                                @selected((int) old('id_sucursal', $n->id_sucursal ?? auth()->user()->id_sucursal) === $s->id_sucursal)>
                                {{ $s->suc_des }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 form-group">
                    <label>Funcionario</label>
                    <input type="text" class="form-control" readonly value="{{ auth()->user()->usu_nick }}">
                </div>
                <div class="col-md-2 form-group">
                    <label>Estado</label>
                    <input type="text" class="form-control" readonly
                           value="{{ $editando ? ($n->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Factura de compra</label>
                    <div class="input-group">
                        <select class="form-control" name="id_compra" id="id-compra" required>
                            @forelse ($facturas as $f)
                                <option value="{{ $f->id_compra }}"
                                    @selected((int) old('id_compra', $n->id_compra ?? 0) === $f->id_compra)>
                                    {{ $f->nrofactura }} &mdash; {{ $f->proveedor->prov_razon_social ?? '' }}
                                </option>
                            @empty
                                <option value="">No hay facturas de compra vigentes...</option>
                            @endforelse
                        </select>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default" id="btn-traer-factura" title="Cargar los materiales de la factura seleccionada">
                                <i class="fa fa-download"></i> Traer líneas
                            </button>
                        </span>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>Motivo</label>
                    <input type="text" class="form-control" name="motivo" required maxlength="255"
                           placeholder="Devolución de mercadería, descuento acordado, etc."
                           value="{{ old('motivo', $n->motivo ?? '') }}">
                </div>
            </div>

            <hr>
            <h4>
                Detalle de la nota
                <button type="button" class="btn btn-info btn-sm pull-right" id="btn-agregar">
                    <i class="fa fa-plus"></i> Agregar ítem
                </button>
            </h4>

            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:36%">Material</th>
                            <th style="width:24%">Depósito</th>
                            <th style="width:14%">Cantidad</th>
                            <th style="width:20%" class="text-right">Importe acreditado</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody id="detalles-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total acreditado</th>
                            <th class="text-right" id="total">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="text-muted">
                <small>
                    Los importes se calculan con el precio de la ficha del material (IVA incluido).
                    La nota registra la cantidad acreditada por depósito pero no mueve saldos de
                    <code>stock</code>; la devolución física se registra con un ajuste de inventario.
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('creditocompra.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right" @disabled($facturas->isEmpty())>
                <i class="fa fa-floppy-o"></i> {{ $editando ? 'Actualizar' : 'Registrar' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function () {
    var MATERIALES = @json($materiales);
    var DEPOSITOS = @json($depositos->map(fn ($d) => ['id' => $d->id_deposito, 'texto' => $d->depo_des.' ('.($d->sucursal->suc_des ?? '').')'])->values());
    var INICIALES = @json($detallesIniciales);
    var LINEAS_FACTURA = @json($lineasFactura);
    var cuerpo = document.getElementById('detalles-body');
    var indice = 0;

    function opcionesMaterial(seleccionado) {
        return MATERIALES.map(function (m) {
            return '<option value="' + m.id + '" data-precio="' + m.precio + '"' +
                (String(m.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(m.descripcion) + '</option>';
        }).join('');
    }

    function opcionesSimples(lista, seleccionado) {
        return lista.map(function (o) {
            return '<option value="' + o.id + '"' +
                (String(o.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(o.texto) + '</option>';
        }).join('');
    }

    function formato(n) {
        return new Intl.NumberFormat('es-PY').format(n);
    }

    function recalcular() {
        var total = 0;
        cuerpo.querySelectorAll('tr').forEach(function (fila) {
            var sel = fila.querySelector('select[data-rol="material"]');
            var cant = parseInt(fila.querySelector('input[data-rol="cantidad"]').value, 10) || 0;
            var precio = parseInt(sel.options[sel.selectedIndex].dataset.precio, 10) || 0;
            fila.querySelector('[data-rol="importe"]').textContent = formato(precio * cant);
            total += precio * cant;
        });
        document.getElementById('total').textContent = formato(total);
    }

    function agregarFila(datos) {
        datos = datos || {};
        var i = indice++;
        var fila = document.createElement('tr');
        fila.innerHTML =
            '<td data-title="Material"><select class="form-control input-sm" data-rol="material" name="detalles[' + i + '][id_material]" required>' +
                opcionesMaterial(datos.id_material) + '</select></td>' +
            '<td data-title="Depósito"><select class="form-control input-sm" name="detalles[' + i + '][id_deposito]" required>' +
                opcionesSimples(DEPOSITOS, datos.id_deposito) + '</select></td>' +
            '<td data-title="Cantidad"><input type="number" min="1" step="1" required data-rol="cantidad" ' +
                'class="form-control input-sm" name="detalles[' + i + '][cantidad]" value="' + (datos.cantidad || 1) + '"></td>' +
            '<td data-title="Importe" class="text-right" data-rol="importe">0</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger" data-rol="quitar">' +
                '<span class="glyphicon glyphicon-trash"></span></button></td>';
        cuerpo.appendChild(fila);
        fila.querySelector('select[data-rol="material"]').addEventListener('change', recalcular);
        fila.querySelector('input[data-rol="cantidad"]').addEventListener('input', recalcular);
        fila.querySelector('[data-rol="quitar"]').addEventListener('click', function () {
            fila.remove();
            recalcular();
        });
        recalcular();
    }

    document.getElementById('btn-agregar').addEventListener('click', function () { agregarFila(); });

    document.getElementById('btn-traer-factura').addEventListener('click', function () {
        var id = document.getElementById('id-compra').value;
        var lineas = LINEAS_FACTURA[id] || [];
        if (!lineas.length) {
            alert('La factura seleccionada no tiene materiales cargados.');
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

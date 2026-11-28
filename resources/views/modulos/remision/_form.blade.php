@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
    $r = $editando ? $remision : null;
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar remisión Nro. '.$r->id_remision : 'Registrar nota de remisión' }}</h3>
        <a href="{{ route('remision.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    <form method="POST" action="{{ $editando ? route('remision.update', $r) : route('remision.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Depósito de origen</label>
                    <select class="form-control" name="id_depositoorigen" required>
                        @foreach ($depositos as $d)
                            <option value="{{ $d->id_deposito }}"
                                @selected((int) old('id_depositoorigen', $r->id_depositoorigen ?? 0) === $d->id_deposito)>
                                {{ $d->depo_des }} ({{ $d->sucursal->suc_des ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Depósito de destino</label>
                    <select class="form-control" name="id_depositodestino" required>
                        @foreach ($depositos as $d)
                            <option value="{{ $d->id_deposito }}"
                                @selected((int) old('id_depositodestino', $r->id_depositodestino ?? 0) === $d->id_deposito)>
                                {{ $d->depo_des }} ({{ $d->sucursal->suc_des ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Fecha de transferencia</label>
                    <input type="date" class="form-control" name="fecha_transferencia" required
                           value="{{ old('fecha_transferencia', $r ? \Illuminate\Support\Carbon::parse($r->fecha_transferencia)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Fecha de recepción</label>
                    <input type="date" class="form-control" name="fecha_recibido" required
                           value="{{ old('fecha_recibido', $r ? \Illuminate\Support\Carbon::parse($r->fecha_recibido)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 form-group">
                    <label>Observación</label>
                    <input type="text" class="form-control" name="observacion" maxlength="255"
                           value="{{ old('observacion', $r->observacion ?? '') }}">
                </div>
                <div class="col-md-2 form-group">
                    <label>Funcionario</label>
                    <input type="text" class="form-control" readonly value="{{ auth()->user()->usu_nick }}">
                </div>
                <div class="col-md-2 form-group">
                    <label>Estado</label>
                    <input type="text" class="form-control" readonly
                           value="{{ $editando ? ($r->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>

            <hr>
            <h4>
                Materiales a transferir
                <button type="button" class="btn btn-info btn-sm pull-right" id="btn-agregar">
                    <i class="fa fa-plus"></i> Agregar ítem
                </button>
            </h4>

            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:50%">Material</th>
                            <th style="width:18%">Cantidad</th>
                            <th style="width:26%" class="text-right">Valor ref.</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody id="detalles-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Valor total referencial</th>
                            <th class="text-right" id="total-ref">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="text-muted">
                <small>
                    La remisión sólo documenta el traslado: no modifica saldos de <code>stock</code>
                    (el sistema original nunca implementó ese movimiento y la tabla
                    <code>detalle_remision</code> no está vinculada al stock).
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('remision.index') }}" class="btn btn-default">Cancelar</a>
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
                (String(m.id) === String(seleccionado) ? ' selected' : '') + '>' + zeusEsc(m.descripcion) + '</option>';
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
            fila.querySelector('[data-rol="valor"]').textContent = formato(precio * cant);
            total += precio * cant;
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
            '<td data-title="Valor ref." class="text-right" data-rol="valor">0</td>' +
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

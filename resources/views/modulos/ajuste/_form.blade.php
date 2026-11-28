@php
    /** @var bool $editando */
    $detallesIniciales = old('detalles', $detalles);
    $a = $editando ? $ajuste : null;
@endphp

<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-clipboard"></i>
        <h3 class="box-title">{{ $editando ? 'Editar ajuste Nro. '.$a->id_ajuste : 'Registrar ajuste de inventario' }}</h3>
        <a href="{{ route('ajuste.index') }}" class="btn btn-primary btn-flat pull-right">
            <span class="fa fa-arrow-left"></span>
        </a>
    </div>

    @if ($motivos->isEmpty())
        <div class="alert alert-warning" style="margin:15px;">
            <span class="glyphicon glyphicon-warning-sign"></span>
            No hay motivos de ajuste cargados en <code>motivo_ajuste</code>; sin ellos no es posible
            registrar el detalle.
        </div>
    @endif

    <form method="POST" action="{{ $editando ? route('ajuste.update', $a) : route('ajuste.store') }}">
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="box-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Fecha</label>
                    <input type="date" class="form-control" name="fecha" required
                           value="{{ old('fecha', $a ? \Illuminate\Support\Carbon::parse($a->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Sucursal</label>
                    <select class="form-control" name="id_sucursal" required>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id_sucursal }}"
                                @selected((int) old('id_sucursal', $a->id_sucursal ?? auth()->user()->id_sucursal) === $s->id_sucursal)>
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
                           value="{{ $editando ? ($a->estado->est_des ?? '') : 'PENDIENTE' }}">
                </div>
            </div>

            <hr>
            <h4>
                Detalle del ajuste
                <button type="button" class="btn btn-info btn-sm pull-right" id="btn-agregar">
                    <i class="fa fa-plus"></i> Agregar ítem
                </button>
            </h4>

            <div id="no-more-tables">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th style="width:32%">Material</th>
                            <th style="width:20%">Depósito</th>
                            <th style="width:14%">Cantidad (±)</th>
                            <th style="width:22%">Motivo</th>
                            <th style="width:12%" class="text-right">Impacto ref.</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody id="detalles-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Unidades netas</th>
                            <th id="neto">0</th>
                            <th class="text-right">Impacto total ref.</th>
                            <th class="text-right" id="total-ref">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="text-muted">
                <small>
                    La cantidad es un <strong>delta con signo</strong>: positiva suma unidades al stock
                    del depósito (sobrantes, inventario inicial) y negativa las descuenta (roturas,
                    faltantes). Al guardar se aplica el movimiento sobre <code>stock</code>; al editar
                    se revierte el movimiento anterior y al anular se revierte por completo.
                </small>
            </p>
        </div>

        <div class="box-footer">
            <a href="{{ route('ajuste.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right" @disabled($motivos->isEmpty())>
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
    var MOTIVOS = @json($motivos->map(fn ($m) => ['id' => $m->id_motivoajuste, 'texto' => $m->motaj_des])->values());
    var INICIALES = @json($detallesIniciales);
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
        var neto = 0, total = 0;
        cuerpo.querySelectorAll('tr').forEach(function (fila) {
            var sel = fila.querySelector('select[data-rol="material"]');
            var cant = parseInt(fila.querySelector('input[data-rol="cantidad"]').value, 10) || 0;
            var precio = parseInt(sel.options[sel.selectedIndex].dataset.precio, 10) || 0;
            fila.querySelector('[data-rol="impacto"]').textContent = formato(precio * cant);
            neto += cant;
            total += precio * cant;
        });
        document.getElementById('neto').textContent = (neto > 0 ? '+' : '') + formato(neto);
        document.getElementById('total-ref').textContent = formato(total);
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
            '<td data-title="Cantidad"><input type="number" step="1" required data-rol="cantidad" ' +
                'class="form-control input-sm" name="detalles[' + i + '][cantidad_ajuste]" value="' + (datos.cantidad_ajuste || 1) + '"></td>' +
            '<td data-title="Motivo"><select class="form-control input-sm" name="detalles[' + i + '][id_motivoajuste]" required>' +
                opcionesSimples(MOTIVOS, datos.id_motivoajuste) + '</select></td>' +
            '<td data-title="Impacto ref." class="text-right" data-rol="impacto">0</td>' +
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

    if (INICIALES && INICIALES.length) {
        INICIALES.forEach(agregarFila);
    } else {
        agregarFila();
    }
})();
</script>
@endpush

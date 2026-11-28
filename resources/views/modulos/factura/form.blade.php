@extends('layouts.app')

@section('title', $accion === 'crear' ? 'Nueva Factura' : 'Editar Factura Nº '.$factura->nro_factura)

@php
    $editar = $accion === 'editar';
    $piezasJs = $piezas->map(fn ($p) => [
        'id' => (int) $p->id_piezas,
        'descripcion' => $p->pie_descripcion,
        'precio' => (int) $p->pie_precio,
        'impuesto' => $p->impuesto->imp_des ?? 'Exenta',
    ])->values();

    $lineasIniciales = old('detalles', $detalles->map(fn ($d) => [
        'id_piezas' => (int) $d->id_piezas,
        'cantidad' => (int) $d->cantidad,
    ])->values()->all());
@endphp

@section('content')
<form action="{{ $editar ? route('factura.update', $factura) : route('factura.store') }}" method="POST">
    @csrf
    @if ($editar) @method('PUT') @endif

    <div class="box box-primary">
        <div class="box-header">
            <i class="fa fa-file-text-o"></i>
            <h3 class="box-title">{{ $editar ? 'Editar factura Nº '.$factura->nro_factura : 'Nueva factura' }}</h3>
            <a href="{{ route('factura.index') }}" class="btn btn-default pull-right">Volver</a>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" class="form-control" name="fecha" value="{{ old('fecha', \Illuminate\Support\Carbon::parse($factura->fecha ?? now())->toDateString()) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Cliente</label>
                        <select class="form-control" name="id_cliente" required>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}" @selected(old('id_cliente', $factura->id_cliente) == $cliente->id_cliente)>
                                    {{ trim($cliente->cli_nombre.' '.$cliente->cli_apellido) }} ({{ $cliente->cli_ci }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Presupuesto</label>
                        <select class="form-control" name="id_presupuesto" required>
                            @foreach ($presupuestos as $presupuesto)
                                <option value="{{ $presupuesto->id_presupuesto }}" @selected(old('id_presupuesto', $factura->id_presupuesto) == $presupuesto->id_presupuesto)>
                                    Nº {{ $presupuesto->id_presupuesto }} - {{ $presupuesto->fecha }} - {{ trim(($presupuesto->cliente->cli_nombre ?? '').' '.($presupuesto->cliente->cli_apellido ?? '')) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Timbrado</label>
                        @if ($editar)
                            {{-- El timbrado y el numero ya fueron consumidos al emitir: no se reasignan al editar. --}}
                            <input type="hidden" name="id_timbrado" value="{{ $factura->id_timbrado }}">
                            <input type="text" class="form-control" value="{{ $factura->timbrado->tim_numero ?? '' }}" readonly>
                        @else
                            <select class="form-control" name="id_timbrado" required>
                                @foreach ($timbrados as $timbrado)
                                    <option value="{{ $timbrado->id_timbrado }}" @selected(old('id_timbrado') == $timbrado->id_timbrado)>
                                        {{ $timbrado->tim_numero }} (vence {{ $timbrado->tim_fechavecimiento }}, actual {{ $timbrado->tim_actual }}/{{ $timbrado->tim_ultimo }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Condición</label>
                        <select class="form-control" name="tipo" id="tipo" required>
                            @foreach (['Contado', 'Credito'] as $tipo)
                                <option value="{{ $tipo }}" @selected(old('tipo', $factura->tipo) === $tipo)>{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Cuotas</label>
                                <input type="number" min="1" max="60" class="form-control" name="cantcuota" id="cantcuota" value="{{ old('cantcuota', $factura->cantcuota ?? 1) }}" required>
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Intervalo (días)</label>
                                <input type="number" min="0" max="365" class="form-control" name="intervalo" id="intervalo" value="{{ old('intervalo', $factura->intervalo ?? 30) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-list"></i>
            <h3 class="box-title">Detalle</h3>
            <button type="button" id="agregar-linea" class="btn btn-info pull-right"><i class="ion ion-plus"></i> Agregar línea</button>
        </div>
        <div class="box-body no-padding">
            <table class="table table-bordered table-condensed" id="tabla-detalle">
                <thead>
                    <tr>
                        <th style="width:45%">Pieza</th>
                        <th style="width:12%">Impuesto</th>
                        <th style="width:15%" class="text-right">Precio</th>
                        <th style="width:10%">Cantidad</th>
                        <th style="width:15%" class="text-right">Subtotal</th>
                        <th style="width:3%"></th>
                    </tr>
                </thead>
                <tbody id="detalle-body"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Exentas</th>
                        <th class="text-right" id="tot-exenta">0</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-right">IVA 5%</th>
                        <th class="text-right" id="tot-iva5">0</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-right">IVA 10%</th>
                        <th class="text-right" id="tot-iva10">0</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-right">TOTAL</th>
                        <th class="text-right" id="tot-general">0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="box-footer">
            <a href="{{ route('factura.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right">
                <i class="fa fa-floppy-o"></i> {{ $editar ? 'Actualizar' : 'Registrar' }} factura
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var PIEZAS = @json($piezasJs);
        var INICIALES = @json($lineasIniciales);
        var cuerpo = document.getElementById('detalle-body');
        var indice = 0;

        function formatear(valor) {
            var v = Math.round(valor);
            var signo = v < 0 ? '-' : '';
            return signo + String(Math.abs(v)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function tasa(descripcion) {
            var m = /(\d+)\s*%/.exec(descripcion || '');
            return m ? parseInt(m[1], 10) : 0;
        }

        function opciones(seleccion) {
            return PIEZAS.map(function (p) {
                var sel = String(p.id) === String(seleccion) ? ' selected' : '';
                return '<option value="' + p.id + '"' + sel + '>' + zeusEsc(p.descripcion) + '</option>';
            }).join('');
        }

        function agregarLinea(idPieza, cantidad) {
            if (!PIEZAS.length) {
                return;
            }

            var i = indice++;
            var fila = document.createElement('tr');
            fila.innerHTML =
                '<td><select class="form-control input-sm sel-pieza" name="detalles[' + i + '][id_piezas]" required>' + opciones(idPieza) + '</select></td>' +
                '<td class="col-impuesto"></td>' +
                '<td class="text-right col-precio"></td>' +
                '<td><input type="number" min="1" step="1" class="form-control input-sm inp-cantidad" name="detalles[' + i + '][cantidad]" value="' + (cantidad || 1) + '" required></td>' +
                '<td class="text-right col-subtotal"></td>' +
                '<td><button type="button" class="btn btn-xs btn-danger btn-quitar"><i class="fa fa-close"></i></button></td>';

            cuerpo.appendChild(fila);

            fila.querySelector('.sel-pieza').addEventListener('change', recalcular);
            fila.querySelector('.inp-cantidad').addEventListener('input', recalcular);
            fila.querySelector('.btn-quitar').addEventListener('click', function () {
                fila.parentNode.removeChild(fila);
                recalcular();
            });

            recalcular();
        }

        function recalcular() {
            var total = 0, exenta = 0, iva5 = 0, iva10 = 0;

            Array.prototype.forEach.call(cuerpo.querySelectorAll('tr'), function (fila) {
                var id = fila.querySelector('.sel-pieza').value;
                var pieza = PIEZAS.filter(function (p) { return String(p.id) === String(id); })[0];
                if (!pieza) { return; }

                var cantidad = parseInt(fila.querySelector('.inp-cantidad').value || '0', 10);
                if (cantidad < 0 || isNaN(cantidad)) { cantidad = 0; }

                var subtotal = pieza.precio * cantidad;
                total += subtotal;

                var t = tasa(pieza.impuesto);
                if (t === 0) {
                    exenta += subtotal;
                } else if (t === 5) {
                    iva5 += Math.round(subtotal * 5 / 105);
                } else {
                    iva10 += Math.round(subtotal * t / (100 + t));
                }

                fila.querySelector('.col-impuesto').textContent = pieza.impuesto;
                fila.querySelector('.col-precio').textContent = formatear(pieza.precio);
                fila.querySelector('.col-subtotal').textContent = formatear(subtotal);
            });

            document.getElementById('tot-exenta').textContent = formatear(exenta);
            document.getElementById('tot-iva5').textContent = formatear(iva5);
            document.getElementById('tot-iva10').textContent = formatear(iva10);
            document.getElementById('tot-general').textContent = formatear(total);
        }

        function alternarCuotas() {
            var credito = document.getElementById('tipo').value === 'Credito';
            document.getElementById('cantcuota').readOnly = !credito;
            document.getElementById('intervalo').readOnly = !credito;
            if (!credito) {
                document.getElementById('cantcuota').value = 1;
                document.getElementById('intervalo').value = 0;
            }
        }

        document.getElementById('agregar-linea').addEventListener('click', function () { agregarLinea(null, 1); });
        document.getElementById('tipo').addEventListener('change', alternarCuotas);

        if (INICIALES && INICIALES.length) {
            INICIALES.forEach(function (linea) {
                agregarLinea(linea.id_piezas, linea.cantidad);
            });
        } else {
            agregarLinea(null, 1);
        }

        alternarCuotas();
    })();
</script>
@endpush

@extends('layouts.app')

@section('title', $accion === 'crear' ? 'Nuevo Arqueo' : 'Editar Arqueo')

@php
    $editar = $accion === 'editar';
    $previas = old('cantidades', $cantidades);
    $aperturasJs = $aperturas->mapWithKeys(fn ($a) => [
        (int) $a->id_apcica => (int) $a->monto_inicio,
    ]);
@endphp

@section('content')
<form action="{{ $editar ? route('arqueo.update', $arqueo) : route('arqueo.store') }}" method="POST">
    @csrf
    @if ($editar) @method('PUT') @endif

    <div class="box box-primary">
        <div class="box-header">
            <i class="fa fa-calculator"></i>
            <h3 class="box-title">{{ $editar ? 'Editar arqueo' : 'Nuevo arqueo' }}</h3>
            <a href="{{ route('arqueo.index') }}" class="btn btn-default pull-right">Volver</a>
        </div>
        <div class="box-body">
            @if ($aperturas->isEmpty())
                <div class="alert alert-warning">No hay aperturas de caja registradas. Registre primero una apertura.</div>
            @endif
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Apertura de caja</label>
                        <select class="form-control" name="id_apcica" id="sel-apertura" required>
                            @foreach ($aperturas as $apertura)
                                <option value="{{ $apertura->id_apcica }}" @selected(old('id_apcica', $cabecera['id_apcica']) == $apertura->id_apcica)>
                                    Ap. {{ $apertura->id_apcica }} - {{ $apertura->caja->caj_des ?? '' }} ({{ $apertura->fecha_inicio }}){{ (int) $apertura->id_estado === $estadoAbierta ? ' - ABIERTA' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" class="form-control" name="fecha" value="{{ old('fecha', $cabecera['fecha']) }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Forma de pago</label>
                        <select class="form-control" name="id_forma" required>
                            @foreach ($formas as $forma)
                                <option value="{{ $forma->id_forma }}" @selected(old('id_forma', $cabecera['id_forma']) == $forma->id_forma)>{{ $forma->for_nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header"><i class="fa fa-money"></i><h3 class="box-title">Recuento por denominación</h3></div>
        <div class="box-body no-padding">
            @if ($denominaciones->isEmpty())
                <div class="alert alert-warning" style="margin:15px;">No hay denominaciones cargadas en la tabla <code>denominacion</code>.</div>
            @else
            <table class="table table-bordered table-condensed" id="tabla-denominaciones">
                <thead>
                    <tr>
                        <th style="width:45%">Denominación</th>
                        <th style="width:20%" class="text-right">Valor</th>
                        <th style="width:15%">Cantidad</th>
                        <th style="width:20%" class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($denominaciones as $deno)
                    <tr>
                        <td>{{ $deno->nombre }}</td>
                        <td class="text-right">{{ number_format((int) $deno->valor, 0, ',', '.') }}</td>
                        <td>
                            <input type="number" min="0" step="1" class="form-control input-sm inp-cantidad"
                                   name="cantidades[{{ $deno->id_deno }}]"
                                   data-valor="{{ (int) $deno->valor }}"
                                   value="{{ $previas[$deno->id_deno] ?? 0 }}">
                        </td>
                        <td class="text-right col-subtotal">0</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-right">TOTAL CONTADO</th><th class="text-right" id="tot-contado">0</th></tr>
                    <tr><th colspan="3" class="text-right">Monto inicial de la apertura</th><th class="text-right" id="tot-inicial">0</th></tr>
                    <tr><th colspan="3" class="text-right">Diferencia vs. monto inicial</th><th class="text-right" id="tot-diferencia">0</th></tr>
                </tfoot>
            </table>
            @endif
        </div>
        <div class="box-footer">
            <a href="{{ route('arqueo.index') }}" class="btn btn-default">Cancelar</a>
            <button type="submit" class="btn btn-primary pull-right" @disabled($denominaciones->isEmpty() || $aperturas->isEmpty())>
                <i class="fa fa-floppy-o"></i> {{ $editar ? 'Actualizar' : 'Registrar' }} arqueo
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var APERTURAS = @json($aperturasJs);
        var selApertura = document.getElementById('sel-apertura');
        var entradas = document.querySelectorAll('.inp-cantidad');

        if (!entradas.length) {
            return;
        }

        function formatear(valor) {
            var v = Math.round(valor);
            return (v < 0 ? '-' : '') + String(Math.abs(v)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function recalcular() {
            var total = 0;

            Array.prototype.forEach.call(entradas, function (input) {
                var cantidad = parseInt(input.value || '0', 10);
                if (isNaN(cantidad) || cantidad < 0) { cantidad = 0; }
                var subtotal = cantidad * parseInt(input.dataset.valor, 10);
                total += subtotal;
                input.closest('tr').querySelector('.col-subtotal').textContent = formatear(subtotal);
            });

            var inicial = selApertura ? (APERTURAS[selApertura.value] || 0) : 0;
            document.getElementById('tot-contado').textContent = formatear(total);
            document.getElementById('tot-inicial').textContent = formatear(inicial);
            document.getElementById('tot-diferencia').textContent = formatear(total - inicial);
        }

        Array.prototype.forEach.call(entradas, function (input) {
            input.addEventListener('input', recalcular);
        });

        if (selApertura) {
            selApertura.addEventListener('change', recalcular);
        }

        recalcular();
    })();
</script>
@endpush

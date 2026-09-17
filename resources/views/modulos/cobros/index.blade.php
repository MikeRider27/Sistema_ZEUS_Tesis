@extends('layouts.app')

@section('title', 'Cobros')

@php
    $puede = auth()->user();
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-usd"></i>
        <h3 class="box-title">Cobros</h3>
        @if ($puede->puedeAcceder('cobros', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Registrar cobro
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nº, referencia o fecha...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($cobros->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nº</th>
                        <th>Fecha</th>
                        <th>Factura</th>
                        <th>Cliente</th>
                        <th>Vencimiento</th>
                        <th class="text-right">Importe</th>
                        <th>Forma</th>
                        <th>Caja</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cobros as $cobro)
                        @php $cuenta = $cobro->cuentasAcobrar; @endphp
                        <tr>
                            <td data-title="Nº">{{ $cobro->id_cobros }}</td>
                            <td data-title="Fecha">{{ $cobro->fecha }}</td>
                            <td data-title="Factura">{{ $cuenta->factura->nro_factura ?? '' }}</td>
                            <td data-title="Cliente">{{ trim(($cuenta->factura->cliente->cli_nombre ?? '').' '.($cuenta->factura->cliente->cli_apellido ?? '')) }}</td>
                            <td data-title="Vencimiento">{{ $cuenta->vencimiento ?? '' }}</td>
                            <td data-title="Importe" class="text-right">{{ $gs($cuenta->monto ?? 0) }}</td>
                            <td data-title="Forma">{{ $cobro->formapago->for_nombre ?? '' }}</td>
                            <td data-title="Caja">{{ $cobro->aperturacierrecaja->caja->caj_des ?? '' }} (Ap. {{ $cobro->id_apcica }})</td>
                            <td data-title="Referencia">{{ $cobro->referencia }}</td>
                            <td data-title="Estado">
                                <span class="label label-{{ (int) $cobro->id_estado === 0 ? 'danger' : 'success' }}">{{ $cobro->estado->est_des ?? '' }}</span>
                            </td>
                            <td data-title="Acciones" class="text-right">
                                @if ((int) $cobro->id_estado !== 0 && $puede->puedeAcceder('cobros', 'editar'))
                                    <a href="#" class="btn btn-xs btn-primary btn-editar"
                                       data-id="{{ $cobro->id_cobros }}"
                                       data-apcica="{{ $cobro->id_apcica }}"
                                       data-forma="{{ $cobro->id_forma }}"
                                       data-tarjeta="{{ $cobro->id_tarjetas }}"
                                       data-banco="{{ $cobro->id_banco }}"
                                       data-referencia="{{ $cobro->referencia }}"
                                       data-toggle="modal" data-target="#editar" title="Editar">
                                        <span class="glyphicon glyphicon-pencil"></span>
                                    </a>
                                @endif
                                @if ((int) $cobro->id_estado !== 0 && $puede->puedeAcceder('cobros', 'borrar'))
                                    <form action="{{ route('cobros.destroy', $cobro) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular el cobro Nº {{ $cobro->id_cobros }}? La cuota volverá a quedar pendiente.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger" title="Anular"><i class="fa fa-close"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin:15px;">{{ $cobros->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado cobros...
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="registrar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Registrar cobro</strong></h4>
            </div>
            <form action="{{ route('cobros.store') }}" method="POST" class="form-horizontal">
                @csrf
                <div class="box-body">
                    @if ($cuentas->isEmpty())
                        <div class="alert alert-warning">No hay cuotas pendientes de cobro.</div>
                    @endif
                    @if ($aperturas->isEmpty())
                        <div class="alert alert-warning">No hay ninguna caja abierta. Registre primero una apertura de caja.</div>
                    @endif
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Cuota a cobrar</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_ctacobrar" id="registrar-cuenta" required>
                                @foreach ($cuentas as $cuenta)
                                    <option value="{{ $cuenta->id_ctacobrar }}" data-monto="{{ $gs($cuenta->saldo) }}">
                                        Fact. {{ $cuenta->factura->nro_factura ?? '' }} -
                                        {{ trim(($cuenta->factura->cliente->cli_nombre ?? '').' '.($cuenta->factura->cliente->cli_apellido ?? '')) }} -
                                        vto. {{ $cuenta->vencimiento }} - {{ $gs($cuenta->saldo) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Importe</label>
                        <div class="col-sm-8"><input type="text" class="form-control" id="registrar-monto" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Caja abierta</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_apcica" required>
                                @foreach ($aperturas as $apertura)
                                    <option value="{{ $apertura->id_apcica }}">Ap. {{ $apertura->id_apcica }} - {{ $apertura->caja->caj_des ?? '' }} ({{ $apertura->fecha_inicio }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Forma de pago</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_forma" required>
                                @foreach ($formas as $forma)
                                    <option value="{{ $forma->id_forma }}">{{ $forma->for_nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Tarjeta</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_tarjetas" required>
                                @foreach ($tarjetas as $tarjeta)
                                    <option value="{{ $tarjeta->id_tarjetas }}">{{ $tarjeta->tar_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Banco</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_banco" required>
                                @foreach ($bancos as $banco)
                                    <option value="{{ $banco->id_banco }}">{{ $banco->ban_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Referencia</label>
                        <div class="col-sm-8"><input type="text" class="form-control" name="referencia" maxlength="100" placeholder="Nº de cheque / boleta / voucher"></div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right" @disabled($cuentas->isEmpty() || $aperturas->isEmpty())>Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Editar cobro</strong></h4>
            </div>
            <form id="form-editar" action="" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <p class="text-muted" style="padding:0 15px">La cuota cobrada no se modifica: para cambiarla, anule el cobro y registre uno nuevo.</p>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Caja</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_apcica" id="editar-apcica" required>
                                @foreach ($aperturas as $apertura)
                                    <option value="{{ $apertura->id_apcica }}">Ap. {{ $apertura->id_apcica }} - {{ $apertura->caja->caj_des ?? '' }}</option>
                                @endforeach
                                @foreach ($cobros->pluck('aperturacierrecaja')->filter()->unique('id_apcica') as $apertura)
                                    @unless ($aperturas->contains('id_apcica', $apertura->id_apcica))
                                        <option value="{{ $apertura->id_apcica }}">Ap. {{ $apertura->id_apcica }} - {{ $apertura->caja->caj_des ?? '' }} (cerrada)</option>
                                    @endunless
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Forma de pago</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_forma" id="editar-forma" required>
                                @foreach ($formas as $forma)
                                    <option value="{{ $forma->id_forma }}">{{ $forma->for_nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Tarjeta</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_tarjetas" id="editar-tarjeta" required>
                                @foreach ($tarjetas as $tarjeta)
                                    <option value="{{ $tarjeta->id_tarjetas }}">{{ $tarjeta->tar_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Banco</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_banco" id="editar-banco" required>
                                @foreach ($bancos as $banco)
                                    <option value="{{ $banco->id_banco }}">{{ $banco->ban_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Referencia</label>
                        <div class="col-sm-8"><input type="text" class="form-control" name="referencia" id="editar-referencia" maxlength="100"></div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var cuenta = document.getElementById('registrar-cuenta');

        function mostrarMonto() {
            var opcion = cuenta.options[cuenta.selectedIndex];
            document.getElementById('registrar-monto').value = opcion ? (opcion.dataset.monto || '') : '';
        }

        if (cuenta) {
            cuenta.addEventListener('change', mostrarMonto);
            mostrarMonto();
        }

        document.querySelectorAll('.btn-editar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('editar-apcica').value = btn.dataset.apcica;
                document.getElementById('editar-forma').value = btn.dataset.forma;
                document.getElementById('editar-tarjeta').value = btn.dataset.tarjeta;
                document.getElementById('editar-banco').value = btn.dataset.banco;
                document.getElementById('editar-referencia').value = btn.dataset.referencia;
                document.getElementById('form-editar').action = '{{ url('cobros') }}/' + btn.dataset.id;
            });
        });
    })();
</script>
@endpush

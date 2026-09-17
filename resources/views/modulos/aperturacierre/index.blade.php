@extends('layouts.app')

@section('title', 'Apertura / Cierre de Caja')

@php
    $puede = auth()->user();
    $gs = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="fa fa-money"></i>
        <h3 class="box-title">Apertura / Cierre de Caja</h3>
        @if ($puede->puedeAcceder('aperturacierre', 'insertar'))
            <a href="#" data-toggle="modal" data-target="#registrar" class="btn btn-primary pull-right">
                <i class="ion ion-plus"></i> Abrir caja
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <form method="GET" class="form-horizontal" style="margin:15px;">
            <div class="input-group custom-search-form">
                <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar por Nº, monto o fecha...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                </span>
            </div>
        </form>

        @if ($aperturas->isNotEmpty())
        <div id="no-more-tables">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Nº</th>
                        <th>Caja</th>
                        <th>Sucursal</th>
                        <th>Funcionario</th>
                        <th>Inicio</th>
                        <th class="text-right">Monto inicial</th>
                        <th>Cierre</th>
                        <th class="text-right">Esperado</th>
                        <th class="text-right">Contado</th>
                        <th class="text-right">Diferencia</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aperturas as $apertura)
                        @php
                            $esperado = $esperados[$apertura->id_apcica] ?? 0;
                            $abierta = (int) $apertura->id_estado === 4;
                            $diferencia = $apertura->monto_cierre === null ? null : ((int) $apertura->monto_cierre - $esperado);
                        @endphp
                        <tr>
                            <td data-title="Nº">{{ $apertura->id_apcica }}</td>
                            <td data-title="Caja">{{ $apertura->caja->caj_des ?? '' }}</td>
                            <td data-title="Sucursal">{{ $apertura->sucursal->suc_des ?? '' }}</td>
                            <td data-title="Funcionario">{{ $apertura->usuario->usu_nick ?? '' }}</td>
                            <td data-title="Inicio">{{ $apertura->fecha_inicio }} {{ \Illuminate\Support\Str::of((string) $apertura->hora_inicio)->substr(0, 8) }}</td>
                            <td data-title="Monto inicial" class="text-right">{{ $gs($apertura->monto_inicio) }}</td>
                            <td data-title="Cierre">{{ $apertura->fecha_cierre }} {{ \Illuminate\Support\Str::of((string) $apertura->hora_cierre)->substr(0, 8) }}</td>
                            <td data-title="Esperado" class="text-right">{{ $gs($esperado) }}</td>
                            <td data-title="Contado" class="text-right">{{ $apertura->monto_cierre === null ? '-' : $gs($apertura->monto_cierre) }}</td>
                            <td data-title="Diferencia" class="text-right">
                                @if ($diferencia === null)
                                    -
                                @else
                                    <span class="label label-{{ $diferencia === 0 ? 'success' : 'danger' }}">{{ $gs($diferencia) }}</span>
                                @endif
                            </td>
                            <td data-title="Estado">{{ $apertura->estado->est_des ?? '' }}</td>
                            <td data-title="Acciones" class="text-right">
                                @if ($abierta && $puede->puedeAcceder('aperturacierre', 'editar'))
                                    <a href="#" class="btn btn-xs btn-primary btn-cerrar"
                                       data-id="{{ $apertura->id_apcica }}"
                                       data-caja="{{ $apertura->caja->caj_des ?? '' }}"
                                       data-inicio="{{ $gs($apertura->monto_inicio) }}"
                                       data-esperado="{{ $esperado }}"
                                       data-esperado-fmt="{{ $gs($esperado) }}"
                                       data-toggle="modal" data-target="#cerrar" title="Cerrar caja">
                                        <i class="fa fa-lock"></i> Cerrar
                                    </a>
                                @endif
                                @if ((int) $apertura->id_estado !== 0 && $puede->puedeAcceder('aperturacierre', 'borrar'))
                                    <form action="{{ route('aperturacierre.destroy', $apertura) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Anular la apertura Nº {{ $apertura->id_apcica }}?');">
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
        <div style="margin:15px;">{{ $aperturas->links() }}</div>
        @else
        <div class="alert alert-info flat" style="margin:15px;">
            <span class="glyphicon glyphicon-info-sign"></span> No se han registrado aperturas de caja...
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="registrar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Apertura de caja</strong></h4>
            </div>
            <form action="{{ route('aperturacierre.store') }}" method="POST" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Fecha</label>
                        <div class="col-sm-8"><input type="text" class="form-control" value="{{ now()->format('d/m/Y H:i') }}" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Funcionario</label>
                        <div class="col-sm-8"><input type="text" class="form-control" value="{{ $puede->usu_nick }}" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Sucursal</label>
                        <div class="col-sm-8"><input type="text" class="form-control" value="{{ $puede->sucursal->suc_des ?? '' }}" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Caja</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="id_caja" required>
                                @foreach ($cajas as $caja)
                                    <option value="{{ $caja->id_caja }}">{{ $caja->caj_des }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Monto inicial</label>
                        <div class="col-sm-8"><input type="number" min="0" step="1" class="form-control" name="monto_inicio" value="{{ old('monto_inicio', 0) }}" required></div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Registrar apertura</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="cerrar" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><strong>Cierre de caja</strong></h4>
            </div>
            <form id="form-cerrar" action="" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Caja</label>
                        <div class="col-sm-8"><input type="text" id="cerrar-caja" class="form-control" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Monto inicial</label>
                        <div class="col-sm-8"><input type="text" id="cerrar-inicio" class="form-control" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Esperado en caja</label>
                        <div class="col-sm-8"><input type="text" id="cerrar-esperado" class="form-control" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Efectivo contado</label>
                        <div class="col-sm-8"><input type="number" min="0" step="1" class="form-control" name="monto_cierre" id="cerrar-contado" required></div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Diferencia</label>
                        <div class="col-sm-8"><input type="text" id="cerrar-diferencia" class="form-control" readonly value="0"></div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Registrar cierre</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var esperado = 0;

        function formatear(valor) {
            return String(valor).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function recalcular() {
            var contado = parseInt(document.getElementById('cerrar-contado').value || '0', 10);
            var diferencia = contado - esperado;
            document.getElementById('cerrar-diferencia').value = (diferencia < 0 ? '-' : '') + formatear(Math.abs(diferencia));
        }

        document.querySelectorAll('.btn-cerrar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                esperado = parseInt(btn.dataset.esperado || '0', 10);
                document.getElementById('cerrar-caja').value = btn.dataset.caja;
                document.getElementById('cerrar-inicio').value = btn.dataset.inicio;
                document.getElementById('cerrar-esperado').value = btn.dataset.esperadoFmt;
                document.getElementById('cerrar-contado').value = esperado;
                document.getElementById('form-cerrar').action = '{{ url('aperturacierre') }}/' + btn.dataset.id;
                recalcular();
            });
        });

        document.getElementById('cerrar-contado').addEventListener('input', recalcular);
    })();
</script>
@endpush

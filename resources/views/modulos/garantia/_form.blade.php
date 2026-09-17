@php
    $garantia = $garantia ?? null;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin-bottom:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label class="col-sm-2 control-label">Fecha</label>
    <div class="col-sm-10">
        <input type="date" class="form-control" name="fecha" value="{{ old('fecha', optional($garantia->fecha ?? null)->format('Y-m-d')) }}" required autofocus>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Recepcion</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_recepcion" required>
            <option value="">Seleccione...</option>
            @foreach ($recepciones as $recepcion)
                <option value="{{ $recepcion->id_recepcion }}" @selected(old('id_recepcion', $garantia->id_recepcion ?? null) == $recepcion->id_recepcion)>
                    #{{ $recepcion->id_recepcion }} - {{ optional($recepcion->fecha)->format('Y-m-d') }} - {{ $recepcion->cliente->cli_nombre ?? '' }} {{ $recepcion->cliente->cli_apellido ?? '' }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Sucursal</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_sucursal" required>
            <option value="">Seleccione...</option>
            @foreach ($sucursales as $sucursal)
                <option value="{{ $sucursal->id_sucursal }}" @selected(old('id_sucursal', $garantia->id_sucursal ?? null) == $sucursal->id_sucursal)>
                    {{ $sucursal->suc_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Usuario</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_usu" required>
            <option value="">Seleccione...</option>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id_usu }}" @selected(old('id_usu', $garantia->id_usu ?? auth()->id()) == $usuario->id_usu)>
                    {{ $usuario->usu_nick }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Motivo</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_motgar" required>
            <option value="">Seleccione...</option>
            @foreach ($motivos as $motivo)
                {{-- id_motgar is the PK of motivo_garantia and is anomalously
                     date-typed; Eloquent auto-casts PK attributes to $keyType
                     (default int), so ->id_motgar here would be truncated
                     (e.g. '2024-01-01' -> 2024). getRawOriginal() avoids that. --}}
                <option value="{{ $motivo->getRawOriginal('id_motgar') }}" @selected(old('id_motgar', $garantia->id_motgar ?? null) == $motivo->getRawOriginal('id_motgar'))>
                    {{ $motivo->motg_descripcion }}
                </option>
            @endforeach
        </select>
        @if ($motivos->isEmpty())
            <p class="help-block text-danger">No hay motivos de garantia registrados. Debe cargarse al menos uno en motivo_garantia.</p>
        @endif
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Estado</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_estado" required>
            <option value="">Seleccione...</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado->id_estado }}" @selected(old('id_estado', $garantia->id_estado ?? null) == $estado->id_estado)>
                    {{ $estado->est_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Costo</label>
    <div class="col-sm-10">
        <input type="number" class="form-control" name="costo" value="{{ old('costo', $garantia->costo ?? '') }}" required min="0">
    </div>
</div>

<div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
        <div class="checkbox">
            <label>
                <input type="checkbox" name="aall_car" value="1" @checked(old('aall_car', $garantia->aall_car ?? false))>
                Se hizo cargo del costo
            </label>
        </div>
        <div class="checkbox">
            <label>
                <input type="checkbox" name="otro_taller" value="1" @checked(old('otro_taller', $garantia->otro_taller ?? false))>
                Reparado en otro taller
            </label>
        </div>
    </div>
</div>

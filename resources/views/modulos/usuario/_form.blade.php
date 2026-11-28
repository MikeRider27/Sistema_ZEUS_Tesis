@php
    $usuario = $usuario ?? null;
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
    <label class="col-sm-2 control-label">Funcionario</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_funcionario" required>
            <option value="">Seleccione...</option>
            @foreach ($funcionarios as $funcionario)
                <option value="{{ $funcionario->id_funcionario }}" @selected(old('id_funcionario', $usuario->id_funcionario ?? null) == $funcionario->id_funcionario)>
                    {{ $funcionario->fun_nombre }} {{ $funcionario->fun_apellido }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Grupo</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_grupo" required>
            <option value="">Seleccione...</option>
            @foreach ($grupos as $grupo)
                <option value="{{ $grupo->id_grupo }}" @selected(old('id_grupo', $usuario->id_grupo ?? null) == $grupo->id_grupo)>
                    {{ $grupo->gru_nombre }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Nick</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="usu_nick" value="{{ old('usu_nick', $usuario->usu_nick ?? '') }}" required autofocus>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Clave</label>
    <div class="col-sm-10">
        <input type="password" class="form-control" name="password" autocomplete="new-password" minlength="8" {{ $usuario ? '' : 'required' }}>
        <p class="help-block">Mínimo 8 caracteres, con letras y números.</p>
        @if ($usuario)
            <p class="help-block">Deje en blanco para mantener la clave actual.</p>
        @endif
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Sucursal</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_sucursal" required>
            <option value="">Seleccione...</option>
            @foreach ($sucursales as $sucursal)
                <option value="{{ $sucursal->id_sucursal }}" @selected(old('id_sucursal', $usuario->id_sucursal ?? null) == $sucursal->id_sucursal)>
                    {{ $sucursal->suc_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Estado</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_estado" required>
            <option value="">Seleccione...</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado->id_estado }}" @selected(old('id_estado', $usuario->id_estado ?? null) == $estado->id_estado)>
                    {{ $estado->est_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

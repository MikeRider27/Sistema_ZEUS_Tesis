@php
    $funcionario = $funcionario ?? null;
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
    <label class="col-sm-2 control-label">Cargo</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_cargo" required>
            <option value="">Seleccione...</option>
            @foreach ($cargos as $cargo)
                <option value="{{ $cargo->id_cargo }}" @selected(old('id_cargo', $funcionario->id_cargo ?? null) == $cargo->id_cargo)>
                    {{ $cargo->car_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">C.I.</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="fun_ci" value="{{ old('fun_ci', $funcionario->fun_ci ?? '') }}" required autofocus>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Nombre</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="fun_nombre" value="{{ old('fun_nombre', $funcionario->fun_nombre ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Apellido</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="fun_apellido" value="{{ old('fun_apellido', $funcionario->fun_apellido ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Direccion</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="fun_direccion" value="{{ old('fun_direccion', $funcionario->fun_direccion ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Telefono</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="fun_telefono" value="{{ old('fun_telefono', $funcionario->fun_telefono ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Fecha Nacimiento</label>
    <div class="col-sm-10">
        <input type="date" class="form-control" name="fun_fecha_nacimieto" value="{{ old('fun_fecha_nacimieto', optional($funcionario->fun_fecha_nacimieto ?? null)->format('Y-m-d')) }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Ciudad</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_ciudad" required>
            <option value="">Seleccione...</option>
            @foreach ($ciudades as $ciudad)
                <option value="{{ $ciudad->id_ciudad }}" @selected(old('id_ciudad', $funcionario->id_ciudad ?? null) == $ciudad->id_ciudad)>
                    {{ $ciudad->ciu_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

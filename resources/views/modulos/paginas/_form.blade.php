@php
    $pagina = $pagina ?? null;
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
    <label class="col-sm-2 control-label">Nombre de Pagina</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="pag_nombre" value="{{ old('pag_nombre', $pagina->pag_nombre ?? '') }}" required autofocus>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Direccion</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="pag_direc" value="{{ old('pag_direc', $pagina->pag_direc ?? '') }}" placeholder="ej: garantia" required>
        <p class="help-block">Solo letras, numeros y guion bajo. Es el slug de la ruta del modulo.</p>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Modulo</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_modulo" required>
            <option value="">Seleccione...</option>
            @foreach ($modulos as $modulo)
                <option value="{{ $modulo->id_modulo }}" @selected(old('id_modulo', $pagina->id_modulo ?? null) == $modulo->id_modulo)>
                    {{ $modulo->modu_nombre }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@php
    $vehiculo = $vehiculo ?? null;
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
    <label class="col-sm-2 control-label">Chapa</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="veh_chapa" value="{{ old('veh_chapa', $vehiculo->veh_chapa ?? '') }}" required autofocus>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Chasis</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="veh_chasis" value="{{ old('veh_chasis', $vehiculo->veh_chasis ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Año</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="veh_amo" value="{{ old('veh_amo', $vehiculo->veh_amo ?? '') }}" required>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Marca</label>
    <div class="col-sm-10">
        <select class="form-control" id="id_marca" name="id_marca" required>
            <option value="">Seleccione...</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id_marca }}" @selected(old('id_marca', $vehiculo->id_marca ?? null) == $marca->id_marca)>
                    {{ $marca->mar_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Modelo</label>
    <div class="col-sm-10">
        <select class="form-control" id="id_modelo" name="id_modelo" required>
            <option value="">Seleccione una marca primero...</option>
            @foreach ($modelos as $modelo)
                <option value="{{ $modelo->id_modelo }}" data-marca="{{ $modelo->id_marca }}"
                    @selected(old('id_modelo', $vehiculo->id_modelo ?? null) == $modelo->id_modelo)>
                    {{ $modelo->mod_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Tipo de Vehiculo</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_tipvehiculo" required>
            <option value="">Seleccione...</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id_tipvehiculo }}" @selected(old('id_tipvehiculo', $vehiculo->id_tipvehiculo ?? null) == $tipo->id_tipvehiculo)>
                    {{ $tipo->tipo_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Color</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_color" required>
            <option value="">Seleccione...</option>
            @foreach ($colores as $color)
                <option value="{{ $color->id_color }}" @selected(old('id_color', $vehiculo->id_color ?? null) == $color->id_color)>
                    {{ $color->col_des }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label class="col-sm-2 control-label">Seguro</label>
    <div class="col-sm-10">
        <select class="form-control" name="id_seguro" required>
            <option value="">Seleccione...</option>
            @foreach ($seguros as $seguro)
                <option value="{{ $seguro->id_seguro }}" @selected(old('id_seguro', $vehiculo->id_seguro ?? null) == $seguro->id_seguro)>
                    {{ $seguro->seg_descripcion }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var marcaSelect = document.getElementById('id_marca');
        var modeloSelect = document.getElementById('id_modelo');
        var modeloOptions = Array.prototype.slice.call(modeloSelect.options);

        function filtrarModelos() {
            var marca = marcaSelect.value;
            var seleccionActual = modeloSelect.value;
            modeloSelect.innerHTML = '';

            var placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = marca ? 'Seleccione...' : 'Seleccione una marca primero...';
            modeloSelect.appendChild(placeholder);

            modeloOptions.forEach(function (opt) {
                if (opt.value === '') { return; }
                if (opt.dataset.marca === marca) {
                    modeloSelect.appendChild(opt.cloneNode(true));
                }
            });

            if ([...modeloSelect.options].some(function (o) { return o.value === seleccionActual; })) {
                modeloSelect.value = seleccionActual;
            }
        }

        marcaSelect.addEventListener('change', filtrarModelos);
        filtrarModelos();
        var modeloInicial = @json((string) old('id_modelo', $vehiculo->id_modelo ?? ''));
        if (modeloInicial !== '') {
            modeloSelect.value = modeloInicial;
        }
    })();
</script>
@endpush

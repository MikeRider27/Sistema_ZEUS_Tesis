@extends('layouts.app')

@section('title', 'Permisos')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Permisos por grupo</h3>
    </div>
    <div class="box-body">
        <form method="GET" class="form-inline" style="margin-bottom:15px;">
            <label>Grupo:</label>
            <select name="id_grupo" class="form-control" onchange="this.form.submit()">
                @foreach ($grupos as $grupo)
                    <option value="{{ $grupo->id_grupo }}" {{ $grupo->id_grupo === $grupoSeleccionado ? 'selected' : '' }}>
                        {{ $grupo->gru_nombre }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($grupoSeleccionado)
        <form method="POST" action="{{ route('permisos.update', $grupoSeleccionado) }}">
            @csrf
            @method('PUT')
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Página</th>
                        <th class="text-center">Leer</th>
                        <th class="text-center">Insertar</th>
                        <th class="text-center">Editar</th>
                        <th class="text-center">Borrar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modulos as $modulo)
                        @foreach ($modulo->paginas as $pagina)
                            @php $permiso = $permisos->get($pagina->id_pag); @endphp
                            <tr>
                                <td>{{ $modulo->modu_nombre }}</td>
                                <td>{{ $pagina->pag_nombre }}</td>
                                @foreach (['leer', 'insertar', 'editar', 'borrar'] as $accion)
                                    <td class="text-center">
                                        <input type="checkbox"
                                               name="paginas[{{ $pagina->id_pag }}][]"
                                               value="{{ $accion }}"
                                               {{ optional($permiso)->{$accion} ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Guardar cambios</button>
        </form>
        @endif
    </div>
</div>
@endsection

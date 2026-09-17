@extends('layouts.app')

@section('title', 'Paginas')

@php
    $puede = auth()->user();
@endphp

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Paginas</h3>
        @if ($puede->puedeAcceder('paginas', 'insertar'))
            <a href="{{ route('paginas.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i>
            </a>
        @endif
    </div>
    <div class="box-body no-padding">
        <div class="row">
            <div class="col-md-12">
                <form method="GET" class="form-horizontal" style="margin:15px;">
                    <div class="input-group custom-search-form">
                        <input type="search" class="form-control" name="buscar" value="{{ $buscar }}" placeholder="Buscar...">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat"><span class="fa fa-search"></span></button>
                        </span>
                    </div>
                </form>

                @if ($paginas->isNotEmpty())
                <div id="no-more-tables">
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Direccion</th>
                                <th>Modulo</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paginas as $pagina)
                            <tr>
                                <td data-title="ID">{{ $pagina->id_pag }}</td>
                                <td data-title="Nombre">{{ $pagina->pag_nombre }}</td>
                                <td data-title="Direccion">{{ $pagina->pag_direc }}</td>
                                <td data-title="Modulo">{{ $pagina->modulos->modu_nombre ?? '' }}</td>
                                <td data-title="Acciones" class="text-right">
                                    @if ($puede->puedeAcceder('paginas', 'editar'))
                                        <a href="{{ route('paginas.edit', $pagina) }}" class="btn btn-xs btn-primary">
                                            <span class="glyphicon glyphicon-pencil"></span>
                                        </a>
                                    @endif
                                    @if ($puede->puedeAcceder('paginas', 'borrar'))
                                        <form action="{{ route('paginas.destroy', $pagina) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Borrar la pagina {{ $pagina->pag_nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger">
                                                <span class="glyphicon glyphicon-trash"></span>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin:15px;">{{ $paginas->links() }}</div>
                @else
                <div class="alert alert-info flat" style="margin:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span> No se han registrado paginas...
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

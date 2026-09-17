@extends('layouts.app')

@section('title', 'Editar Pagina')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-compose"></i>
        <h3 class="box-title">Editar Pagina</h3>
        <div class="box-tools">
            <a href="{{ route('paginas.index') }}" class="btn btn-primary pull-right btn-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
    </div>
    <form action="{{ route('paginas.update', $pagina) }}" method="POST" class="form-horizontal">
        @csrf
        @method('PUT')
        <div class="box-body">
            @include('modulos.paginas._form')
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right">Actualizar</button>
        </div>
    </form>
</div>
@endsection

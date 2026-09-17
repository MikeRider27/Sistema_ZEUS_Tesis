@extends('layouts.app')

@section('title', 'Editar Vehiculo')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-compose"></i>
        <h3 class="box-title">Editar Vehiculo</h3>
        <div class="box-tools">
            <a href="{{ route('vehiculo.index') }}" class="btn btn-primary pull-right btn-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
    </div>
    <form action="{{ route('vehiculo.update', $vehiculo) }}" method="POST" class="form-horizontal">
        @csrf
        @method('PUT')
        <div class="box-body">
            @include('modulos.vehiculo._form')
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right">Actualizar</button>
        </div>
    </form>
</div>
@endsection

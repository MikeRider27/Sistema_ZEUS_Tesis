@extends('layouts.app')

@section('title', 'Registrar Vehiculo')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-plus"></i>
        <h3 class="box-title">Registrar Vehiculo</h3>
        <div class="box-tools">
            <a href="{{ route('vehiculo.index') }}" class="btn btn-primary pull-right btn-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
    </div>
    <form action="{{ route('vehiculo.store') }}" method="POST" class="form-horizontal">
        @csrf
        <div class="box-body">
            @include('modulos.vehiculo._form')
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right">Registrar</button>
        </div>
    </form>
</div>
@endsection

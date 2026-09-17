@extends('layouts.app')

@section('title', 'Agregar Funcionario')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-plus"></i>
        <h3 class="box-title">Agregar Funcionario</h3>
        <div class="box-tools">
            <a href="{{ route('funcionario.index') }}" class="btn btn-primary pull-right btn-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
    </div>
    <form action="{{ route('funcionario.store') }}" method="POST" class="form-horizontal">
        @csrf
        <div class="box-body">
            @include('modulos.funcionario._form')
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right">Registrar</button>
        </div>
    </form>
</div>
@endsection

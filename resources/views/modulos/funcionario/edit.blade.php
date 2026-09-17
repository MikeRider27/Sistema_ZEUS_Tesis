@extends('layouts.app')

@section('title', 'Editar Funcionario')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-compose"></i>
        <h3 class="box-title">Editar Funcionario</h3>
        <div class="box-tools">
            <a href="{{ route('funcionario.index') }}" class="btn btn-primary pull-right btn-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
    </div>
    <form action="{{ route('funcionario.update', $funcionario) }}" method="POST" class="form-horizontal">
        @csrf
        @method('PUT')
        <div class="box-body">
            @include('modulos.funcionario._form')
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary pull-right">Actualizar</button>
        </div>
    </form>
</div>
@endsection

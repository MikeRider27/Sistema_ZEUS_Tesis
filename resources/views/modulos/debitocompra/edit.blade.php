@extends('layouts.app')

@section('title', 'Editar nota de débito')

@section('content')
    @include('modulos.debitocompra._form', ['editando' => true])
@endsection

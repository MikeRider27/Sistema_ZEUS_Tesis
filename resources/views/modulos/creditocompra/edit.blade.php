@extends('layouts.app')

@section('title', 'Editar nota de crédito')

@section('content')
    @include('modulos.creditocompra._form', ['editando' => true])
@endsection

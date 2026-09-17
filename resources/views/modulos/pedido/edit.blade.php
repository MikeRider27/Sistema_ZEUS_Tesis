@extends('layouts.app')

@section('title', 'Editar pedido')

@section('content')
    @include('modulos.pedido._form', ['editando' => true])
@endsection

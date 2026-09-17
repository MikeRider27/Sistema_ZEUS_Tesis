@extends('layouts.app')

@section('title', 'Registrar pedido')

@section('content')
    @include('modulos.pedido._form', ['editando' => false, 'pedido' => null])
@endsection

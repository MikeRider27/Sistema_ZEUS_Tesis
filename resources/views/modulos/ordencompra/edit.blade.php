@extends('layouts.app')

@section('title', 'Editar orden de compra')

@section('content')
    @include('modulos.ordencompra._form', ['editando' => true])
@endsection

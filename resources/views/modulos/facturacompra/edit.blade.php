@extends('layouts.app')

@section('title', 'Editar factura de compra')

@section('content')
    @include('modulos.facturacompra._form', ['editando' => true])
@endsection

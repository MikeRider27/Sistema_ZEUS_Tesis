@extends('layouts.app')

@section('title', 'Registrar factura de compra')

@section('content')
    @include('modulos.facturacompra._form', ['editando' => false, 'facturacompra' => null])
@endsection

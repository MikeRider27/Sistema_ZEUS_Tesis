@extends('layouts.app')

@section('title', 'Registrar orden de compra')

@section('content')
    @include('modulos.ordencompra._form', ['editando' => false, 'ordencompra' => null])
@endsection

@extends('layouts.app')

@section('title', 'Registrar nota de crédito')

@section('content')
    @include('modulos.creditocompra._form', ['editando' => false, 'creditocompra' => null])
@endsection

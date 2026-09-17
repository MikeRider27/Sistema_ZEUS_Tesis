@extends('layouts.app')

@section('title', 'Registrar ajuste')

@section('content')
    @include('modulos.ajuste._form', ['editando' => false, 'ajuste' => null])
@endsection

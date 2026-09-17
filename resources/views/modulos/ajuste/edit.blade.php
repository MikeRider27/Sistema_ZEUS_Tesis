@extends('layouts.app')

@section('title', 'Editar ajuste')

@section('content')
    @include('modulos.ajuste._form', ['editando' => true])
@endsection

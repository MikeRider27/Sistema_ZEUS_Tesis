@extends('layouts.app')

@section('title', 'Registrar nota de débito')

@section('content')
    @include('modulos.debitocompra._form', ['editando' => false, 'debitocompra' => null])
@endsection

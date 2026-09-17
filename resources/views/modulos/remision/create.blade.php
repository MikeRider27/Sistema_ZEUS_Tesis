@extends('layouts.app')

@section('title', 'Registrar nota de remisión')

@section('content')
    @include('modulos.remision._form', ['editando' => false, 'remision' => null])
@endsection

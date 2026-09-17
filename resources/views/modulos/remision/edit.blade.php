@extends('layouts.app')

@section('title', 'Editar nota de remisión')

@section('content')
    @include('modulos.remision._form', ['editando' => true])
@endsection

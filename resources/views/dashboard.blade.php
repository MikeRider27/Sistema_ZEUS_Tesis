@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Bienvenido, {{ auth()->user()->usu_nick }}</h3>
                </div>
                <div class="box-body">
                    <p>Grupo: <strong>{{ auth()->user()->grupo->gru_nombre ?? '—' }}</strong></p>
                    <p>Sucursal: <strong>{{ auth()->user()->sucursal->suc_des ?? '—' }}</strong></p>
                    <p>Use el menú de la izquierda para acceder a los módulos habilitados para su grupo.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

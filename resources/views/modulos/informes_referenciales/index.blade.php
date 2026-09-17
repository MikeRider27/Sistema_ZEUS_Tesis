@extends('layouts.app')

@section('title', 'Informes Referenciales')

@section('content')
<div class="box box-primary">
    <div class="box-header">
        <i class="ion ion-clipboard"></i>
        <h3 class="box-title">Informes Referenciales</h3>
    </div>
    <div class="box-body">
        <p class="text-muted">Cantidad actual de registros por tabla maestra del sistema.</p>
        <div class="row">
            @foreach ($conteos as $item)
            <div class="col-md-3 col-sm-6">
                <div class="small-box {{ $item['color'] }}">
                    <div class="inner">
                        <h3>{{ $item['total'] }}</h3>
                        <p>{{ $item['label'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="ion {{ $item['icono'] }}"></i>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

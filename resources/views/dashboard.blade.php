@extends('layouts.app')

@section('title', 'Inicio')

@php
    $usuario = auth()->user();
    $hora = (int) now()->format('G');
    $saludo = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');
    $nombre = $usuario->funcionario->fun_nombre ?? $usuario->usu_nick;
@endphp

@section('content')
    <div class="zeus-hero">
        <p class="zeus-hero__date">{{ ucfirst(now()->translatedFormat('l, j \d\e F \d\e Y')) }}</p>
        <h2>{{ $saludo }}, {{ $nombre }}</h2>
        <p>Este es el resumen de la actividad del taller.</p>
        <div class="zeus-hero__chips">
            <span><i class="fa fa-users"></i>{{ $usuario->grupo->gru_nombre ?? 'Sin grupo' }}</span>
            <span><i class="fa fa-building-o"></i>{{ $usuario->sucursal->suc_des ?? 'Sin sucursal' }}</span>
        </div>
    </div>

    @if ($indicadores->isNotEmpty())
        <div class="zeus-kpis">
            @foreach ($indicadores as $kpi)
                <a href="{{ url($kpi['slug']) }}" class="zeus-kpi">
                    <span class="zeus-kpi__icon zeus-tone-{{ $kpi['tono'] }}"><i class="fa {{ $kpi['icono'] }}"></i></span>
                    <span class="zeus-kpi__body">
                        <p class="zeus-kpi__label">{{ $kpi['titulo'] }}</p>
                        <p class="zeus-kpi__value">
                            @if (! empty($kpi['moneda']))
                                <small>Gs.</small> {{ number_format($kpi['valor'], 0, ',', '.') }}
                            @else
                                {{ number_format($kpi['valor'], 0, ',', '.') }}
                            @endif
                        </p>
                        <p class="zeus-kpi__hint">{{ $kpi['detalle'] }}</p>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    <h3 class="zeus-section-title">Accesos rápidos</h3>

    @if ($modulos->isNotEmpty())
        <div class="zeus-modules">
            @foreach ($modulos as $modulo)
                <div class="zeus-module">
                    <div class="zeus-module__head">
                        <i class="fa {{ $modulo->icono() }}"></i>
                        <div>
                            <h4>{{ $modulo->modu_nombre }}</h4>
                            <small>{{ $modulo->paginas->count() }} {{ $modulo->paginas->count() === 1 ? 'opción' : 'opciones' }}</small>
                        </div>
                    </div>
                    <div class="zeus-module__links">
                        @foreach ($modulo->paginas as $pagina)
                            <a href="{{ url($pagina->pag_direc) }}">{{ $pagina->pag_nombre }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> Tu grupo todavía no tiene módulos habilitados. Contactá al administrador del sistema.
        </div>
    @endif
@endsection

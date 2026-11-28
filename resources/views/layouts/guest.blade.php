<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f3a52">
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/font-awesome-4.4.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v=7">
</head>
<body class="zeus-auth">
    <main class="zeus-auth__shell">
        <aside class="zeus-brand" aria-hidden="true">
            {{-- Night storm sky --}}
            <svg class="zeus-storm" viewBox="0 0 600 900" preserveAspectRatio="xMaxYMid slice" focusable="false">
                <defs>
                    <radialGradient id="zs-sky" cx="75%" cy="35%" r="85%">
                        <stop offset="0" stop-color="#132f48"/>
                        <stop offset=".5" stop-color="#08151f"/>
                        <stop offset="1" stop-color="#020407"/>
                    </radialGradient>
                    <linearGradient id="zs-ground" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#020407" stop-opacity="0"/>
                        <stop offset="1" stop-color="#010203" stop-opacity=".95"/>
                    </linearGradient>
                </defs>
                <rect width="600" height="900" fill="url(#zs-sky)"/>
                <rect y="760" width="600" height="140" fill="url(#zs-ground)"/>
            </svg>

            {{-- Sky lit up by each strike (opacity driven by the script) --}}
            <div class="zl-flash"></div>

            {{-- Procedural lightning, see assets/js/login-lightning.js --}}
            <canvas class="zl-canvas"></canvas>

            {{-- Cloud bank the strikes come out of --}}
            <div class="zl-clouds"></div>

            <div class="zeus-brand__inner">
                <div class="zeus-brand__logo">
                    <span class="zeus-brand__mark"><i class="fa fa-bolt"></i></span>
                    <span class="zeus-brand__name">Sistema <strong>ZEUS</strong></span>
                </div>

                <div class="zeus-brand__copy">
                    <h1>Gestión integral para tu taller mecánico</h1>
                    <p>Compras, servicios, facturación y caja en un solo lugar.</p>
                </div>

                <ul class="zeus-brand__features">
                    <li><i class="fa fa-car"></i><span>Recepción, diagnóstico y órdenes de trabajo</span></li>
                    <li><i class="fa fa-shopping-cart"></i><span>Pedidos, órdenes y facturas de compra</span></li>
                    <li><i class="fa fa-file-text-o"></i><span>Facturación, cobros y arqueo de caja</span></li>
                    <li><i class="fa fa-shield"></i><span>Permisos por grupo de usuario</span></li>
                </ul>

                <p class="zeus-brand__foot">&copy; {{ date('Y') }} Sistema ZEUS · Todos los derechos reservados MikeRider27</p>
            </div>
        </aside>

        <section class="zeus-panel">
            <div class="zeus-panel__inner">
                @yield('content')
            </div>
        </section>
    </main>

    <script src="{{ asset('assets/js/login-lightning.js') }}?v=2" defer></script>
    @stack('scripts')
</body>
</html>

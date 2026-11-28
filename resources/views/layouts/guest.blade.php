<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f3a52">
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/font-awesome-4.4.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v=4">
</head>
<body class="zeus-auth">
    <main class="zeus-auth__shell">
        <aside class="zeus-brand" aria-hidden="true">
            {{-- Decorative storm: branching bolt with a white core and blue glow --}}
            <svg class="zeus-storm" viewBox="0 0 600 900" preserveAspectRatio="xMaxYMid slice" focusable="false">
                <defs>
                    <radialGradient id="zs-sky" cx="82%" cy="40%" r="80%">
                        <stop offset="0" stop-color="#1d4a6e"/>
                        <stop offset=".45" stop-color="#0b1d2e"/>
                        <stop offset="1" stop-color="#03060a"/>
                    </radialGradient>
                    <radialGradient id="zs-flash" cx="80%" cy="48%" r="55%">
                        <stop offset="0" stop-color="#d6f0ff" stop-opacity=".6"/>
                        <stop offset=".35" stop-color="#3c8dbc" stop-opacity=".22"/>
                        <stop offset="1" stop-color="#3c8dbc" stop-opacity="0"/>
                    </radialGradient>
                    <radialGradient id="zs-impact" cx="50%" cy="50%" r="50%">
                        <stop offset="0" stop-color="#ffffff" stop-opacity=".95"/>
                        <stop offset=".25" stop-color="#8fd3ff" stop-opacity=".6"/>
                        <stop offset="1" stop-color="#3c8dbc" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="zs-cloud" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#020407" stop-opacity=".95"/>
                        <stop offset="1" stop-color="#020407" stop-opacity="0"/>
                    </linearGradient>
                    <filter id="zs-glow-wide" x="-50%" y="-20%" width="200%" height="140%">
                        <feGaussianBlur stdDeviation="18"/>
                    </filter>
                    <filter id="zs-blur-far" x="-50%" y="-20%" width="200%" height="140%">
                        <feGaussianBlur stdDeviation="2"/>
                    </filter>
                    <filter id="zs-glow" x="-50%" y="-20%" width="200%" height="140%">
                        <feGaussianBlur stdDeviation="3.5"/>
                    </filter>
                    <path id="zs-main" d="M430 -20 L398 78 L436 118 L372 232 L414 262 L342 392 L388 420 L302 562 L352 586 L262 742 L304 762 L232 920"/>
                    <path id="zs-branches" d="M372 232 L330 272 L346 300 L300 352 L312 380 L268 424
                        M300 352 L262 362 L248 392
                        M342 392 L410 452 L398 482 L470 540 L458 570 L524 624
                        M470 540 L512 528 L540 548
                        M302 562 L250 602 L262 626 L206 672
                        M436 118 L484 150 L476 176 L526 204
                        M262 742 L332 792 L320 816 L372 862"/>
                </defs>

                <rect width="600" height="900" fill="url(#zs-sky)"/>
                <rect class="zs-flash" width="600" height="900" fill="url(#zs-flash)"/>

                {{-- distant bolt for depth, in the empty band under the logo --}}
                <g class="zs-far" transform="translate(-150 40) scale(.42)" filter="url(#zs-blur-far)">
                    <use href="#zs-main" class="zs-layer zs-glow"/>
                    <use href="#zs-branches" class="zs-layer zs-core zs-thin"/>
                </g>

                {{-- main strike, kept to the right so it frames the copy instead of crossing it --}}
                <g class="zs-bolt" transform="translate(130 0)">
                    <use href="#zs-branches" class="zs-layer zs-halo zs-thin" filter="url(#zs-glow-wide)"/>
                    <use href="#zs-main" class="zs-layer zs-halo" filter="url(#zs-glow-wide)"/>
                    <use href="#zs-branches" class="zs-layer zs-glow zs-thin" filter="url(#zs-glow)"/>
                    <use href="#zs-main" class="zs-layer zs-glow" filter="url(#zs-glow)"/>
                    <use href="#zs-branches" class="zs-layer zs-core zs-thin"/>
                    <use href="#zs-main" class="zs-layer zs-core"/>
                    <ellipse class="zs-impact" cx="232" cy="905" rx="170" ry="70" fill="url(#zs-impact)"/>
                </g>

                <rect width="600" height="260" fill="url(#zs-cloud)"/>
            </svg>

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

                <p class="zeus-brand__foot">&copy; {{ date('Y') }} Sistema ZEUS</p>
            </div>
        </aside>

        <section class="zeus-panel">
            <div class="zeus-panel__inner">
                @yield('content')
            </div>
        </section>
    </main>

    @stack('scripts')
</body>
</html>

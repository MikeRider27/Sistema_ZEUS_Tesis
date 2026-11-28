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
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v=6">
</head>
<body class="zeus-auth">
    <main class="zeus-auth__shell">
        <aside class="zeus-brand" aria-hidden="true">
            {{-- Storm sky; the light at the top right is where Zeus throws from --}}
            <svg class="zeus-storm" viewBox="0 0 600 900" preserveAspectRatio="xMaxYMid slice" focusable="false">
                <defs>
                    <radialGradient id="zs-sky" cx="78%" cy="45%" r="80%">
                        <stop offset="0" stop-color="#173f60"/>
                        <stop offset=".45" stop-color="#0a1b2b"/>
                        <stop offset="1" stop-color="#020407"/>
                    </radialGradient>
                    <radialGradient id="zs-heaven" cx="100%" cy="0%" r="70%">
                        <stop offset="0" stop-color="#ffffff" stop-opacity=".55"/>
                        <stop offset=".18" stop-color="#9fd8ff" stop-opacity=".35"/>
                        <stop offset=".5" stop-color="#3c8dbc" stop-opacity=".08"/>
                        <stop offset="1" stop-color="#3c8dbc" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="zs-cloud" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#010203" stop-opacity=".9"/>
                        <stop offset="1" stop-color="#010203" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <rect width="600" height="900" fill="url(#zs-sky)"/>
                <rect class="zs-heaven" width="600" height="900" fill="url(#zs-heaven)"/>
                <rect width="600" height="220" fill="url(#zs-cloud)"/>
            </svg>

            {{-- Impact flash that fills the panel when the bolt lands --}}
            <div class="zb-flash"></div>

            {{-- Zeus's thunderbolt: extruded 3D bolt thrown in with CSS perspective --}}
            <div class="zb-stage">
                <div class="zb-trail"></div>
                <div class="zb-throw">
                    <div class="zb-float">
                        <div class="zb-ring"></div>
                        <svg class="zb-bolt" viewBox="-40 -40 300 500" focusable="false">
                            <defs>
                                <polygon id="zb-shape" points="118,0 28,214 92,214 52,420 178,170 112,170 160,0"/>
                                <linearGradient id="zb-face" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#ffffff"/>
                                    <stop offset=".32" stop-color="#e3f5ff"/>
                                    <stop offset=".62" stop-color="#86cbf2"/>
                                    <stop offset="1" stop-color="#2f7aa6"/>
                                </linearGradient>
                                <linearGradient id="zb-side" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#2d6f9b"/>
                                    <stop offset="1" stop-color="#0a1c2e"/>
                                </linearGradient>
                                <filter id="zb-glow" x="-60%" y="-30%" width="220%" height="160%">
                                    <feGaussianBlur stdDeviation="22"/>
                                </filter>
                                <filter id="zb-glow-sm" x="-60%" y="-30%" width="220%" height="160%">
                                    <feGaussianBlur stdDeviation="7"/>
                                </filter>
                                <filter id="zb-soft" x="-20%" y="-20%" width="140%" height="140%">
                                    <feGaussianBlur stdDeviation="1.6"/>
                                </filter>
                                <filter id="zb-arc-glow" x="-50%" y="-50%" width="200%" height="200%">
                                    <feGaussianBlur stdDeviation="2.5"/>
                                </filter>
                            </defs>

                            {{-- aura --}}
                            <use href="#zb-shape" class="zb-aura" filter="url(#zb-glow)"/>
                            <use href="#zb-shape" class="zb-aura zb-aura--inner" filter="url(#zb-glow-sm)"/>

                            {{-- extrusion: the same outline stacked back-to-front gives the bolt its depth --}}
                            <g class="zb-extrude" fill="url(#zb-side)">
                                @for ($i = 18; $i >= 1; $i--)
                                    <use href="#zb-shape" transform="translate({{ $i * 1.15 }} {{ $i * 0.85 }})"/>
                                @endfor
                            </g>

                            {{-- lit front face, bevel and specular highlight --}}
                            <use href="#zb-shape" fill="url(#zb-face)"/>
                            <use href="#zb-shape" class="zb-bevel"/>
                            <polygon class="zb-spec" points="121,12 42,200 54,200 127,26" filter="url(#zb-soft)"/>
                            <polygon class="zb-spec zb-spec--low" points="98,222 66,386 74,384 104,226" filter="url(#zb-soft)"/>

                            {{-- live electric arcs, drawn by the script below --}}
                            <g class="zb-arcs"></g>
                        </svg>
                    </div>
                </div>
            </div>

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

    <script>
    // Electric arcs crackling off the thunderbolt's edges.
    (function () {
        var g = document.querySelector('.zb-arcs');
        if (!g || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;

        var NS = 'http://www.w3.org/2000/svg';
        var pts = [[118,0],[28,214],[92,214],[52,420],[178,170],[112,170],[160,0]];
        var cx = 103, cy = 170;

        function arc() {
            var i = Math.floor(Math.random() * pts.length), a = pts[i], b = pts[(i + 1) % pts.length];
            var t = Math.random(), x = a[0] + (b[0] - a[0]) * t, y = a[1] + (b[1] - a[1]) * t;
            var dx = x - cx, dy = y - cy, len = Math.sqrt(dx * dx + dy * dy) || 1;
            var reach = 28 + Math.random() * 55, steps = 4 + Math.floor(Math.random() * 3);
            var d = 'M' + x.toFixed(1) + ' ' + y.toFixed(1);
            for (var s = 1; s <= steps; s++) {
                var k = reach * s / steps;
                d += ' L' + (x + dx / len * k + (Math.random() - .5) * 22).toFixed(1) +
                     ' ' + (y + dy / len * k + (Math.random() - .5) * 22).toFixed(1);
            }
            return d;
        }

        function draw() {
            g.textContent = '';
            var n = 2 + Math.floor(Math.random() * 4);
            for (var j = 0; j < n; j++) {
                var d = arc();
                ['zb-arc zb-arc--glow', 'zb-arc'].forEach(function (cls) {
                    var p = document.createElementNS(NS, 'path');
                    p.setAttribute('d', d);
                    p.setAttribute('class', cls);
                    if (cls.indexOf('glow') > -1) p.setAttribute('filter', 'url(#zb-arc-glow)');
                    g.appendChild(p);
                });
            }
            setTimeout(draw, 70 + Math.random() * 160);
        }

        // start crackling once the bolt has landed
        setTimeout(draw, 1100);
    })();
    </script>
    @stack('scripts')
</body>
</html>

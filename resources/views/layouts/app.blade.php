@php
    $usuario = auth()->user();
    $menu = $usuario->menu();
    $slugActual = request()->segment(1);

    // Module and page for the current URL, used for the active menu state and breadcrumbs.
    $moduloActual = $menu->first(fn ($m) => $m->paginas->contains('pag_direc', $slugActual));
    $paginaActual = $moduloActual?->paginas->firstWhere('pag_direc', $slugActual);

    $nombre = trim(($usuario->funcionario->fun_nombre ?? '').' '.($usuario->funcionario->fun_apellido ?? '')) ?: $usuario->usu_nick;
    $iniciales = collect(preg_split('/\s+/', $nombre))->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp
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
    <link rel="stylesheet" href="{{ asset('assets/ionicons-2.0.1/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/iCheck/square/blue.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datepicker/datepicker3.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/dataTables.bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/skins/skin-blue.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/zeus-theme.css') }}?v=5">
    @stack('styles')
</head>
<body class="hold-transition skin-blue sidebar-mini zeus-app">
<div class="wrapper">

    <header class="main-header">
        <a href="{{ route('dashboard') }}" class="logo">
            <span class="logo-mini"><span class="zeus-mark"><i class="fa fa-bolt"></i></span></span>
            <span class="logo-lg"><span class="zeus-mark"><i class="fa fa-bolt"></i></span> Sistema <b>ZEUS</b></span>
        </a>
        <nav class="navbar navbar-static-top" role="navigation">
            <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button" aria-label="Mostrar u ocultar menú">
                <span class="sr-only">Mostrar u ocultar menú</span>
            </a>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li class="zeus-navbar-branch hidden-xs">
                        <span><i class="fa fa-building-o"></i> {{ $usuario->sucursal->suc_des ?? 'Sin sucursal' }}</span>
                    </li>
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true">
                            <span class="zeus-avatar zeus-avatar--sm">{{ $iniciales }}</span>
                            <span class="hidden-xs zeus-user-name">{{ $usuario->usu_nick }}</span>
                            <i class="fa fa-angle-down hidden-xs"></i>
                        </a>
                        <ul class="dropdown-menu zeus-user-dropdown">
                            <li class="zeus-user-dropdown__head">
                                <span class="zeus-avatar zeus-avatar--lg">{{ $iniciales }}</span>
                                <div>
                                    <strong>{{ $nombre }}</strong>
                                    <small>{{ '@'.$usuario->usu_nick }}</small>
                                </div>
                            </li>
                            <li class="zeus-user-dropdown__meta">
                                <div><i class="fa fa-users"></i> {{ $usuario->grupo->gru_nombre ?? '—' }}</div>
                                <div><i class="fa fa-building-o"></i> {{ $usuario->sucursal->suc_des ?? '—' }}</div>
                            </li>
                            <li class="zeus-user-dropdown__foot">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-default btn-block">
                                        <i class="fa fa-sign-out"></i> Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <aside class="main-sidebar">
        <section class="sidebar">
            <div class="user-panel">
                <span class="zeus-avatar">{{ $iniciales }}</span>
                <div class="info">
                    <p>{{ $nombre }}</p>
                    <span><i class="fa fa-circle text-success"></i> {{ $usuario->grupo->gru_nombre ?? 'En línea' }}</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="header">Menú principal</li>
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> <span>Inicio</span></a>
                </li>

                @foreach ($menu as $modulo)
                    @php $abierto = $moduloActual && $moduloActual->id_modulo === $modulo->id_modulo; @endphp
                    <li class="treeview {{ $abierto ? 'active' : '' }}">
                        <a href="#">
                            <i class="fa {{ $modulo->icono() }}"></i>
                            <span>{{ $modulo->modu_nombre }}</span>
                            <i class="fa fa-angle-left pull-right"></i>
                        </a>
                        <ul class="treeview-menu {{ $abierto ? 'menu-open' : '' }}">
                            @foreach ($modulo->paginas as $pagina)
                                <li class="{{ $pagina->pag_direc === $slugActual ? 'active' : '' }}">
                                    <a href="{{ url($pagina->pag_direc) }}"><i class="fa fa-circle-o"></i> {{ $pagina->pag_nombre }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </section>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>@yield('title')</h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> Inicio</a></li>
                @if ($moduloActual)
                    <li>{{ $moduloActual->modu_nombre }}</li>
                    @if ($paginaActual && request()->segment(2))
                        <li><a href="{{ url($paginaActual->pag_direc) }}">{{ $paginaActual->pag_nombre }}</a></li>
                        <li class="active">@yield('title')</li>
                    @elseif ($paginaActual)
                        <li class="active">{{ $paginaActual->pag_nombre }}</li>
                    @endif
                @endif
            </ol>
        </section>
        <section class="content">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible zeus-flash" role="status">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
                    <i class="fa fa-check-circle"></i> {{ session('status') }}
                </div>
            @endif
            @if ($errors->any() && ! $errors->has('usu_nick'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
                    <i class="fa fa-exclamation-circle"></i>
                    @if ($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        <strong>Revisá los siguientes datos:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @yield('content')
        </section>
    </div>

    <footer class="main-footer">
        <div class="pull-right hidden-xs">Versión 2.0</div>
        <strong>Sistema ZEUS</strong> &copy; {{ date('Y') }} · Todos los derechos reservados MikeRider27
    </footer>
</div>

<script src="{{ asset('assets/plugins/jQuery/jQuery-2.1.4.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/fastclick/fastclick.min.js') }}"></script>
<script src="{{ asset('assets/js/adminlte/js/app.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/iCheck/icheck.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datepicker/bootstrap-datepicker.js') }}"></script>
<script>
    // Escape text before it goes into HTML built in JavaScript (innerHTML).
    // Names, descriptions etc. come from the database and must never be
    // interpreted as markup.
    window.zeusEsc = function (value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    };

    // <form data-confirm="..."> asks before submitting. The message is read
    // as plain text from the attribute, never evaluated as JavaScript (the
    // old inline confirm() handlers with Blade output let a stored name
    // break out of the JS string and run code).
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.dataset && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            e.preventDefault();
        }
    });

    // Success messages fade out on their own; errors stay until dismissed.
    setTimeout(function () { $('.zeus-flash').fadeTo(400, 0).slideUp(250, function () { $(this).remove(); }); }, 5000);
    // Remember the collapsed/expanded sidebar between pages.
    (function () {
        try {
            if (localStorage.getItem('zeus.sidebar') === 'collapsed' && $(window).width() > 767) {
                $('body').addClass('sidebar-collapse');
            }
            $('.sidebar-toggle').on('click', function () {
                setTimeout(function () {
                    localStorage.setItem('zeus.sidebar', $('body').hasClass('sidebar-collapse') ? 'collapsed' : 'expanded');
                }, 0);
            });
        } catch (e) {}
    })();
</script>
@stack('scripts')
</body>
</html>

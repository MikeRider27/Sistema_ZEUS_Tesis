<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} @hasSection('title') - @yield('title') @endif</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/font-awesome-4.4.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/ionicons-2.0.1/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/jvectormap/jquery-jvectormap-1.2.2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/iCheck/square/blue.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datepicker/datepicker3.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/dataTables.bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/skins/skin-blue.min.css') }}">
    @stack('styles')
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <header class="main-header">
        <a href="{{ route('dashboard') }}" class="logo">
            <span class="logo-mini">S<b>Z</b></span>
            <span class="logo-lg">Sistema ZEUS</span>
        </a>
        <nav class="navbar navbar-static-top" role="navigation">
            <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="user-image" alt="Usuario">
                            <span class="hidden-xs">{{ auth()->user()->usu_nick }}</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="user-header">
                                <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="img-circle" alt="Usuario">
                                <p>
                                    {{ auth()->user()->funcionario->fun_nombre ?? auth()->user()->usu_nick }}
                                    {{ auth()->user()->funcionario->fun_apellido ?? '' }}
                                    <small>Grupo: {{ auth()->user()->grupo->gru_nombre ?? '' }}</small>
                                    <small>Sucursal: {{ auth()->user()->sucursal->suc_des ?? '' }}</small>
                                </p>
                            </li>
                            <li class="user-footer">
                                <div class="pull-right">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-default">Salir</button>
                                    </form>
                                </div>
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
                <div class="pull-left image">
                    <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="img-circle" alt="Usuario">
                </div>
                <div class="pull-left info">
                    <p>{{ auth()->user()->usu_nick }}</p>
                    <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                </div>
            </div>
            <br>
            <ul class="sidebar-menu">
                <li class="header">Menú principal</li>
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"><span class="glyphicon glyphicon-home"></span> <strong>Inicio</strong></a>
                </li>

                @foreach (auth()->user()->menu() as $modulo)
                    <li class="treeview">
                        <a href="#">
                            <i class="ion ion-clipboard"></i><span>{{ $modulo->modu_nombre }}</span>
                            <i class="fa fa-angle-left pull-right"></i>
                        </a>
                        <ul class="treeview-menu">
                            @foreach ($modulo->paginas as $pagina)
                                <li><a href="{{ url($pagina->pag_direc) }}"><i class="fa fa-circle-o"></i> {{ $pagina->pag_nombre }}</a></li>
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
        </section>
        <section class="content">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any() && ! $errors->has('usu_nick'))
                <div class="alert alert-danger">
                    <ul style="margin-bottom:0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>
    </div>

    <footer class="main-footer">
        <div class="pull-right hidden-xs"><b>Version</b> 2.0</div>
        <strong>Sistema ZEUS</strong> &mdash; Todos los derechos reservados.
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
@stack('scripts')
</body>
</html>

@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="zeus-mobile-logo">
        <span class="zeus-brand__mark"><i class="fa fa-bolt"></i></span>
        <span>Sistema <strong>ZEUS</strong></span>
    </div>

    <header class="zeus-panel__header">
        <h2>Bienvenido</h2>
        <p>Ingresá tus credenciales para continuar.</p>
    </header>

    @if ($errors->any())
        <div class="zeus-alert" role="alert">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="zeus-form" id="login-form" novalidate>
        @csrf

        <div class="zeus-field">
            <label for="usu_nick">Usuario</label>
            <div class="zeus-input @error('usu_nick') is-invalid @enderror">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input id="usu_nick" type="text" name="usu_nick" value="{{ old('usu_nick') }}"
                       placeholder="Tu nombre de usuario" autocomplete="username"
                       autocapitalize="characters" spellcheck="false" required
                       @if (! old('usu_nick')) autofocus @endif>
            </div>
        </div>

        <div class="zeus-field">
            <label for="password">Contraseña</label>
            <div class="zeus-input @error('password') is-invalid @enderror">
                <i class="fa fa-lock" aria-hidden="true"></i>
                <input id="password" type="password" name="password" placeholder="Tu contraseña"
                       autocomplete="current-password" required
                       @if (old('usu_nick')) autofocus @endif>
                <button type="button" class="zeus-input__toggle" id="toggle-password"
                        aria-label="Mostrar contraseña" aria-pressed="false">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <p class="zeus-hint" id="caps-warning" hidden>
                <i class="fa fa-arrow-up" aria-hidden="true"></i> Bloq Mayús está activado
            </p>
        </div>

        <label class="zeus-check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Mantener la sesión iniciada</span>
        </label>

        <button type="submit" class="zeus-submit" id="login-submit">
            <span class="zeus-submit__label">Ingresar</span>
            <i class="fa fa-arrow-right zeus-submit__icon" aria-hidden="true"></i>
            <i class="fa fa-circle-o-notch fa-spin zeus-submit__spinner" aria-hidden="true"></i>
        </button>
    </form>

    <p class="zeus-panel__help">
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        ¿Problemas para ingresar? Contactá al administrador del sistema.
    </p>

    {{-- on mobile the brand panel (and its footer) is hidden --}}
    <p class="zeus-mobile-foot">&copy; {{ date('Y') }} Sistema ZEUS · Todos los derechos reservados MikeRider27</p>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('login-form');
    var password = document.getElementById('password');
    var toggle = document.getElementById('toggle-password');
    var caps = document.getElementById('caps-warning');
    var submit = document.getElementById('login-submit');

    toggle.addEventListener('click', function () {
        var show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        toggle.firstElementChild.className = show ? 'fa fa-eye-slash' : 'fa fa-eye';
        password.focus();
    });

    function checkCaps(e) {
        if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock');
    }
    password.addEventListener('keydown', checkCaps);
    password.addEventListener('keyup', checkCaps);
    password.addEventListener('blur', function () { caps.hidden = true; });

    form.addEventListener('submit', function (e) {
        var empty = false;
        [form.usu_nick, password].forEach(function (input) {
            var wrap = input.parentNode;
            var missing = input.value.trim() === '';
            wrap.classList.toggle('is-invalid', missing);
            if (missing && !empty) { input.focus(); empty = true; }
        });
        if (empty) { e.preventDefault(); return; }
        submit.disabled = true;
        submit.classList.add('is-loading');
    });

    form.addEventListener('input', function (e) {
        if (e.target.value.trim() !== '') e.target.parentNode.classList.remove('is-invalid');
    });
})();
</script>
@endpush

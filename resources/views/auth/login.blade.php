@extends('adminlte::auth.login')

@section('auth_body')

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="input-group mb-3">
        <input type="email" name="email" class="form-control" placeholder="Correo Electrónico" required>
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>

    <!-- Botón de Google -->
    <a href="{{ route('auth.redirect') }}" class="btn btn-danger btn-block">
        Iniciar sesión con Google
    </a>
</form>

@if (session('error'))
    <div class="alert alert-danger mt-3">
        {{ session('error') }}
    </div>
@endif
<script>
    window.location.hash="no-back-button";
window.location.hash="Again-No-back-button";//esta linea es necesaria para chrome
window.onhashchange=function(){window.location.hash="no-back-button";}
</script>
@endsection

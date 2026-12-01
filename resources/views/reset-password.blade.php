@extends('layout')
@section('title','Nueva contraseña')
@section('content')
<div class="access-scene">
    <div class="access-card">
        <section class="access-form-side">
            <a class="access-brand" href="{{ route('login') }}">lukia<span>●</span></a>
            <div class="access-copy"><h1>Crea una contraseña nueva</h1><p>Elige una contraseña que no hayas usado antes en Lukia.</p></div>
            <form class="access-form" method="post" action="{{ route('password.update') }}">@csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <label for="email">Correo electrónico</label><input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
                <label for="password">Nueva contraseña</label><input type="password" id="password" name="password" required minlength="8" aria-describedby="password-help" autocomplete="new-password" autofocus>
                <small id="password-help">Usa al menos 8 caracteres.</small>
                <label for="password_confirmation">Repite la contraseña</label><input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                <button>Guardar contraseña</button>
            </form>
            <a class="access-switch" href="{{ route('login') }}">Volver a iniciar sesión</a>
        </section>
        @include('partials.access-visual')
    </div>
</div>
@endsection

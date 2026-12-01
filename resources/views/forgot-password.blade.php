@extends('layout')
@section('title','Recuperar contraseña')
@section('content')
<div class="access-scene">
    <div class="access-card">
        <section class="access-form-side">
            <a class="access-brand" href="{{ route('login') }}">lukia<span>●</span></a>
            <div class="access-copy"><h1>Recupera tu contraseña</h1><p>Escribe el correo de tu cuenta y te enviaremos un enlace para crear una contraseña nueva.</p></div>
            <form class="access-form" method="post" action="{{ route('password.email') }}">@csrf
                <label for="email">Correo electrónico</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                <button>Enviar enlace</button>
            </form>
            <a class="access-switch" href="{{ route('login') }}">Volver a iniciar sesión</a>
        </section>
        @include('partials.access-visual')
    </div>
</div>
@endsection

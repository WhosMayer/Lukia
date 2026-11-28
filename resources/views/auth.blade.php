@extends('layout')
@section('title',$register?'Crear cuenta':'Iniciar sesión')
@section('content')
<div class="access-scene">
    <div class="access-card">
        <section class="access-form-side">
            <a class="access-brand" href="{{ route('login') }}">lukia<span>●</span></a>
            <div class="access-copy">
                <h1>{{ $register ? 'Crea tu espacio financiero' : 'Bienvenido a tu espacio financiero' }}</h1>
                @if($register)<p>Organiza tus movimientos y empieza a entender mejor tu dinero.</p>@endif
            </div>
            <form class="access-form" method="post" action="{{ $register ? route('register') : route('login') }}">@csrf
                @if($register)<label for="name">Nombre</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name">@endif
                <label for="email">Correo electrónico</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                <label for="password">Contraseña</label><input type="password" id="password" name="password" required @if($register) minlength="8" aria-describedby="password-help" @endif autocomplete="{{ $register?'new-password':'current-password' }}">
                @if($register)<small id="password-help">Usa al menos 8 caracteres.</small><label for="password_confirmation">Repite tu contraseña</label><input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">@endif
                <button>{{ $register ? 'Crear mi cuenta' : 'Iniciar sesión' }}</button>
            </form>
            <a class="access-switch" href="{{ $register ? route('login') : route('register') }}">{{ $register ? 'Ya tengo una cuenta' : 'Crear una cuenta' }}</a>
        </section>

        <section class="access-visual" aria-label="Resumen visual de las funciones de Lukia">
            <div class="access-slogan">Tus finanzas, más claras</div>
            <div class="visual-blob blob-one"></div><div class="visual-blob blob-two"></div>
            <article class="floating-finance balance-preview"><span>Balance mensual</span><strong>$450.000</strong><div class="mini-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
            <article class="floating-finance expense-preview"><div><span class="preview-icon">↘</span><span>Gastos</span></div><strong>$230.000</strong><div class="preview-progress"><i></i></div></article>
            <article class="floating-finance budget-preview"><div><span class="preview-icon target">◎</span><span>Presupuestos</span></div><div class="budget-lines"><i></i><i></i><i></i><i></i></div></article>
        </section>
    </div>
</div>
@endsection

@extends('layout')
@section('title',$register?'Crear cuenta':'Iniciar sesión')
@section('content')
<div class="auth-layout">
    <section class="auth-story">
        <span class="eyebrow">TU DINERO, EN ORDEN</span>
        <h1>Decide mejor.<br><em>Vive más tranquilo.</em></h1>
        <p>Centraliza tus movimientos, controla tus límites y avanza hacia tus metas desde un solo lugar.</p>
        <div class="auth-features"><span>Balance mensual</span><span>Presupuestos</span><span>Metas de ahorro</span><span>Recordatorios</span></div>
        <div class="auth-preview" aria-hidden="true"><div class="preview-head"><span>Resumen del mes</span><small>Noviembre</small></div><strong>$ 1.245.000</strong><div class="preview-bars"><i style="height:42%"></i><i style="height:68%"></i><i style="height:51%"></i><i style="height:84%"></i><i style="height:62%"></i><i style="height:92%"></i></div></div>
    </section>
    <section class="auth-panel">
        <div class="auth-card">
            <span class="auth-kicker">{{ $register?'NUEVA CUENTA':'BIENVENIDO DE NUEVO' }}</span>
            <h2>{{ $register?'Crea tu espacio financiero':'Ingresa a Lukia' }}</h2>
            <p>{{ $register?'Empieza a organizar tus finanzas personales.':'Continúa organizando tus movimientos y objetivos.' }}</p>
            <form method="post" action="{{ $register ? route('register') : route('login') }}">@csrf
                @if($register)<label class="form-label" for="name">Nombre</label><input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name" placeholder="Tu nombre completo">@endif
                <label class="form-label" for="email">Correo electrónico</label><input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nombre@correo.com">
                <label class="form-label" for="password">Contraseña</label><input class="form-control mb-3" type="password" id="password" name="password" required @if($register) minlength="8" aria-describedby="password-help" @endif autocomplete="{{ $register?'new-password':'current-password' }}" placeholder="••••••••">
                @if($register)<p id="password-help" class="small text-secondary">Usa al menos 8 caracteres.</p><label class="form-label" for="password_confirmation">Repite tu contraseña</label><input class="form-control mb-3" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">@endif
                <button class="btn btn-primary w-100 mt-2">{{ $register?'Crear mi cuenta':'Iniciar sesión' }}</button>
            </form>
            <p class="auth-switch">{{ $register?'¿Ya tienes cuenta?':'¿Primera vez aquí?' }} <a href="{{ $register ? route('login') : route('register') }}">{{ $register?'Inicia sesión':'Crea tu cuenta' }}</a></p>
        </div>
    </section>
</div>
@endsection

@extends('layout')
@section('title','Mi perfil')
@section('content')
<div class="page-heading"><div><span class="eyebrow">TU CUENTA</span><h1>Mi perfil</h1><p>Actualiza tus datos de acceso y revisa tu actividad.</p></div><a class="btn btn-outline-dark" href="{{ route('categories.index') }}">Administrar categorías</a></div>

<div class="profile-summary surface mb-4"><span class="profile-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><div><h2>{{ auth()->user()->name }}</h2><p>{{ auth()->user()->email }}</p></div><div class="profile-counts"><span><strong>{{ $counts['transactions'] }}</strong> movimientos</span><span><strong>{{ $counts['categories'] }}</strong> categorías</span><span><strong>{{ $counts['goals'] }}</strong> metas</span></div></div>

<div class="row g-4">
    <section class="col-lg-6"><div class="surface form-card"><span class="eyebrow">INFORMACIÓN</span><h2>Datos personales</h2><form method="post" action="{{ route('profile.update') }}">@csrf @method('PATCH')<label class="form-label" for="profile_name">Nombre</label><input class="form-control mb-3" id="profile_name" name="name" value="{{ old('name',auth()->user()->name) }}" maxlength="80" required><label class="form-label" for="profile_email">Correo electrónico</label><input class="form-control mb-4" type="email" id="profile_email" name="email" value="{{ old('email',auth()->user()->email) }}" required><button class="btn btn-primary">Guardar cambios</button></form></div></section>
    <section class="col-lg-6"><div class="surface form-card"><span class="eyebrow">SEGURIDAD</span><h2>Cambiar contraseña</h2><form method="post" action="{{ route('profile.password') }}">@csrf @method('PATCH')<label class="form-label" for="current_password">Contraseña actual</label><input class="form-control mb-3" type="password" id="current_password" name="current_password" required><label class="form-label" for="new_password">Nueva contraseña</label><input class="form-control mb-3" type="password" id="new_password" name="password" minlength="8" required><label class="form-label" for="password_confirmation">Confirmar contraseña</label><input class="form-control mb-4" type="password" id="password_confirmation" name="password_confirmation" minlength="8" required><button class="btn btn-primary">Actualizar contraseña</button></form></div></section>
</div>
@endsection

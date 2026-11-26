<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Tu dinero, en orden') · Lukia</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lukia.css') }}?v={{ filemtime(public_path('lukia.css')) }}">
</head>
<body class="{{ auth()->check() ? 'app-body' : 'public-body' }}">
<a class="visually-hidden-focusable" href="#contenido">Ir al contenido</a>

@if(session('status') || $errors->any())
    <div class="notification-stack" aria-live="assertive" aria-atomic="true">
        @if(session('status'))<div class="lukia-notice lukia-notice-success" role="status" data-notice><div><strong>Listo</strong><p>{{ session('status') }}</p></div><button type="button" class="notice-close" data-notice-close aria-label="Cerrar notificación">×</button></div>@endif
        @if($errors->any())<div class="lukia-notice lukia-notice-error" role="alert" data-notice><div><strong>Revisa estos datos</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" class="notice-close" data-notice-close aria-label="Cerrar notificación">×</button></div>@endif
    </div>
@endif

@auth
    <div class="app-shell">
        <aside class="sidebar" data-sidebar>
            <div class="sidebar-head"><a class="brand brand-light" href="{{ route('dashboard') }}">lukia<span>●</span></a><button class="sidebar-close" type="button" data-sidebar-close aria-label="Cerrar menú">×</button></div>
            <div class="profile-card"><span class="profile-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div></div>
            <nav class="sidebar-nav" aria-label="Navegación principal">
                <a class="{{ request()->routeIs('dashboard') || request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13h6V4H4v9Zm0 7h6v-5H4v5Zm10 0h6v-9h-6v9Zm0-16v5h6V4h-6Z"/></svg><span>Resumen</span></a>
                <a class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}" href="{{ route('budgets.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7H5.5A1.5 1.5 0 0 1 4 5.5 1.5 1.5 0 0 1 5.5 4H18v2h2V4a2 2 0 0 0-2-2H5.5A3.5 3.5 0 0 0 2 5.5V18a4 4 0 0 0 4 4h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Zm0 13H6a2 2 0 0 1-2-2V8.66c.46.22.97.34 1.5.34H20v11Zm-4-6a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg><span>Presupuestos</span></a>
                <a class="{{ request()->routeIs('goals.*') ? 'active' : '' }}" href="{{ route('goals.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2Zm0 4a6 6 0 1 0 6 6h-2a4 4 0 1 1-4-4V6Zm0 4a2 2 0 1 0 2 2h-2v-2Zm8.7-8.7-3 3H15v2.7L12 10l2 2 3-3h2.7l3-3-2-1 1-2-1-1Z"/></svg><span>Metas</span></a>
                <a class="{{ request()->routeIs('reminders.*') ? 'active' : '' }}" href="{{ route('reminders.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-8h16v8Zm0-10H4V7a1 1 0 0 1 1-1h1v2h2V6h8v2h2V6h1a1 1 0 0 1 1 1v2Z"/></svg><span>Recordatorios</span></a>
            </nav>
            <div class="sidebar-foot"><div class="sidebar-tip"><span>Consejo</span><p>Registra tus movimientos con frecuencia para mantener tu resumen al día.</p></div><form method="post" action="{{ route('logout') }}">@csrf<button class="logout-button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17v3H5V4h5v3h2V2H3v20h9v-5h-2Zm9-6h-9v2h9l-3 3 1.4 1.4L22.8 12l-5.4-5.4L16 8l3 3Z"/></svg>Cerrar sesión</button></form></div>
        </aside>
        <div class="sidebar-backdrop" data-sidebar-close></div>
        <div class="app-main">
            <header class="app-topbar"><button class="menu-button" type="button" data-sidebar-open aria-label="Abrir menú" aria-expanded="false"><span></span><span></span><span></span></button><div><span class="topbar-label">Hoy</span><strong>{{ ucfirst(now()->locale('es')->translatedFormat('l, j \d\e F')) }}</strong></div><a class="quick-action" href="{{ route('dashboard') }}#nuevo-movimiento"><span>+</span> Nuevo movimiento</a></header>
            <main id="contenido" class="page-container">@yield('content')</main>
            <footer class="app-footer">Lukia · Proyecto académico de Mayer Gómez y Milton Muñoz</footer>
        </div>
    </div>
@else
    <header class="topbar"><div class="container d-flex justify-content-between align-items-center gap-3 py-3"><a class="brand" href="{{ route('login') }}">lukia<span>●</span></a><span class="small">Finanzas personales</span></div></header>
    <main id="contenido" class="container py-5">@yield('content')</main>
    <footer class="container pb-4 small text-secondary">Lukia · Proyecto académico de Mayer Gómez y Milton Muñoz</footer>
@endauth

<script src="{{ asset('lukia.js') }}?v={{ filemtime(public_path('lukia.js')) }}" defer></script>
</body>
</html>

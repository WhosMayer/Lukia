<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Tu dinero, en orden') · Lukia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400..900&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lukia.css') }}?v={{ filemtime(public_path('lukia.css')) }}">
</head>
<body class="{{ auth()->check() ? 'app-body chosen-app' : 'public-body chosen-access' }}">
<a class="visually-hidden-focusable" href="#contenido">Ir al contenido</a>

@if(session('status') || $errors->any())
    <div class="notification-stack" aria-live="assertive" aria-atomic="true">
        @if(session('status'))<div class="lukia-notice lukia-notice-success" role="status" data-notice><div><strong>Listo</strong><p>{{ session('status') }}</p></div><button type="button" class="notice-close" data-notice-close aria-label="Cerrar notificación">×</button></div>@endif
        @if($errors->any())<div class="lukia-notice lukia-notice-error" role="alert" data-notice><div><strong>Revisa estos datos</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" class="notice-close" data-notice-close aria-label="Cerrar notificación">×</button></div>@endif
    </div>
@endif

@auth
    <div class="app-shell">
        <aside class="sidebar rail-sidebar" data-sidebar>
            <div class="rail-brand"><a href="{{ route('dashboard') }}" aria-label="Lukia">lukia<span>●</span></a><button class="sidebar-close" type="button" data-sidebar-close aria-label="Cerrar menú">×</button></div>
            <nav class="sidebar-nav rail-nav" aria-label="Navegación principal">
                <a data-label="Resumen" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.8 12 3l9 7.8V21h-6v-6H9v6H3V10.8Zm2 1V19h2v-6h10v6h2v-7.2l-7-6.1-7 6.1Z"/></svg><span>Resumen</span></a>
                <a data-label="Movimientos" class="{{ request()->routeIs('transactions.index','transactions.edit') ? 'active' : '' }}" href="{{ route('transactions.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v2H4V5Zm0 6h16v2H4v-2Zm0 6h16v2H4v-2Z"/></svg><span>Movimientos</span></a>
                <a data-label="Nuevo movimiento" class="{{ request()->routeIs('transactions.create') ? 'active' : '' }}" href="{{ route('transactions.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 5h2v14h-2V5Zm-6 6h14v2H5v-2Z"/></svg><span>Nuevo movimiento</span></a>
                <a data-label="Presupuestos" class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}" href="{{ route('budgets.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7H5.5A1.5 1.5 0 0 1 4 5.5 1.5 1.5 0 0 1 5.5 4H18v2h2V4a2 2 0 0 0-2-2H5.5A3.5 3.5 0 0 0 2 5.5V18a4 4 0 0 0 4 4h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Zm0 13H6a2 2 0 0 1-2-2V9h16v11Zm-4-6a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg><span>Presupuestos</span></a>
                <a data-label="Metas" class="{{ request()->routeIs('goals.*') ? 'active' : '' }}" href="{{ route('goals.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10h-2a8 8 0 1 1-8-8V2Zm0 4a6 6 0 1 0 6 6h-2a4 4 0 1 1-4-4V6Zm0 4a2 2 0 1 0 2 2h-2v-2Zm8.7-8.7-3 3H15v2.7L12 10l2 2 3-3h2.7l3-3-2-1 1-2-1-1Z"/></svg><span>Metas</span></a>
                <a data-label="Recordatorios" class="{{ request()->routeIs('reminders.*') ? 'active' : '' }}" href="{{ route('reminders.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-8h16v8Zm0-10H4V7a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2Z"/></svg><span>Recordatorios</span></a>
                <a data-label="Reportes" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10h3v10H4Zm6 0V4h3v16h-3Zm6 0v-7h3v7h-3Z"/></svg><span>Reportes</span></a>
                <a data-label="Asistente" class="{{ request()->routeIs('assistant.*') ? 'active' : '' }}" href="{{ route('assistant.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7v2a4 4 0 0 0 4 4h1v-5H7V9a5 5 0 0 1 10 0v1h-3v5h2a3 3 0 0 1-3 3h-2v2h2a5 5 0 0 0 5-5 4 4 0 0 0 1-7.87A7 7 0 0 0 12 2Z"/></svg><span>Asistente</span></a>
            </nav>
            <div class="rail-footer"><a class="rail-avatar {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}" title="Mi perfil">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</a><form method="post" action="{{ route('logout') }}">@csrf<button class="rail-logout" data-label="Cerrar sesión" aria-label="Cerrar sesión"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17v3H5V4h5v3h2V2H3v20h9v-5h-2Zm9-6h-9v2h9l-3 3 1.4 1.4L22.8 12l-5.4-5.4L16 8l3 3Z"/></svg><span>Cerrar sesión</span></button></form></div>
        </aside>
        <div class="sidebar-backdrop" data-sidebar-close></div>
        <div class="app-main">
            <header class="mobile-appbar"><button class="menu-button" type="button" data-sidebar-open aria-label="Abrir menú" aria-expanded="false"><span></span><span></span><span></span></button><a class="brand" href="{{ route('dashboard') }}">lukia<span>●</span></a><a class="mobile-add" href="{{ route('transactions.create') }}">+</a></header>
            <main id="contenido" class="page-container">@yield('content')</main>
            <footer class="app-footer">Lukia · Proyecto académico de Mayer Gómez y Milton Muñoz</footer>
        </div>
    </div>
@else
    <main id="contenido" class="access-main">@yield('content')</main>
@endauth

<script src="{{ asset('lukia.js') }}?v={{ filemtime(public_path('lukia.js')) }}" defer></script>
</body>
</html>

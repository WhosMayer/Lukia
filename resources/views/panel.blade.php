@extends('layout')
@section('title','Mi resumen')
@section('content')
<div class="summary-head">
    <div><h1>Mi resumen</h1><p>Este es el estado de tus finanzas. Todos los montos están en COP.</p></div>
    <div class="summary-actions"><form class="month-picker" method="get"><span>▣</span><input type="month" name="month" value="{{ $month }}" aria-label="Mes del resumen"><button class="visually-hidden">Consultar</button></form><a class="add-movement-button" href="{{ route('transactions.create') }}"><span>+</span> Agregar movimiento</a></div>
</div>

<div class="overview-grid mb-4">
    <section class="balance-hero"><div class="balance-hero-top"><h2>Balance total</h2><span>=</span></div><strong>$ {{ number_format(($income-$expense)/100,2,',','.') }}</strong><p>Ingresos menos gastos</p><i class="balance-wave wave-a"></i><i class="balance-wave wave-b"></i></section>
    <div class="cashflow-stack">
        <section class="cashflow-card cashflow-income"><span class="cashflow-icon">↗</span><div><h2>Ingresos</h2><strong>$ {{ number_format($income/100,2,',','.') }}</strong></div><i></i></section>
        <section class="cashflow-card cashflow-expense"><span class="cashflow-icon">↘</span><div><h2>Gastos</h2><strong>$ {{ number_format($expense/100,2,',','.') }}</strong></div><i></i></section>
    </div>
    <figure class="surface overview-chart" id="graficos"><figcaption><h2>Ingresos y gastos</h2><div class="chart-legend"><span><i class="legend-income"></i>Ingresos</span><span><i class="legend-expense"></i>Gastos</span></div></figcaption>@if($hasChartData)<div class="overview-bars" role="img" aria-label="Ingresos y gastos de los últimos seis meses">@foreach($monthlySeries as $point)<div><div class="overview-bar-pair">@if($point['income']>0)<i class="income" tabindex="0" data-chart-bar data-tooltip="{{ $point['label'] }} · Ingresos: $ {{ number_format($point['income']/100,2,',','.') }}" aria-label="Ingresos de {{ $point['key'] }}: $ {{ number_format($point['income']/100,2,',','.') }}" style="height:{{ max(5,round(($point['income']/$monthlyMax)*100)) }}%"></i>@endif @if($point['expense']>0)<i class="expense" tabindex="0" data-chart-bar data-tooltip="{{ $point['label'] }} · Gastos: $ {{ number_format($point['expense']/100,2,',','.') }}" aria-label="Gastos de {{ $point['key'] }}: $ {{ number_format($point['expense']/100,2,',','.') }}" style="height:{{ max(5,round(($point['expense']/$monthlyMax)*100)) }}%"></i>@endif</div><span>{{ $point['label'] }}</span></div>@endforeach</div>@else<div class="overview-chart-empty"><span>▥</span><strong>Sin datos para mostrar</strong><p>Las barras aparecerán cuando registres ingresos o gastos.</p></div>@endif</figure>
</div>

<div class="module-grid mb-4">
    <section class="surface module-card budget-module">
        <header><div><span class="module-icon budget">≋</span><h2>Presupuestos</h2></div><a href="{{ route('budgets.index',['month'=>$month]) }}">Ver todos</a></header>
        @if($budgetOverview->isEmpty())<div class="module-empty"><p>Aún no tienes presupuestos para este mes.</p><a href="{{ route('budgets.index',['month'=>$month]) }}">Crear presupuesto</a></div>@else<div class="budget-rings">@foreach($budgetOverview as $budget)<article><div class="budget-ring" style="--progress:{{ $budget['progress'] }}"><span>{{ $budget['progress'] }}%</span></div><strong>{{ $budget['name'] }}</strong><small>$ {{ number_format($budget['spent']/100,0,',','.') }} de $ {{ number_format($budget['limit']/100,0,',','.') }}</small></article>@endforeach</div>@endif
    </section>

    <section class="surface module-card goal-module">
        <header><div><span class="module-icon goal">◎</span><h2>Metas de ahorro</h2></div><a href="{{ route('goals.index') }}">Ver todas</a></header>
        @if($featuredGoal)<div class="featured-goal"><div class="goal-illustration"><i></i><i></i><i></i></div><div><h3>{{ $featuredGoal->name }}</h3><p>$ {{ number_format($featuredGoal->saved_cents/100,0,',','.') }} de $ {{ number_format($featuredGoal->target_cents/100,0,',','.') }}</p><div class="goal-progress"><i style="width:{{ $featuredGoal->progress }}%"></i></div></div><span>{{ $featuredGoal->progress }}%</span></div>@else<div class="module-empty"><p>Crea una meta y sigue tu avance.</p><a href="{{ route('goals.index') }}">Crear meta</a></div>@endif
    </section>

    <section class="surface module-card movements-module">
        <header><div><span class="module-icon movement">↔</span><h2>Últimos movimientos</h2></div><a href="{{ route('transactions.index') }}">Ver todos</a></header>
        @if($transactions->isEmpty())<div class="module-empty"><p>No hay movimientos en este mes.</p><a href="{{ route('transactions.create') }}">Agregar movimiento</a></div>@else<div class="recent-list">@foreach($transactions->take(5) as $item)<article><span class="recent-icon {{ $item->type }}">{{ $item->type==='income'?'↗':'↘' }}</span><div><strong>{{ $item->description ?: $item->category->name }}</strong><small>{{ $item->date->locale('es')->translatedFormat('d M Y') }}</small></div><b class="{{ $item->type }}">{{ $item->type==='income'?'+':'−' }} $ {{ number_format($item->amount_cents/100,2,',','.') }}</b></article>@endforeach</div>@endif
    </section>

    <section class="surface module-card reminders-module">
        <header><div><span class="module-icon reminder">▣</span><h2>Recordatorios</h2></div><a href="{{ route('reminders.index') }}">Ver todos</a></header>
        @if($upcomingReminders->isEmpty())<div class="module-empty compact"><p>No tienes movimientos programados.</p><a href="{{ route('reminders.index') }}">Crear recordatorio</a></div>@else<div class="timeline-list">@foreach($upcomingReminders->take(3) as $reminder)<a href="{{ route('transactions.create',['reminder'=>$reminder->id]) }}"><i></i><div><strong>{{ $reminder->title }}</strong><small>{{ $reminder->due_date->isToday() ? 'Hoy' : $reminder->due_date->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</small></div><span>{{ $reminder->due_date->isToday() ? 'Hoy' : $reminder->due_date->locale('es')->diffForHumans(['parts'=>1]) }}</span></a>@endforeach</div>@endif
    </section>
</div>

<div class="dashboard-workspace" id="todos-movimientos">
    <section>
        <div class="surface section-card"><div class="section-card-header"><div><span class="eyebrow">ACTIVIDAD</span><h2>Movimientos del mes</h2></div><span class="soft-badge">{{ $transactions->total() }} registros</span></div>@if($transactions->isEmpty())<div class="empty-state"><div class="empty-state-mark">+</div><h3>Tu mes empieza aquí</h3><p>Registra un ingreso o gasto para construir tu resumen financiero.</p></div>@else<div class="table-responsive"><table class="table transaction-table"><caption class="visually-hidden">Movimientos de {{ $month }}</caption><thead><tr><th>Detalle</th><th>Tipo</th><th class="text-end">Monto</th><th class="text-end">Acciones</th></tr></thead><tbody>@foreach($transactions as $item)<tr><td><strong>{{ $item->description ?: $item->category->name }}</strong><small>{{ $item->date->format('d M Y') }} · {{ $item->category->name }}</small></td><td><span class="type-pill {{ $item->type }}">{{ $item->type==='income'?'Ingreso':'Gasto' }}</span></td><td class="text-end amount {{ $item->type }}">{{ $item->type==='income'?'+':'−' }} $ {{ number_format($item->amount_cents/100,2,',','.') }}</td><td class="text-end"><a class="table-action" href="{{ route('transactions.edit',$item) }}">Editar</a><form class="d-inline" method="post" action="{{ route('transactions.destroy',$item) }}" data-confirm="¿Eliminar este movimiento? Esta acción no se puede deshacer.">@csrf @method('DELETE')<button class="table-action danger">Eliminar</button></form></td></tr>@endforeach</tbody></table></div><nav class="pagination-row" aria-label="Páginas de movimientos">@if($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">Anterior</a>@else<span></span>@endif<small>Página {{ $transactions->currentPage() }} de {{ $transactions->lastPage() }}</small>@if($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Siguiente</a>@endif</nav>@endif</div>
        <div class="surface category-manager mt-4"><div><span class="eyebrow">ORGANIZACIÓN</span><h2>Tus categorías</h2><p>{{ $categories->pluck('name')->join(' · ') }}</p><a class="soft-link" href="{{ route('categories.index') }}">Administrar categorías</a></div><form method="post" action="{{ route('categories.store') }}">@csrf<label class="visually-hidden" for="category_name">Nueva categoría</label><input class="form-control" id="category_name" name="name" required maxlength="80" placeholder="Nueva categoría"><button class="btn btn-outline-dark">Agregar</button></form></div>
    </section>
</div>
@endsection

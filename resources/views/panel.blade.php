@extends('layout')
@section('title','Mi resumen')
@section('content')
<div class="dashboard-heading">
    <div><span class="eyebrow">PANORAMA FINANCIERO</span><h1>Hola, {{ explode(' ',auth()->user()->name)[0] }}</h1><p>Este es el estado de tus finanzas. Todos los montos están en COP.</p></div>
    <form class="period-control" method="get"><label for="month">Periodo</label><input type="month" id="month" name="month" value="{{ $month }}" required><button>Actualizar</button></form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="metric-card metric-income"><div class="metric-icon">↗</div><div><span>Ingresos del mes</span><strong>$ {{ number_format($income/100,2,',','.') }}</strong><small>Dinero recibido</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-expense"><div class="metric-icon">↘</div><div><span>Gastos del mes</span><strong>$ {{ number_format($expense/100,2,',','.') }}</strong><small>Dinero utilizado</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-balance"><div class="metric-icon">=</div><div><span>Balance disponible</span><strong>$ {{ number_format(($income-$expense)/100,2,',','.') }}</strong><small>Ingresos menos gastos</small></div></section></div>
</div>

<section class="surface reminder-strip mb-4">
    <div class="reminder-strip-title"><span class="reminder-bell">◷</span><div><span class="eyebrow">TU AGENDA</span><h2>Próximos recordatorios</h2></div></div>
    @if($upcomingReminders->isEmpty())
        <p class="reminder-strip-empty">No tienes movimientos programados. Crea un recordatorio para mantener tu registro al día.</p>
    @else
        <div class="reminder-strip-list">@foreach($upcomingReminders as $reminder)<a href="{{ route('dashboard',['month'=>$reminder->due_date->format('Y-m'),'reminder'=>$reminder->id]) }}"><span class="strip-date">{{ $reminder->due_date->format('d') }}<small>{{ $reminder->due_date->locale('es')->translatedFormat('M') }}</small></span><span><strong>{{ $reminder->title }}</strong><small>{{ $reminder->category->name }} · $ {{ number_format($reminder->amount_cents/100,0,',','.') }}</small></span></a>@endforeach</div>
    @endif
    <a class="strip-action" href="{{ route('reminders.index') }}">{{ $overdueReminders ? $overdueReminders.' vencidos' : 'Ver agenda' }}</a>
</section>

<div class="row g-4 mb-4">
    <section class="col-xl-7">
        <figure class="surface chart-card h-100 mb-0">
            <figcaption class="chart-heading"><div><span class="eyebrow">ÚLTIMOS 6 MESES</span><h2>Ingresos y gastos</h2></div><div class="chart-legend" aria-label="Leyenda"><span><i class="legend-income"></i>Ingresos</span><span><i class="legend-expense"></i>Gastos</span></div></figcaption>
            <div class="monthly-chart" role="img" aria-label="Comparación de ingresos y gastos durante los últimos seis meses">@foreach($monthlySeries as $point)<div class="month-column"><div class="month-bars"><div class="chart-bar chart-bar-income" style="height:{{ $point['income'] > 0 ? max(6,round(($point['income']/$monthlyMax)*100)) : 0 }}%" title="Ingresos de {{ $point['key'] }}: $ {{ number_format($point['income']/100,2,',','.') }}"></div><div class="chart-bar chart-bar-expense" style="height:{{ $point['expense'] > 0 ? max(6,round(($point['expense']/$monthlyMax)*100)) : 0 }}%" title="Gastos de {{ $point['key'] }}: $ {{ number_format($point['expense']/100,2,',','.') }}"></div></div><span class="month-label">{{ $point['label'] }}</span></div>@endforeach</div>
        </figure>
    </section>
    <section class="col-xl-5">
        <figure class="surface chart-card h-100 mb-0"><figcaption class="chart-heading"><div><span class="eyebrow">DISTRIBUCIÓN</span><h2>Gastos por categoría</h2></div></figcaption>@if($categorySeries->isEmpty())<div class="chart-empty"><p>Registra gastos en este mes para ver su distribución.</p></div>@else<div class="category-chart">@foreach($categorySeries as $category)<div class="category-row"><div><span>{{ $category['name'] }}</span><strong>$ {{ number_format($category['total']/100,2,',','.') }}</strong></div><div class="category-track" role="progressbar" aria-label="{{ $category['name'] }}" aria-valuenow="{{ $category['share'] }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $category['share'] }}%"></span></div><small>{{ $category['share'] }}% del total</small></div>@endforeach</div>@endif</figure>
    </section>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><section class="surface planning-card"><div class="planning-icon budget-icon">$</div><div class="planning-content"><span class="eyebrow">PRESUPUESTOS</span><h2>Control del mes</h2>@if($budgetLimit>0)<p>$ {{ number_format($budgetSpent/100,2,',','.') }} de $ {{ number_format($budgetLimit/100,2,',','.') }}</p><div class="progress"><div class="progress-bar {{ $budgetSpent>$budgetLimit?'bg-danger':'' }}" style="width:{{ min(100,(int)round(($budgetSpent/$budgetLimit)*100)) }}%"></div></div>@else<p>Aún no has definido límites para este mes.</p>@endif<a href="{{ route('budgets.index',['month'=>$month]) }}">Administrar presupuestos</a></div></section></div>
    <div class="col-md-6"><section class="surface planning-card"><div class="planning-icon goals-icon">◎</div><div class="planning-content"><span class="eyebrow">METAS</span><h2>Tus objetivos</h2>@if($goalsTarget>0)<p>$ {{ number_format($goalsSaved/100,2,',','.') }} ahorrados de $ {{ number_format($goalsTarget/100,2,',','.') }}</p><small>{{ $activeGoals }} metas todavía en progreso.</small>@else<p>Crea una meta para comenzar tu plan de ahorro.</p>@endif<a href="{{ route('goals.index') }}">Ver metas de ahorro</a></div></section></div>
</div>

<div class="row g-4">
    <section class="col-xl-8">
        <div class="surface section-card">
            <div class="section-card-header"><div><span class="eyebrow">ACTIVIDAD</span><h2>Movimientos del mes</h2></div><span class="soft-badge">{{ $transactions->total() }} registros</span></div>
            @if($transactions->isEmpty())<div class="empty-state"><div class="empty-state-mark">+</div><h3>Tu mes empieza aquí</h3><p>Registra un ingreso o gasto para construir tu resumen financiero.</p></div>@else<div class="table-responsive"><table class="table transaction-table"><caption class="visually-hidden">Movimientos de {{ $month }}</caption><thead><tr><th>Detalle</th><th>Tipo</th><th class="text-end">Monto</th><th class="text-end">Acciones</th></tr></thead><tbody>@foreach($transactions as $item)<tr><td><strong>{{ $item->description ?: $item->category->name }}</strong><small>{{ $item->date->format('d M Y') }} · {{ $item->category->name }}</small></td><td><span class="type-pill {{ $item->type }}">{{ $item->type==='income'?'Ingreso':'Gasto' }}</span></td><td class="text-end amount {{ $item->type }}">{{ $item->type==='income'?'+':'−' }} $ {{ number_format($item->amount_cents/100,2,',','.') }}</td><td class="text-end"><a class="table-action" href="{{ route('transactions.edit',$item) }}">Editar</a><form class="d-inline" method="post" action="{{ route('transactions.destroy',$item) }}" data-confirm="¿Eliminar este movimiento? Esta acción no se puede deshacer.">@csrf @method('DELETE')<button class="table-action danger">Eliminar</button></form></td></tr>@endforeach</tbody></table></div><nav class="pagination-row" aria-label="Páginas de movimientos">@if($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">Anterior</a>@else<span></span>@endif<small>Página {{ $transactions->currentPage() }} de {{ $transactions->lastPage() }}</small>@if($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Siguiente</a>@endif</nav>@endif
        </div>
        <div class="surface category-manager mt-4"><div><span class="eyebrow">ORGANIZACIÓN</span><h2>Tus categorías</h2><p>{{ $categories->pluck('name')->join(' · ') }}</p></div><form method="post" action="{{ route('categories.store') }}">@csrf<label class="visually-hidden" for="category_name">Nueva categoría</label><input class="form-control" id="category_name" name="name" required maxlength="80" placeholder="Nueva categoría"><button class="btn btn-outline-dark">Agregar</button></form></div>
    </section>
    <section class="col-xl-4" id="nuevo-movimiento"><div class="surface form-card sticky-card"><span class="eyebrow">REGISTRO RÁPIDO</span><h2>Nuevo movimiento</h2><p class="form-intro">Agrega un ingreso o gasto a tu balance.</p><form method="post" action="{{ route('transactions.store') }}">@csrf @include('transaction-form')</form></div></section>
</div>
@endsection

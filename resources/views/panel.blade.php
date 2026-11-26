@extends('layout')
@section('title','Mi resumen')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><span class="eyebrow">MI RESUMEN</span><h1 class="mt-2">Tu mes en números</h1><p class="text-secondary mb-0">Consulta los movimientos registrados. Todos los montos están en COP.</p></div><form class="d-flex align-items-end gap-2" method="get"><div><label class="form-label small" for="month">Mes</label><input class="form-control" type="month" id="month" name="month" value="{{ $month }}" required></div><button class="btn btn-outline-dark">Consultar</button></form></div>
<div class="row g-3 mb-4">@foreach([['Ingresos',$income,'income'],['Gastos',$expense,'expense'],['Balance',$income-$expense,'balance']] as [$label,$value,$class])<div class="col-md-4"><section class="surface p-4 {{ $class }}"><h2 class="h6">{{ $label }}</h2><p class="h2 fw-bold mb-0">$ {{ number_format($value/100,2,',','.') }}</p><small>{{ $label==='Balance'?'Ingresos menos gastos':'Total del mes seleccionado' }}</small></section></div>@endforeach</div>
<div class="row g-3 mb-4">
    <div class="col-md-6"><section class="surface planning-summary p-4 h-100"><div><span class="eyebrow">PRESUPUESTOS</span><h2 class="h5 mt-2">Control del mes</h2>@if($budgetLimit>0)<p class="mb-1">$ {{ number_format($budgetSpent/100,2,',','.') }} gastados de $ {{ number_format($budgetLimit/100,2,',','.') }}</p><div class="progress my-3"><div class="progress-bar {{ $budgetSpent>$budgetLimit?'bg-danger':'' }}" style="width:{{ min(100,(int)round(($budgetSpent/$budgetLimit)*100)) }}%"></div></div>@else<p class="text-secondary mb-3">Aún no has definido límites para este mes.</p>@endif</div><a class="btn btn-outline-dark" href="{{ route('budgets.index',['month'=>$month]) }}">Administrar presupuestos</a></section></div>
    <div class="col-md-6"><section class="surface planning-summary p-4 h-100"><div><span class="eyebrow">METAS</span><h2 class="h5 mt-2">Tus objetivos</h2>@if($goalsTarget>0)<p class="mb-1">$ {{ number_format($goalsSaved/100,2,',','.') }} ahorrados de $ {{ number_format($goalsTarget/100,2,',','.') }}</p><p class="small text-secondary">{{ $activeGoals }} metas todavía en progreso.</p>@else<p class="text-secondary mb-3">Crea una meta para comenzar tu plan de ahorro.</p>@endif</div><a class="btn btn-outline-dark" href="{{ route('goals.index') }}">Ver metas de ahorro</a></section></div>
</div>
<div class="row g-4 mb-4">
    <section class="col-lg-7">
        <figure class="surface p-4 h-100 mb-0">
            <figcaption class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                <div><span class="eyebrow">ÚLTIMOS 6 MESES</span><h2 class="h4 mt-2 mb-0">Ingresos y gastos</h2></div>
                <div class="chart-legend" aria-label="Leyenda"><span><i class="legend-income"></i>Ingresos</span><span><i class="legend-expense"></i>Gastos</span></div>
            </figcaption>
            <div class="monthly-chart" role="img" aria-label="Comparación de ingresos y gastos durante los últimos seis meses">
                @foreach($monthlySeries as $point)
                    <div class="month-column">
                        <div class="month-bars">
                            <div class="chart-bar chart-bar-income" style="height:{{ $point['income'] > 0 ? max(6,round(($point['income']/$monthlyMax)*100)) : 0 }}%" title="Ingresos de {{ $point['key'] }}: $ {{ number_format($point['income']/100,2,',','.') }}"></div>
                            <div class="chart-bar chart-bar-expense" style="height:{{ $point['expense'] > 0 ? max(6,round(($point['expense']/$monthlyMax)*100)) : 0 }}%" title="Gastos de {{ $point['key'] }}: $ {{ number_format($point['expense']/100,2,',','.') }}"></div>
                        </div>
                        <span class="month-label">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </figure>
    </section>
    <section class="col-lg-5">
        <figure class="surface p-4 h-100 mb-0">
            <figcaption><span class="eyebrow">DISTRIBUCIÓN DEL MES</span><h2 class="h4 mt-2 mb-4">Gastos por categoría</h2></figcaption>
            @if($categorySeries->isEmpty())
                <div class="chart-empty"><p class="text-secondary mb-0">Registra gastos en este mes para ver su distribución.</p></div>
            @else
                <div class="category-chart">
                    @foreach($categorySeries as $category)
                        <div class="category-row">
                            <div class="d-flex justify-content-between gap-3 small"><span>{{ $category['name'] }}</span><strong>$ {{ number_format($category['total']/100,2,',','.') }}</strong></div>
                            <div class="category-track" role="progressbar" aria-label="{{ $category['name'] }}" aria-valuenow="{{ $category['share'] }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $category['share'] }}%"></span></div>
                            <span class="category-share">{{ $category['share'] }}% del total</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </figure>
    </section>
</div>
<div class="row g-4"><section class="col-lg-8"><div class="surface p-4"><h2 class="h4 mb-4">Tus movimientos</h2>@if($transactions->isEmpty())<div class="empty"><h3 class="h5">Tu mes empieza aquí</h3><p class="text-secondary">Todavía no tienes movimientos en este mes.<br>Registra un ingreso o gasto para ver tu resumen.</p></div>@else<div class="table-responsive"><table class="table align-middle"><caption>Movimientos de {{ $month }}</caption><thead><tr><th>Fecha y detalle</th><th>Tipo</th><th class="text-end">Monto</th><th>Acciones</th></tr></thead><tbody>@foreach($transactions as $item)<tr><td><strong>{{ $item->description ?: $item->category->name }}</strong><div class="small text-secondary">{{ $item->date->format('Y-m-d') }} · {{ $item->category->name }}</div></td><td>{{ $item->type==='income'?'Ingreso':'Gasto' }}</td><td class="text-end text-nowrap">{{ $item->type==='income'?'+':'−' }} $ {{ number_format($item->amount_cents/100,2,',','.') }}</td><td><a class="btn btn-sm btn-outline-dark mb-1" href="{{ route('transactions.edit', $item) }}" aria-label="Editar {{ $item->description ?: $item->category->name }}">Editar</a><form method="post" action="{{ route('transactions.destroy', $item) }}" data-confirm="¿Eliminar este movimiento? Esta acción no se puede deshacer.">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" aria-label="Eliminar {{ $item->description ?: $item->category->name }}">Eliminar</button></form></td></tr>@endforeach</tbody></table></div><nav aria-label="Páginas de movimientos" class="d-flex justify-content-between">@if($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">Anterior</a>@endif<span class="small">Página {{ $transactions->currentPage() }} de {{ $transactions->lastPage() }}</span>@if($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Siguiente</a>@endif</nav>@endif</div>
<div class="surface p-4 mt-4"><h2 class="h5">Tus categorías</h2><p class="small text-secondary">{{ $categories->pluck('name')->join(' · ') }}</p><form class="d-flex gap-2 flex-wrap" method="post" action="{{ route('categories.store') }}">@csrf<div class="flex-grow-1"><label class="form-label" for="category_name">Nueva categoría</label><input class="form-control" id="category_name" name="name" required maxlength="80" placeholder="Por ejemplo, educación"></div><button class="btn btn-outline-dark align-self-end">Agregar</button></form></div></section>
<section class="col-lg-4"><div class="surface p-4"><h2 class="h4 mb-3">Nuevo movimiento</h2><form method="post" action="{{ route('transactions.store') }}">@csrf @include('transaction-form')</form></div></section></div>
@endsection

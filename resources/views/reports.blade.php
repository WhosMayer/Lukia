@extends('layout')
@section('title','Reportes')
@section('content')
<div class="page-heading report-heading"><div><span class="eyebrow">ANÁLISIS ANUAL</span><h1>Reportes</h1><p>Compara tus ingresos, gastos y balance durante el año.</p></div><div class="heading-actions"><form class="period-control" method="get"><label for="report_year">Año</label><select id="report_year" name="year">@foreach($availableYears as $availableYear)<option value="{{ $availableYear }}" @selected($year===$availableYear)>{{ $availableYear }}</option>@endforeach</select><button>Consultar</button></form><button class="btn btn-dark" type="button" data-print-report>Guardar como PDF</button></div></div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="metric-card metric-income"><div class="metric-icon">↗</div><div><span>Ingresos de {{ $year }}</span><strong>$ {{ number_format($income/100,2,',','.') }}</strong><small>Total anual</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-expense"><div class="metric-icon">↘</div><div><span>Gastos de {{ $year }}</span><strong>$ {{ number_format($expense/100,2,',','.') }}</strong><small>Total anual</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-balance"><div class="metric-icon">=</div><div><span>Balance de {{ $year }}</span><strong>$ {{ number_format(($income-$expense)/100,2,',','.') }}</strong><small>Ingresos menos gastos</small></div></section></div>
</div>

<div class="report-grid">
    <section class="surface section-card report-chart"><div class="section-card-header"><div><span class="eyebrow">EVOLUCIÓN</span><h2>Ingresos y gastos por mes</h2></div><div class="chart-legend"><span><i class="legend-income"></i>Ingresos</span><span><i class="legend-expense"></i>Gastos</span></div></div>
        @if($income || $expense)
            <div class="annual-bars" role="img" aria-label="Ingresos y gastos de {{ $year }}">@foreach($months as $month)<div><div class="annual-bar-pair">@if($month['income'])<i class="income" tabindex="0" data-tooltip="{{ $month['label'] }} · Ingresos: $ {{ number_format($month['income']/100,2,',','.') }}" style="height:{{ max(4,round(($month['income']/$maxMonth)*100)) }}%"></i>@endif @if($month['expense'])<i class="expense" tabindex="0" data-tooltip="{{ $month['label'] }} · Gastos: $ {{ number_format($month['expense']/100,2,',','.') }}" style="height:{{ max(4,round(($month['expense']/$maxMonth)*100)) }}%"></i>@endif</div><span>{{ $month['label'] }}</span></div>@endforeach</div>
        @else
            <div class="empty-state compact"><div class="empty-state-mark">▥</div><h3>Sin datos en {{ $year }}</h3><p>Registra movimientos para construir el reporte.</p></div>
        @endif
    </section>

    <section class="surface section-card"><div class="section-card-header"><div><span class="eyebrow">DISTRIBUCIÓN</span><h2>Gastos por categoría</h2></div></div>
        @if($categoryExpenses->isEmpty())<div class="empty-state compact"><p>No hay gastos para comparar.</p></div>@else<div class="report-category-list">@foreach($categoryExpenses as $category)<article><div><strong>{{ $category['name'] }}</strong><span>$ {{ number_format($category['total']/100,2,',','.') }}</span></div><div><i style="width:{{ $expense ? round(($category['total']/$expense)*100) : 0 }}%"></i></div><small>{{ $expense ? round(($category['total']/$expense)*100) : 0 }}% de los gastos</small></article>@endforeach</div>@endif
    </section>
</div>

<section class="surface section-card mt-4 report-table"><div class="section-card-header"><div><span class="eyebrow">DETALLE</span><h2>Resumen mensual de {{ $year }}</h2></div></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Mes</th><th class="text-end">Ingresos</th><th class="text-end">Gastos</th><th class="text-end">Balance</th></tr></thead><tbody>@foreach($months as $month)<tr><td class="text-capitalize">{{ $month['label'] }}</td><td class="text-end text-success">$ {{ number_format($month['income']/100,2,',','.') }}</td><td class="text-end text-danger">$ {{ number_format($month['expense']/100,2,',','.') }}</td><td class="text-end fw-bold">$ {{ number_format($month['balance']/100,2,',','.') }}</td></tr>@endforeach</tbody></table></div></section>
@endsection

@extends('layout')
@section('title','Movimientos')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">HISTORIAL FINANCIERO</span><h1>Movimientos</h1><p>Consulta, filtra y organiza todos tus ingresos y gastos.</p></div>
    <div class="heading-actions"><a class="btn btn-outline-dark" href="{{ route('transactions.export', request()->query()) }}">Exportar CSV</a><a class="btn btn-dark" href="{{ route('transactions.create') }}">Nuevo movimiento</a></div>
</div>

<form class="surface filter-panel mb-4" method="get" action="{{ route('transactions.index') }}">
    <div><label for="movement_q">Buscar</label><input class="form-control" id="movement_q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Descripción o categoría"></div>
    <div><label for="movement_type">Tipo</label><select class="form-select" id="movement_type" name="type"><option value="">Todos</option><option value="income" @selected(($filters['type'] ?? '')==='income')>Ingresos</option><option value="expense" @selected(($filters['type'] ?? '')==='expense')>Gastos</option></select></div>
    <div><label for="movement_category">Categoría</label><select class="form-select" id="movement_category" name="category_id"><option value="">Todas</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
    <div><label for="movement_from">Desde</label><input class="form-control" type="date" id="movement_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"></div>
    <div><label for="movement_to">Hasta</label><input class="form-control" type="date" id="movement_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"></div>
    <div class="filter-actions"><button class="btn btn-primary">Aplicar filtros</button><a class="btn btn-link" href="{{ route('transactions.index') }}">Limpiar</a></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="metric-card metric-income"><div class="metric-icon">↗</div><div><span>Ingresos filtrados</span><strong>$ {{ number_format($income/100,2,',','.') }}</strong><small>{{ $transactions->total() }} movimientos encontrados</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-expense"><div class="metric-icon">↘</div><div><span>Gastos filtrados</span><strong>$ {{ number_format($expense/100,2,',','.') }}</strong><small>Según los filtros aplicados</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-balance"><div class="metric-icon">=</div><div><span>Balance filtrado</span><strong>$ {{ number_format(($income-$expense)/100,2,',','.') }}</strong><small>Ingresos menos gastos</small></div></section></div>
</div>

<section class="surface section-card">
    <div class="section-card-header"><div><span class="eyebrow">RESULTADOS</span><h2>Historial</h2></div><a class="soft-link" href="{{ route('categories.index') }}">Administrar categorías</a></div>
    @if($transactions->isEmpty())
        <div class="empty-state"><div class="empty-state-mark">⌕</div><h3>No encontramos movimientos</h3><p>Prueba otros filtros o registra un nuevo ingreso o gasto.</p></div>
    @else
        <div class="table-responsive"><table class="table transaction-table align-middle"><thead><tr><th>Detalle</th><th>Fecha</th><th>Tipo</th><th class="text-end">Monto</th><th class="text-end">Acciones</th></tr></thead><tbody>
        @foreach($transactions as $transaction)
            <tr><td><strong>{{ $transaction->description ?: $transaction->category->name }}</strong><small>{{ $transaction->category->name }}</small></td><td>{{ $transaction->date->locale('es')->translatedFormat('d M Y') }}</td><td><span class="type-pill {{ $transaction->type }}">{{ $transaction->type === 'income' ? 'Ingreso' : 'Gasto' }}</span></td><td class="text-end amount {{ $transaction->type }}">{{ $transaction->type === 'income' ? '+' : '−' }} $ {{ number_format($transaction->amount_cents/100,2,',','.') }}</td><td class="text-end"><a class="table-action" href="{{ route('transactions.edit',$transaction) }}">Editar</a><form class="d-inline" method="post" action="{{ route('transactions.destroy',$transaction) }}" data-confirm="¿Eliminar este movimiento?">@csrf @method('DELETE')<button class="table-action danger">Eliminar</button></form></td></tr>
        @endforeach
        </tbody></table></div>
        <nav class="pagination-row" aria-label="Páginas de movimientos"><span>@if($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">Anterior</a>@endif</span><small>Página {{ $transactions->currentPage() }} de {{ $transactions->lastPage() }}</small><span>@if($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Siguiente</a>@endif</span></nav>
    @endif
</section>
@endsection

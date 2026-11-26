@extends('layout')
@section('title','Presupuestos')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><span class="eyebrow">PLAN DEL MES</span><h1 class="mt-2">Presupuestos</h1><p class="text-secondary mb-0">Define cuánto quieres gastar en cada categoría.</p></div>
    <form class="d-flex align-items-end gap-2" method="get">
        <div><label class="form-label small" for="month">Mes</label><input class="form-control" type="month" id="month" name="month" value="{{ $month }}" required></div>
        <button class="btn btn-outline-dark">Consultar</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="surface p-4"><h2 class="h6">Presupuesto total</h2><p class="h2 fw-bold mb-0">$ {{ number_format($totalBudget/100,2,',','.') }}</p><small>Para las categorías configuradas</small></section></div>
    <div class="col-md-4"><section class="surface p-4 expense"><h2 class="h6">Gastado</h2><p class="h2 fw-bold mb-0">$ {{ number_format($totalSpent/100,2,',','.') }}</p><small>Consumo dentro de los presupuestos</small></section></div>
    <div class="col-md-4"><section class="surface p-4 {{ $totalBudget-$totalSpent < 0 ? 'budget-danger' : 'income' }}"><h2 class="h6">Disponible</h2><p class="h2 fw-bold mb-0">$ {{ number_format(($totalBudget-$totalSpent)/100,2,',','.') }}</p><small>{{ $totalBudget-$totalSpent < 0 ? 'Presupuesto superado' : 'Monto restante del mes' }}</small></section></div>
</div>

<div class="row g-4">
    <section class="col-lg-8">
        <div class="surface p-4">
            <div class="d-flex justify-content-between align-items-center gap-3 mb-3"><h2 class="h4 mb-0">Presupuestos de {{ $month }}</h2><span class="badge text-bg-light">{{ $budgets->count() }} categorías</span></div>
            @if($budgets->isEmpty())
                <div class="empty"><h3 class="h5">Todavía no tienes presupuestos</h3><p class="text-secondary">Crea el primero para comenzar a controlar tus gastos del mes.</p></div>
            @else
                <div class="budget-list">
                @foreach($budgets as $budget)
                    <article class="budget-item {{ $budget->remaining_cents < 0 ? 'is-over' : '' }}">
                        <div class="d-flex justify-content-between gap-3"><div><h3 class="h5 mb-1">{{ $budget->category->name }}</h3><p class="small text-secondary mb-0">Gastado $ {{ number_format($budget->spent_cents/100,2,',','.') }} de $ {{ number_format($budget->amount_cents/100,2,',','.') }}</p></div><strong>{{ $budget->progress }}%</strong></div>
                        <div class="progress mt-3" role="progressbar" aria-label="Uso del presupuesto de {{ $budget->category->name }}" aria-valuenow="{{ $budget->progress }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar {{ $budget->remaining_cents < 0 ? 'bg-danger' : '' }}" style="width:{{ $budget->progress }}%"></div></div>
                        <div class="d-flex justify-content-between align-items-center mt-3"><span class="small {{ $budget->remaining_cents < 0 ? 'text-danger' : 'text-secondary' }}">{{ $budget->remaining_cents < 0 ? 'Excedido en' : 'Disponible' }} $ {{ number_format(abs($budget->remaining_cents)/100,2,',','.') }}</span><form method="post" action="{{ route('budgets.destroy', $budget) }}" data-confirm="¿Eliminar este presupuesto?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Eliminar</button></form></div>
                    </article>
                @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="col-lg-4"><div class="surface p-4 sticky-card"><h2 class="h4 mb-3">Definir presupuesto</h2><p class="small text-secondary">Si la categoría ya tiene presupuesto en este mes, el valor será actualizado.</p><form method="post" action="{{ route('budgets.store') }}">@csrf
        <label class="form-label" for="budget_month">Mes</label><input class="form-control mb-3" type="month" id="budget_month" name="month" value="{{ old('month',$month) }}" required>
        <label class="form-label" for="budget_category">Categoría</label><select class="form-select mb-3" id="budget_category" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>{{ $category->name }}</option>@endforeach</select>
        <label class="form-label" for="budget_amount">Límite en COP</label><input class="form-control mb-4" type="number" id="budget_amount" name="amount" min="0.01" max="999999999.99" step="0.01" value="{{ old('amount') }}" placeholder="Por ejemplo, 300000" required>
        <button class="btn btn-primary w-100">Guardar presupuesto</button>
    </form></div></section>
</div>
@endsection

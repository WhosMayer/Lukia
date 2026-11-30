@extends('layout')
@section('title','Recordatorios')
@section('content')
<div class="page-heading">
    <div><span class="eyebrow">AGENDA FINANCIERA</span><h1>Recordatorios</h1><p>Programa ingresos y gastos para que ningún movimiento se quede sin registrar.</p></div>
    <a class="btn btn-dark" href="#nuevo-recordatorio">Nuevo recordatorio</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="metric-mini"><span class="metric-mini-icon calendar-icon">{{ $pending->count() }}</span><div><strong>Pendientes</strong><small>Movimientos por registrar</small></div></section></div>
    <div class="col-md-4"><section class="metric-mini"><span class="metric-mini-icon week-icon">{{ $weekCount }}</span><div><strong>Próximos 7 días</strong><small>Recordatorios cercanos</small></div></section></div>
    <div class="col-md-4"><section class="metric-mini {{ $overdueCount ? 'metric-warning' : '' }}"><span class="metric-mini-icon alert-icon">{{ $overdueCount }}</span><div><strong>Vencidos</strong><small>{{ $overdueCount ? 'Requieren atención' : 'Todo está al día' }}</small></div></section></div>
</div>

<div class="row g-4">
    <section class="col-xl-8">
        <div class="surface section-card">
            <div class="section-card-header"><div><span class="eyebrow">PENDIENTES</span><h2>Próximos movimientos</h2></div><span class="soft-badge">{{ $pending->count() }} en agenda</span></div>
            @if($pending->isEmpty())
                <div class="empty-state"><div class="empty-state-mark">✓</div><h3>Tu agenda está libre</h3><p>Crea un recordatorio para organizar los próximos pagos o ingresos.</p></div>
            @else
                <div class="reminder-list">
                    @foreach($pending as $reminder)
                        @php($isOverdue = $reminder->due_date->isBefore(today()))
                        <article class="reminder-item {{ $isOverdue ? 'is-overdue' : '' }}">
                            <div class="reminder-date"><strong>{{ $reminder->due_date->format('d') }}</strong><span>{{ $reminder->due_date->locale('es')->translatedFormat('M') }}</span></div>
                            <div class="reminder-content">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1"><span class="type-pill {{ $reminder->type }}">{{ $reminder->type === 'income' ? 'Ingreso' : 'Gasto' }}</span>@if($reminder->frequency === 'monthly')<span class="soft-badge">Mensual</span>@endif @if($isOverdue)<span class="overdue-label">Vencido</span>@endif</div>
                                <h3>{{ $reminder->title }}</h3><p>{{ $reminder->category->name }} · $ {{ number_format($reminder->amount_cents/100,2,',','.') }}</p>
                            </div>
                            <div class="reminder-actions"><a class="btn btn-primary btn-sm" href="{{ route('transactions.create',['reminder'=>$reminder->id]) }}">Registrar movimiento</a><details class="inline-editor reminder-editor"><summary>Editar</summary><form method="post" action="{{ route('reminders.update',$reminder) }}">@csrf @method('PATCH')<label for="reminder_edit_title_{{ $reminder->id }}">Nombre</label><input class="form-control" id="reminder_edit_title_{{ $reminder->id }}" name="title" value="{{ $reminder->title }}" maxlength="100" required><label for="reminder_edit_type_{{ $reminder->id }}">Tipo</label><select class="form-select" id="reminder_edit_type_{{ $reminder->id }}" name="type"><option value="expense" @selected($reminder->type==='expense')>Gasto</option><option value="income" @selected($reminder->type==='income')>Ingreso</option></select><label for="reminder_edit_frequency_{{ $reminder->id }}">Repetición</label><select class="form-select" id="reminder_edit_frequency_{{ $reminder->id }}" name="frequency"><option value="once" @selected($reminder->frequency==='once')>Una vez</option><option value="monthly" @selected($reminder->frequency==='monthly')>Cada mes</option></select><label for="reminder_edit_category_{{ $reminder->id }}">Categoría</label><select class="form-select" id="reminder_edit_category_{{ $reminder->id }}" name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}" @selected($reminder->category_id===$category->id)>{{ $category->name }}</option>@endforeach</select><label for="reminder_edit_amount_{{ $reminder->id }}">Monto</label><input class="form-control" type="number" id="reminder_edit_amount_{{ $reminder->id }}" name="amount" value="{{ number_format($reminder->amount_cents/100,2,'.','') }}" min="0.01" step="0.01" required><label for="reminder_edit_date_{{ $reminder->id }}">Fecha</label><input class="form-control" type="date" id="reminder_edit_date_{{ $reminder->id }}" name="due_date" value="{{ $reminder->due_date->format('Y-m-d') }}" required><button class="btn btn-outline-dark">Guardar</button></form></details><form method="post" action="{{ route('reminders.destroy',$reminder) }}" data-confirm="¿Eliminar este recordatorio?">@csrf @method('DELETE')<button class="btn btn-link btn-sm text-danger">Eliminar</button></form></div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        @if($completed->isNotEmpty())
            <div class="surface section-card mt-4"><div class="section-card-header"><div><span class="eyebrow">HISTORIAL</span><h2>Registrados recientemente</h2></div></div><div class="completed-list">@foreach($completed as $reminder)<div><span class="completed-check">✓</span><div><strong>{{ $reminder->title }}</strong><small>{{ $reminder->completed_at->locale('es')->translatedFormat('d M Y') }} · $ {{ number_format($reminder->amount_cents/100,2,',','.') }}</small></div></div>@endforeach</div></div>
        @endif
    </section>

    <section class="col-xl-4" id="nuevo-recordatorio">
        <div class="surface form-card sticky-card"><span class="eyebrow">NUEVO</span><h2>Programar movimiento</h2><p class="form-intro">Lukia te lo mostrará en el panel cuando se acerque la fecha.</p>
            <form method="post" action="{{ route('reminders.store') }}">@csrf
                <label class="form-label" for="reminder_title">Nombre del recordatorio</label><input class="form-control mb-3" id="reminder_title" name="title" maxlength="100" value="{{ old('title') }}" placeholder="Por ejemplo, pagar arriendo" required>
                <div class="row g-3"><div class="col-6"><label class="form-label" for="reminder_type">Tipo</label><select class="form-select mb-3" id="reminder_type" name="type"><option value="expense" @selected(old('type')==='expense')>Gasto</option><option value="income" @selected(old('type')==='income')>Ingreso</option></select></div><div class="col-6"><label class="form-label" for="reminder_frequency">Repetición</label><select class="form-select mb-3" id="reminder_frequency" name="frequency"><option value="once" @selected(old('frequency')==='once')>Una vez</option><option value="monthly" @selected(old('frequency')==='monthly')>Cada mes</option></select></div></div>
                <label class="form-label" for="reminder_category">Categoría</label><select class="form-select mb-3" id="reminder_category" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>{{ $category->name }}</option>@endforeach</select>
                <label class="form-label" for="reminder_amount">Monto en COP</label><input class="form-control mb-3" type="number" id="reminder_amount" name="amount" min="0.01" max="999999999.99" step="0.01" value="{{ old('amount') }}" placeholder="Por ejemplo, 850000" required>
                <label class="form-label" for="reminder_due_date">Fecha programada</label><input class="form-control mb-4" type="date" id="reminder_due_date" name="due_date" value="{{ old('due_date',now()->addDay()->toDateString()) }}" required>
                <button class="btn btn-primary w-100">Guardar recordatorio</button>
            </form>
        </div>
    </section>
</div>
@endsection

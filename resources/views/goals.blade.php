@extends('layout')
@section('title','Metas de ahorro')
@section('content')
<div class="page-heading"><div><span class="eyebrow">PLAN DE AHORRO</span><h1>Metas</h1><p>Define objetivos y registra cada aporte que realices.</p></div><a class="btn btn-dark" href="#nueva-meta">Nueva meta</a></div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="metric-card metric-balance"><div class="metric-icon">◎</div><div><span>Objetivo total</span><strong>$ {{ number_format($totalTarget/100,2,',','.') }}</strong><small>Suma de tus metas</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-income"><div class="metric-icon">↗</div><div><span>Ahorrado</span><strong>$ {{ number_format($totalSaved/100,2,',','.') }}</strong><small>Aportes registrados</small></div></section></div>
    <div class="col-md-4"><section class="metric-card metric-expense"><div class="metric-icon">…</div><div><span>Por completar</span><strong>$ {{ number_format(max(0,$totalTarget-$totalSaved)/100,2,',','.') }}</strong><small>Distancia restante</small></div></section></div>
</div>

<div class="row g-4">
    <section class="col-lg-8">
        @if($goals->isEmpty())
            <div class="surface empty"><h2 class="h4">Tu primera meta empieza aquí</h2><p class="text-secondary">Puede ser un viaje, un equipo, un fondo de emergencia o cualquier objetivo personal.</p></div>
        @else
            <div class="goal-grid">
            @foreach($goals as $goal)
                <article class="surface p-4 goal-card {{ $goal->progress >= 100 ? 'is-complete' : '' }}">
                    <div class="d-flex justify-content-between gap-3"><div><span class="eyebrow">{{ $goal->progress >= 100 ? 'META COMPLETADA' : 'EN PROGRESO' }}</span><h2 class="h4 mt-2 mb-1">{{ $goal->name }}</h2>@if($goal->target_date)<p class="small text-secondary mb-0">Fecha objetivo: {{ $goal->target_date->format('Y-m-d') }}</p>@endif</div><strong class="goal-percent">{{ $goal->progress }}%</strong></div>
                    <div class="progress mt-3" role="progressbar" aria-label="Progreso de {{ $goal->name }}" aria-valuenow="{{ $goal->progress }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{ $goal->progress }}%"></div></div>
                    <div class="d-flex justify-content-between mt-3 small"><span>Ahorrado <strong>$ {{ number_format($goal->saved_cents/100,2,',','.') }}</strong></span><span>Meta <strong>$ {{ number_format($goal->target_cents/100,2,',','.') }}</strong></span></div>
                    @if($goal->progress < 100)<p class="small text-secondary mt-2 mb-3">Faltan $ {{ number_format($goal->remaining_cents/100,2,',','.') }}</p><form class="d-flex gap-2" method="post" action="{{ route('goals.contribute', $goal) }}">@csrf @method('PATCH')<div class="flex-grow-1"><label class="visually-hidden" for="contribution_{{ $goal->id }}">Aporte para {{ $goal->name }}</label><input class="form-control" type="number" id="contribution_{{ $goal->id }}" name="contribution" min="0.01" max="999999999.99" step="0.01" placeholder="Nuevo aporte" required></div><button class="btn btn-primary">Agregar</button></form>@endif
                    <details class="inline-editor mt-3"><summary>Editar meta</summary><form method="post" action="{{ route('goals.update',$goal) }}">@csrf @method('PATCH')<label for="goal_edit_name_{{ $goal->id }}">Nombre</label><input class="form-control" id="goal_edit_name_{{ $goal->id }}" name="name" value="{{ $goal->name }}" maxlength="100" required><label for="goal_edit_target_{{ $goal->id }}">Valor objetivo</label><input class="form-control" type="number" id="goal_edit_target_{{ $goal->id }}" name="target_amount" value="{{ number_format($goal->target_cents/100,2,'.','') }}" min="0.01" max="999999999.99" step="0.01" required><label for="goal_edit_date_{{ $goal->id }}">Fecha objetivo</label><input class="form-control" type="date" id="goal_edit_date_{{ $goal->id }}" name="target_date" value="{{ $goal->target_date?->format('Y-m-d') }}"><button class="btn btn-outline-dark">Guardar cambios</button></form></details>
                    <form class="mt-3 text-end" method="post" action="{{ route('goals.destroy', $goal) }}" data-confirm="¿Eliminar esta meta y sus aportes?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Eliminar meta</button></form>
                </article>
            @endforeach
            </div>
        @endif
    </section>

    <section class="col-lg-4" id="nueva-meta"><div class="surface form-card sticky-card"><span class="eyebrow">NUEVO OBJETIVO</span><h2>Crear una meta</h2><p class="form-intro">Define un valor y registra tu ahorro inicial.</p><form method="post" action="{{ route('goals.store') }}">@csrf
        <label class="form-label" for="goal_name">Nombre</label><input class="form-control mb-3" id="goal_name" name="name" maxlength="100" value="{{ old('name') }}" placeholder="Por ejemplo, computador" required>
        <label class="form-label" for="target_amount">Valor objetivo en COP</label><input class="form-control mb-3" type="number" id="target_amount" name="target_amount" min="0.01" max="999999999.99" step="0.01" value="{{ old('target_amount') }}" required>
        <label class="form-label" for="initial_amount">Ahorro inicial <span class="text-secondary">(opcional)</span></label><input class="form-control mb-3" type="number" id="initial_amount" name="initial_amount" min="0" max="999999999.99" step="0.01" value="{{ old('initial_amount') }}">
        <label class="form-label" for="target_date">Fecha objetivo <span class="text-secondary">(opcional)</span></label><input class="form-control mb-4" type="date" id="target_date" name="target_date" value="{{ old('target_date') }}">
        <button class="btn btn-primary w-100">Crear meta</button>
    </form></div></section>
</div>
@endsection

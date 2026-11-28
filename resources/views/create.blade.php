@extends('layout')
@section('title','Nuevo movimiento')
@section('content')
<div class="page-heading movement-page-heading"><div><span class="eyebrow">REGISTRO FINANCIERO</span><h1>Nuevo movimiento</h1><p>Registra un ingreso o gasto y actualiza tu balance.</p></div><a class="btn btn-outline-dark" href="{{ route('dashboard') }}">Volver al resumen</a></div>

<div class="movement-create-layout">
    <section class="surface movement-form-card"><div class="movement-form-title"><span class="module-icon movement">↔</span><div><h2>Información del movimiento</h2><p>Completa los datos para guardarlo en tu historial.</p></div></div><form method="post" action="{{ route('transactions.store') }}">@csrf @include('transaction-form')</form></section>
    <aside class="movement-help-card"><span class="help-icon">✓</span><h2>Mantén tu resumen al día</h2><p>Cada movimiento actualiza automáticamente el balance, las gráficas y el uso de tus presupuestos.</p><ul><li>Selecciona la categoría correcta.</li><li>Escribe el monto sin puntos de miles.</li><li>Usa la fecha en la que ocurrió.</li></ul>@if($prefillReminder)<div class="help-reminder"><strong>Recordatorio seleccionado</strong><span>Al guardar, quedará marcado como completado.</span></div>@endif</aside>
</div>
@endsection

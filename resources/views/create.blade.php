@extends('layout')
@section('title','Nuevo movimiento')
@section('content')
<div class="page-heading movement-page-heading"><div><span class="eyebrow">REGISTRO FINANCIERO</span><h1>Nuevo movimiento</h1><p>Registra lo que recibes o gastas y mantén tu panorama financiero actualizado.</p></div><a class="btn btn-outline-dark" href="{{ route('dashboard') }}">Volver al resumen</a></div>

<div class="movement-create-layout enhanced-movement-layout">
    <section class="surface movement-form-card enhanced-movement-form">
        <div class="movement-form-title"><span class="module-icon movement">↔</span><div><h2>Información del movimiento</h2><p>Completa los datos para añadirlo a tu historial.</p></div></div>
        <div class="form-steps" aria-hidden="true"><span class="active"><i>1</i>Tipo y monto</span><span><i>2</i>Detalles</span><span><i>3</i>Guardar</span></div>
        <form method="post" action="{{ route('transactions.store') }}">@csrf @include('transaction-form')</form>
    </section>

    <aside class="movement-preview-panel" data-movement-preview>
        <div class="preview-panel-head"><span>VISTA PREVIA</span><i data-preview-badge>Gasto</i></div>
        <div class="preview-main-icon expense" data-preview-icon>↘</div>
        <p class="preview-label">Monto del movimiento</p><strong class="preview-amount" data-preview-amount>− $ 0</strong>
        <h2 data-preview-description>Nuevo movimiento</h2>
        <div class="preview-divider"></div>
        <div class="preview-details"><div><span>Categoría</span><strong data-preview-category>{{ $categories->first()->name ?? 'Sin categoría' }}</strong></div><div><span>Fecha</span><strong data-preview-date>{{ now()->locale('es')->translatedFormat('d M Y') }}</strong></div></div>
        <div class="balance-impact expense" data-preview-impact><span>Impacto en tu balance</span><strong data-preview-impact-text>Este valor se restará</strong></div>
        <div class="preview-benefits"><span>✓ Actualiza tus gráficas</span><span>✓ Cuenta para presupuestos</span><span>✓ Queda en tu historial</span></div>
        @if($prefillReminder)<div class="help-reminder"><strong>Recordatorio seleccionado</strong><span>Al guardar, quedará marcado como completado.</span></div>@endif
    </aside>
</div>
@endsection

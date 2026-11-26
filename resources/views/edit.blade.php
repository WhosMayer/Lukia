@extends('layout')
@section('title','Editar movimiento')
@section('content')
<div class="mx-auto" style="max-width:620px"><a class="table-action" href="{{ route('dashboard') }}">Volver al resumen</a><section class="surface form-card mt-3"><span class="eyebrow">MOVIMIENTO</span><h1 class="h3 mt-2 mb-2">Editar movimiento</h1><p class="form-intro">Actualiza la información y guarda los cambios.</p><form method="post" action="{{ route('transactions.update', $transaction) }}">@csrf @method('PUT') @include('transaction-form')</form></section></div>
@endsection

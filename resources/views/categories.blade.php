@extends('layout')
@section('title','Categorías')
@section('content')
<div class="page-heading"><div><span class="eyebrow">ORGANIZACIÓN</span><h1>Categorías</h1><p>Personaliza la forma en que agrupas tus movimientos.</p></div><a class="btn btn-dark" href="#nueva-categoria">Nueva categoría</a></div>

<div class="row g-4">
    <section class="col-lg-8">
        <div class="surface section-card"><div class="section-card-header"><div><span class="eyebrow">TUS CATEGORÍAS</span><h2>{{ $categories->count() }} categorías</h2></div></div>
        <div class="category-list">
            @foreach($categories as $category)
                @php($usage = $category->transactions_count + $category->budgets_count + $category->reminders_count)
                <article><form method="post" action="{{ route('categories.update',$category) }}">@csrf @method('PATCH')<label class="visually-hidden" for="category_{{ $category->id }}">Nombre</label><input class="form-control" id="category_{{ $category->id }}" name="name" value="{{ $category->name }}" maxlength="80" required><button class="btn btn-outline-dark">Guardar</button></form><span>{{ $category->transactions_count }} movimientos · {{ $category->budgets_count }} presupuestos · {{ $category->reminders_count }} recordatorios</span><form method="post" action="{{ route('categories.destroy',$category) }}" data-confirm="¿Eliminar esta categoría?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" @disabled($usage)>Eliminar</button></form></article>
            @endforeach
        </div></div>
    </section>
    <section class="col-lg-4" id="nueva-categoria"><div class="surface form-card sticky-card"><span class="eyebrow">NUEVA</span><h2>Crear categoría</h2><p class="form-intro">Usa un nombre corto y fácil de reconocer.</p><form method="post" action="{{ route('categories.store') }}">@csrf<label class="form-label" for="category_name">Nombre</label><input class="form-control mb-4" id="category_name" name="name" value="{{ old('name') }}" maxlength="80" placeholder="Por ejemplo, Vivienda" required><button class="btn btn-primary w-100">Agregar categoría</button></form></div></section>
</div>
@endsection

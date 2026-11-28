@php($formSource = $transaction ?? $prefillReminder ?? null)
@php($currentType = old('type',$formSource->type??'expense'))
@if(isset($prefillReminder) && $prefillReminder)<input type="hidden" name="reminder_id" value="{{ $prefillReminder->id }}"><div class="reminder-prefill"><strong>Movimiento preparado desde un recordatorio</strong><span>Al guardarlo, el recordatorio quedará completado.</span></div>@endif

<fieldset class="movement-type-field">
    <legend>¿Qué tipo de movimiento es?</legend>
    <div class="movement-type-options">
        <input class="visually-hidden" type="radio" id="type_expense" name="type" value="expense" @checked($currentType==='expense')>
        <label for="type_expense"><span class="type-choice-icon expense">↘</span><span><strong>Gasto</strong><small>Dinero que salió</small></span><i>✓</i></label>
        <input class="visually-hidden" type="radio" id="type_income" name="type" value="income" @checked($currentType==='income')>
        <label for="type_income"><span class="type-choice-icon income">↗</span><span><strong>Ingreso</strong><small>Dinero que recibiste</small></span><i>✓</i></label>
    </div>
</fieldset>

<div class="movement-amount-field">
    <label for="amount">¿Cuánto dinero?</label>
    <div class="money-entry"><span>$</span><input id="amount" name="amount" type="number" min="0.01" max="999999999.99" step="0.01" required value="{{ old('amount',isset($formSource)?number_format($formSource->amount_cents/100,2,'.',''):'') }}" placeholder="0" aria-describedby="amount-help"><b>COP</b></div>
    <small id="amount-help">Escribe el monto sin puntos de miles. Ejemplo: 15000.</small>
</div>

<div class="movement-fields-grid">
    <div><label for="category_id">Categoría</label><select name="category_id" id="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$formSource->category_id??'')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
    <div><label for="date">Fecha</label><input type="date" name="date" id="date" required value="{{ old('date',isset($transaction)?$transaction->date->format('Y-m-d'):(isset($prefillReminder) && $prefillReminder ? $prefillReminder->due_date->format('Y-m-d') : now()->toDateString())) }}"></div>
</div>

<div class="movement-description-field"><label for="description">Descripción <span>(opcional)</span></label><input name="description" id="description" maxlength="200" value="{{ old('description',$transaction->description??($prefillReminder->title??'')) }}" placeholder="Por ejemplo, compra de mercado"></div>
<button class="movement-submit"><span>{{ isset($transaction)?'Guardar cambios':'Registrar movimiento' }}</span><small>{{ isset($transaction)?'Actualizar en el historial':'Añadir al balance del mes' }}</small></button>

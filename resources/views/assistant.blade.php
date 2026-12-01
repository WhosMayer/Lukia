@extends('layout')
@section('title','Asistente financiero')
@section('content')
<div class="page-heading"><div><span class="eyebrow">AYUDA PERSONALIZADA</span><h1>Asistente financiero</h1><p>Consulta tus finanzas con explicaciones sencillas basadas en tus propios datos.</p></div>@if($history->isNotEmpty())<form method="post" action="{{ route('assistant.clear') }}" data-confirm="¿Eliminar la conversación actual?">@csrf<button class="btn btn-outline-dark">Limpiar conversación</button></form>@endif</div>

<div class="assistant-layout">
    <section class="surface assistant-chat">
        <header><div class="assistant-mark">L</div><div><strong>Asistente de Lukia</strong><span class="{{ $isConfigured ? 'is-online' : '' }}">{{ $isConfigured ? 'Disponible' : 'Pendiente de conexión' }}</span></div></header>
        <div class="assistant-messages" aria-live="polite">
            <article class="assistant-message assistant"><div>L</div><p>Hola, puedo ayudarte a entender tus ingresos, gastos, presupuestos y metas. Las recomendaciones son orientativas.</p></article>
            @foreach($history as $message)
                <article class="assistant-message {{ $message['role'] === 'user' ? 'user' : 'assistant' }}">
                    <div>{{ $message['role'] === 'user' ? mb_strtoupper(mb_substr(auth()->user()->name,0,1)) : 'L' }}</div>
                    @if($message['role'] === 'user')
                        <p>{{ $message['content'] }}</p>
                    @else
                        <div class="assistant-message-content">{!! Str::markdown($message['content'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
                    @endif
                </article>
            @endforeach
        </div>
        <form class="assistant-composer" method="post" action="{{ route('assistant.chat') }}">@csrf<label class="visually-hidden" for="assistant_message">Escribe tu pregunta</label><textarea id="assistant_message" name="message" maxlength="500" rows="2" placeholder="Por ejemplo: ¿en qué categoría gasté más este mes?" required @disabled(!$isConfigured)>{{ old('message') }}</textarea><button class="btn btn-primary" @disabled(!$isConfigured)>Enviar</button></form>
        @unless($isConfigured)<div class="assistant-pending"><strong>La interfaz ya está preparada.</strong><p>Para activarla solo falta agregar la clave de OpenAI en la configuración privada del proyecto.</p></div>@endunless
    </section>
    <aside class="assistant-side">
        <section class="surface"><span class="eyebrow">PUEDES PREGUNTAR</span><button type="button" data-assistant-suggestion="¿En qué estoy gastando más este mes?">¿En qué gasto más?</button><button type="button" data-assistant-suggestion="¿Cómo puedo mejorar mi balance mensual?">Mejorar mi balance</button><button type="button" data-assistant-suggestion="¿Cómo van mis metas de ahorro?">Revisar mis metas</button><button type="button" data-assistant-suggestion="Ayúdame a organizar un presupuesto mensual.">Crear un presupuesto</button></section>
        <section class="surface assistant-privacy"><span>◇</span><div><strong>Información protegida</strong><p>Lukia envía solamente el resumen financiero necesario para responder. La clave nunca se muestra en el navegador.</p></div></section>
    </aside>
</div>
@endsection

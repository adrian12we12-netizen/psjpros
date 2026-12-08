@extends('layouts.app')

@section('title', 'Nuestro proceso de servicio')

@section('content')
<div class="psj-pagina-extra">
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Nuestro proceso de servicio</h1>
        <p class="psj-extra-subtitulo">Un procedimiento claro desde la recepción hasta la entrega.</p>
        <p>Cada equipo sigue etapas de registro, revisión, autorización y pruebas.</p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE MÁS</span>
            <h2>Nuestro proceso de servicio</h2>
            <p>Trabajamos con atención ordenada, comunicación clara y enfoque en la confiabilidad.</p>
        </div>
        <div class="psj-extra-grid">
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Recepción</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Diagnóstico y autorización</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Trabajo y entrega</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        </div>
    </section>

    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Necesitas ayuda con tu equipo?</h2>
        <p>Cuéntanos qué sucede y te orientaremos sobre el siguiente paso.</p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>
</div>
@endsection

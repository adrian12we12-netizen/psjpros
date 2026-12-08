@extends('layouts.app')

@section('title', 'Galería de trabajos')

@section('content')
<div class="psj-pagina-extra">
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Galería de trabajos</h1>
        <p class="psj-extra-subtitulo">Una muestra de actividades y procesos técnicos.</p>
        <p>Esta sección puede incorporar fotografías propias de mantenimientos, ensambles y revisiones realizadas.</p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE MÁS</span>
            <h2>Galería de trabajos</h2>
            <p>Trabajamos con atención ordenada, comunicación clara y enfoque en la confiabilidad.</p>
        </div>
        <div class="psj-extra-grid">
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Mantenimiento</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Ensamble</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Diagnóstico</h3>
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

@extends('layouts.app')

@section('title', 'Blog tecnológico')

@section('content')
<div class="psj-pagina-extra">
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Blog tecnológico</h1>
        <p class="psj-extra-subtitulo">Consejos y novedades para cuidar tu computadora.</p>
        <p>Publica artículos prácticos sobre mantenimiento, seguridad, componentes y productividad.</p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE MÁS</span>
            <h2>Blog tecnológico</h2>
            <p>Trabajamos con atención ordenada, comunicación clara y enfoque en la confiabilidad.</p>
        </div>
        <div class="psj-extra-grid">
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Consejos prácticos</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Guías de mantenimiento</h3>
            <p>Atención y orientación técnica de acuerdo con las características y necesidades de cada equipo.</p>
        </article>
        <article class="psj-card">
            <span class="psj-card-icono">✦</span>
            <h3>Novedades tecnológicas</h3>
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

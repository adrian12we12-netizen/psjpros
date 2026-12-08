
@extends('layouts.app')

@section('title', 'Visión')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">

        <span class="bienvenida-etiqueta">NUESTRO FUTURO</span>

        <h2>
            Nuestra visión es
            <span>crecer con la tecnología.</span>
        </h2>

        <p>
            Aspiramos a convertir PSJ FIX en un espacio
            de referencia para el aprendizaje, la innovación
            y el conocimiento tecnológico.
        </p>

    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">✦</div>
            <h3>Ser referentes</h3>
            <p>Construir una plataforma informativa reconocida por su calidad y utilidad tecnológica.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">◎</div>
            <h3>Innovar continuamente</h3>
            <p>Actualizar nuestros contenidos conforme evolucionan las herramientas digitales.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">↗</div>
            <h3>Impulsar el aprendizaje</h3>
            <p>Motivar a las personas a descubrir nuevas habilidades y conocimientos.</p>
        </article>

    </div>

    <div class="inicio-banner">
        <div class="inicio-banner-contenido">
            <span class="bienvenida-etiqueta">VISIÓN PSJ FIX</span>
            <h2>El futuro es digital.<br><span>Construyámoslo juntos.</span></h2>
            <p>Creemos en una tecnología accesible, útil y al alcance de todos.</p>
        </div>
        <div class="inicio-banner-decoracion">
            <span>PSJ</span>
            <span>FIX</span>
        </div>
    </div>

</section>

@endsection

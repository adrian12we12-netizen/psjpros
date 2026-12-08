
@extends('layouts.app')

@section('title', 'Tutoriales')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">
        <span class="bienvenida-etiqueta">APRENDE PASO A PASO</span>

        <h2>
            Tutoriales para
            <span>dominar la tecnología.</span>
        </h2>

        <p>
            Aprende conceptos y procedimientos informáticos
            mediante explicaciones sencillas.
        </p>
    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">01</div>
            <h3>Introducción a la informática</h3>
            <p>Conoce los conceptos básicos de computadoras, archivos y sistemas.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">02</div>
            <h3>Mantenimiento básico</h3>
            <p>Descubre cómo cuidar tu computadora y mantenerla limpia.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">03</div>
            <h3>Programas esenciales</h3>
            <p>Aprende sobre herramientas y aplicaciones útiles para trabajar.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">04</div>
            <h3>Componentes de PC</h3>
            <p>Identifica el procesador, memoria RAM, almacenamiento y otros componentes.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">05</div>
            <h3>Solución de problemas</h3>
            <p>Aprende a reconocer errores frecuentes y sus posibles soluciones.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">06</div>
            <h3>Seguridad digital</h3>
            <p>Conoce prácticas para navegar de manera más segura.</p>
        </article>

    </div>

</section>

@endsection

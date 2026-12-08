
@extends('layouts.app')

@section('title', 'Misión')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">

        <span class="bienvenida-etiqueta">
            NUESTRO PROPÓSITO
        </span>

        <h2>
            Nuestra misión es
            <span>acercar la tecnología.</span>
        </h2>

        <p>
            En PSJ FIX buscamos compartir conocimientos
            tecnológicos de manera clara, práctica y
            accesible para todos.
        </p>

    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">

            <div class="inicio-tarjeta-icono icono-azul">
                ◈
            </div>

            <h3>Educación tecnológica</h3>

            <p>
                Proporcionar información que facilite
                el aprendizaje sobre computadoras,
                programas y herramientas digitales.
            </p>

        </article>

        <article class="tarjeta">

            <div class="inicio-tarjeta-icono icono-cyan">
                ⚙
            </div>

            <h3>Soporte y mantenimiento</h3>

            <p>
                Orientar sobre el cuidado, mantenimiento
                preventivo y funcionamiento adecuado
                de los equipos de cómputo.
            </p>

        </article>

        <article class="tarjeta">

            <div class="inicio-tarjeta-icono icono-morado">
                ✦
            </div>

            <h3>Innovación constante</h3>

            <p>
                Impulsar el interés por la tecnología
                y fomentar el uso responsable de
                los recursos digitales.
            </p>

        </article>

    </div>

    <div class="inicio-banner">

        <div class="inicio-banner-contenido">

            <span class="bienvenida-etiqueta">
                NUESTRA MISIÓN
            </span>

            <h2>
                Conocimiento que transforma.<br>
                <span>Tecnología que conecta.</span>
            </h2>

            <p>
                Queremos que cada visitante encuentre
                información útil para aprender,
                mejorar y cuidar sus equipos.
            </p>

        </div>

        <div class="inicio-banner-decoracion">
            <span>PSJ</span>
            <span>FIX</span>
        </div>

    </div>

</section>

@endsection

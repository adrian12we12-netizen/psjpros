
@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

<!-- PORTADA PRINCIPAL -->
<section class="hero-psj">

    <div class="hero-contenido">

        <div class="hero-etiqueta">
            <span class="hero-punto"></span>
            TECNOLOGÍA · INNOVACIÓN · SOPORTE
        </div>

        <h2>
            La tecnología<br>
            <span>en buenas manos.</span>
        </h2>

        <p>
            Bienvenido a PSJ FIX, tu espacio dedicado al
            mantenimiento, reparación y cuidado de equipos
            de cómputo. Aprende, descubre y mantén tu
            tecnología funcionando al máximo.
        </p>

        <div class="hero-botones">
<a href="{{ route('servicios') }}" class="boton-explorar">
    <span>Explora servicios</span>
    <span class="flecha-boton">→</span>
</a>


            <a href="#" class="boton-secundario">
                Conócenos
            </a>

        </div>

        <div class="hero-estadisticas">

            <div class="hero-estadistica">
                <strong>PSJ</strong>
                <span>Calidad tecnológica</span>
            </div>

            <div class="hero-estadistica">
                <strong>FIX</strong>
                <span>Soluciones digitales</span>
            </div>

            <div class="hero-estadistica">
                <strong>24/7</strong>
                <span>Conocimiento disponible</span>
            </div>

        </div>

    </div>

    <div class="hero-visual">

        <div class="hero-circulo hero-circulo-1"></div>
        <div class="hero-circulo hero-circulo-2"></div>

        <div class="hero-computadora">

            <div class="computadora-cabecera">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="computadora-pantalla">

                <div class="pantalla-logo">
                    <span class="pantalla-letra">P</span>
                    <span>PSJ FIX</span>
                </div>

                <div class="pantalla-linea pantalla-linea-1"></div>
                <div class="pantalla-linea pantalla-linea-2"></div>
                <div class="pantalla-linea pantalla-linea-3"></div>

                <div class="pantalla-bloques">
                    <div></div>
                    <div></div>
                    <div></div>
                </div>

            </div>

            <div class="computadora-base"></div>

        </div>

        <div class="hero-insignia hero-insignia-1">
            <span>⚙</span>
            <div>
                <strong>Soporte</strong>
                <small>Tecnológico</small>
            </div>
        </div>

        <div class="hero-insignia hero-insignia-2">
            <span>✓</span>
            <div>
                <strong>PSJ FIX</strong>
                <small>Sistema informativo</small>
            </div>
        </div>

    </div>

</section>


<!-- SECCIÓN DE SERVICIOS -->
<section class="inicio-servicios">

    <div class="inicio-titulo">

        <div>
            <span class="bienvenida-etiqueta">
                LO QUE ENCONTRARÁS
            </span>

            <h2>Explora nuestro contenido</h2>

            <p>
                Todo lo que necesitas para conocer y cuidar
                mejor tus equipos tecnológicos.
            </p>
        </div>

    </div>


    <div class="inicio-tarjetas">

        <article class="inicio-tarjeta">

            <div class="inicio-tarjeta-icono icono-azul">
                ◈
            </div>              

            <span class="inicio-tarjeta-numero">
                01
            </span>

            <h3>Servicios técnicos</h3>

            <p>
                Descubre información sobre mantenimiento,
                reparación y cuidado de computadoras.
            </p>

            <a href="#" class="inicio-enlace">
                Explorar servicios
                <span>→</span>
            </a>

        </article>


        <article class="inicio-tarjeta">

            <div class="inicio-tarjeta-icono icono-cyan">
                ▤
            </div>

            <span class="inicio-tarjeta-numero">
                02
            </span>

            <h3>Tutoriales</h3>

            <p>
                Aprende procedimientos y conocimientos
                básicos del mundo de la informática.
            </p>

            <a href="#" class="inicio-enlace">
                Ver tutoriales
                <span>→</span>
            </a>

        </article>


        <article class="inicio-tarjeta">

            <div class="inicio-tarjeta-icono icono-morado">
                ✦
            </div>

            <span class="inicio-tarjeta-numero">
                03
            </span>

            <h3>Consejos tecnológicos</h3>

            <p>
                Encuentra recomendaciones para proteger,
                mejorar y mantener tus dispositivos.
            </p>

            <a href="#" class="inicio-enlace">
                Leer consejos
                <span>→</span>
            </a>

        </article>

    </div>

</section>


<!-- SECCIÓN FINAL -->
<section class="inicio-banner">

    <div class="inicio-banner-contenido">

        <span class="bienvenida-etiqueta">
            PSJ FIX
        </span>

        <h2>
            La tecnología evoluciona.<br>
            <span>Aprende con nosotros.</span>
        </h2>

        <p>
            Explora nuestro sitio y descubre todo lo que
            puedes aprender sobre computadoras.
        </p>

    </div>

    <div class="inicio-banner-decoracion">
        <span>PSJ</span>
        <span>FIX</span>
    </div>

</section>

@endsection

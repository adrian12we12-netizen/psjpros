
@extends('layouts.app')

@section('title', 'Bienvenido a PSJ FIX')

@section('content')

<div class="psj-pagina-extra">

    {{-- HERO PRINCIPAL --}}
    <section class="psj-extra-hero">

        <span class="psj-extra-tag">
            BIENVENIDO A PSJ FIX
        </span>

        <h1>
            Tecnología que transforma
            <br>
            <span style="color: #7dd3fc;">
                tus ideas en soluciones
            </span>
        </h1>

        <p>
            Descubre nuestros servicios tecnológicos, herramientas digitales
            y soluciones diseñadas para ayudarte a trabajar de manera más
            eficiente, segura y organizada.
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 25px;">

            <a href="{{ route('servicios') }}"
               class="psj-extra-button">
                Explorar servicios →
            </a>

            <a href="{{ route('solicitar') }}"
               class="psj-extra-button">
                Solicitar sistema
            </a>

        </div>

    </section>


    {{-- PRESENTACIÓN --}}
    <section class="psj-extra-section">

        <div class="psj-extra-heading">

            <span>CONOCE PSJ FIX</span>

            <h2>
                Un espacio creado para la tecnología
            </h2>

            <p>
                PSJ FIX reúne información, servicios y recursos tecnológicos
                para facilitar el acceso a soluciones digitales.
                Nuestro propósito es ofrecer una experiencia clara,
                moderna y funcional.
            </p>

        </div>


        <div class="psj-extra-grid">

            <article class="psj-card">

                <span class="psj-card-number">01</span>

                <h3>Servicios tecnológicos</h3>

                <p>
                    Conoce nuestras áreas de soporte, mantenimiento,
                    desarrollo y soluciones informáticas.
                </p>

                <a href="{{ route('servicios') }}"
                   style="display: inline-block; margin-top: 15px; color: #2563eb; font-weight: 800; text-decoration: none;">
                    Ver servicios →
                </a>

            </article>


            <article class="psj-card">

                <span class="psj-card-number">02</span>

                <h3>Aprendizaje digital</h3>

                <p>
                    Explora tutoriales, consejos y recomendaciones
                    para aprovechar mejor tus herramientas tecnológicas.
                </p>

                <a href="{{ route('tutoriales') }}"
                   style="display: inline-block; margin-top: 15px; color: #2563eb; font-weight: 800; text-decoration: none;">
                    Ver tutoriales →
                </a>

            </article>


            <article class="psj-card">

                <span class="psj-card-number">03</span>

                <h3>Soluciones personalizadas</h3>

                <p>
                    Comparte tus necesidades y conoce cómo podemos
                    orientarte en el desarrollo de proyectos digitales.
                </p>

                <a href="{{ route('solicitar') }}"
                   style="display: inline-block; margin-top: 15px; color: #2563eb; font-weight: 800; text-decoration: none;">
                    Solicitar solución →
                </a>

            </article>

        </div>

    </section>


    {{-- SECCIÓN DE MISIÓN --}}
    <section class="psj-extra-callout">

        <div>

            <span>
                NUESTRA VISIÓN
            </span>

            <h2>
                Innovación, compromiso y tecnología
            </h2>

            <p>
                Queremos impulsar el uso de herramientas digitales
                mediante soluciones prácticas, conocimiento y
                atención responsable.
            </p>

        </div>

        <a href="{{ route('nosotros') }}">
            Conocer PSJ FIX →
        </a>

    </section>


    {{-- ACCESO A SOLICITUD --}}
    <section class="psj-extra-section">

        <div class="psj-extra-heading">

            <span>¿QUÉ NECESITAS?</span>

            <h2>
                Comienza tu proyecto con nosotros
            </h2>

            <p>
                Describe tu idea, necesidad o problema tecnológico.
                Podrás enviar una solicitud para que sea revisada.
            </p>

            <a href="{{ route('solicitar') }}"
               class="psj-extra-button">
                Crear solicitud de servicio →
            </a>

        </div>

    </section>

</div>

@endsection

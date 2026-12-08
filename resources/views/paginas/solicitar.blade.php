
@extends('layouts.app')

@section('title', 'Solicitar servicio')

@section('content')

<div class="solicitar-sistema">

    <!-- ENCABEZADO PRINCIPAL -->
    <section class="solicitar-hero">

        <div class="solicitar-hero-contenido">

            <span class="solicitar-etiqueta">
                PSJ FIX · SERVICIO TÉCNICO
            </span>

            <h1>
                Solicita tu sistema
                <span>o servicio tecnológico</span>
            </h1>

            <p>
                En PSJ FIX estamos preparados para ayudarte.
                Cuéntanos qué necesitas y registra tu solicitud
                para que podamos brindarte una atención adecuada.
            </p>

            <div class="solicitar-hero-botones">

                <a href="#formulario-solicitud"
                   class="solicitar-boton-principal">
                    Comenzar solicitud →
                </a>

                <a href="{{ route('servicios') }}"
                   class="solicitar-boton-secundario">
                    Ver servicios
                </a>

            </div>

        </div>

        <div class="solicitar-hero-decoracion">
            <div class="solicitar-icono-grande">⌘</div>
            <div class="solicitar-circulo"></div>
        </div>

    </section>


    <!-- INFORMACIÓN DEL PROCESO -->
    <section class="solicitar-proceso">

        <div class="solicitar-titulo-seccion">
            <span>PROCESO DE ATENCIÓN</span>
            <h2>¿Cómo funciona tu solicitud?</h2>
            <p>
                Un proceso sencillo para conocer tus necesidades
                y ayudarte con tu equipo o sistema.
            </p>
        </div>

        <div class="solicitar-pasos">

            <article class="solicitar-paso">
                <div class="solicitar-numero">01</div>

                <h3>Registra tus datos</h3>

                <p>
                    Proporciona tu nombre y correo electrónico
                    para identificar tu solicitud.
                </p>
            </article>

            <article class="solicitar-paso">
                <div class="solicitar-numero">02</div>

                <h3>Describe tu necesidad</h3>

                <p>
                    Indica qué equipo tienes y qué servicio
                    tecnológico necesitas.
                </p>
            </article>

            <article class="solicitar-paso">
                <div class="solicitar-numero">03</div>

                <h3>Envía tu solicitud</h3>

                <p>
                    Guarda la información para que pueda
                    ser revisada por el área correspondiente.
                </p>
            </article>

        </div>

    </section>


    <!-- FORMULARIO -->
    <section class="solicitar-formulario-seccion"
             id="formulario-solicitud">

        <div class="solicitar-formulario-intro">

            <span class="solicitar-etiqueta">
                FORMULARIO DIGITAL
            </span>

            <h2>
                Cuéntanos qué
                <span>necesitas</span>
            </h2>

            <p>
                Completa los siguientes campos.
                Todos los datos son importantes para
                registrar correctamente tu solicitud.
            </p>

            <div class="solicitar-ventaja">
                <span>✓</span>
                Registro organizado
            </div>

            <div class="solicitar-ventaja">
                <span>✓</span>
                Información detallada
            </div>

            <div class="solicitar-ventaja">
                <span>✓</span>
                Atención personalizada
            </div>

        </div>


        <div class="solicitar-formulario-card">

            <div class="solicitar-formulario-cabecera">

                <div>
                    <h3>Nueva solicitud</h3>
                    <p>Completa la información de tu servicio.</p>
                </div>

                <div class="solicitar-formulario-icono">
                    ✎
                </div>

            </div>


            @if ($errors->any())
                <div class="solicitar-alerta-error">

                    <strong>Revisa la información:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <form action="{{ route('solicitar.guardar') }}"
                  method="POST">

                @csrf

                <div class="solicitar-campo">

                    <label for="nombre">
                        Nombre completo
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre') }}"
                        placeholder="Escribe tu nombre completo"
                        required
                    >

                </div>


                <div class="solicitar-campo">

                    <label for="correo">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo') }}"
                        placeholder="ejemplo@correo.com"
                        required
                    >

                </div>


                <div class="solicitar-campo">

                    <label for="equipo">
                        Equipo tecnológico
                    </label>

                    <input
                        type="text"
                        id="equipo"
                        name="equipo"
                        value="{{ old('equipo') }}"
                        placeholder="Laptop, computadora, impresora..."
                        required
                    >

                </div>


                <div class="solicitar-campo">

                    <label for="servicio">
                        Servicio solicitado
                    </label>

                    <select
                        id="servicio"
                        name="servicio"
                        required
                    >

                        <option value="">
                            Selecciona un servicio
                        </option>

                        <option value="Mantenimiento">
                            Mantenimiento
                        </option>

                        <option value="Reparación">
                            Reparación
                        </option>

                        <option value="Instalación">
                            Instalación
                        </option>

                        <option value="Diagnóstico">
                            Diagnóstico
                        </option>

                        <option value="Desarrollo de sistema">
                            Desarrollo de sistema
                        </option>

                        <option value="Diseño web">
                            Diseño web
                        </option>

                        <option value="Asesoría tecnológica">
                            Asesoría tecnológica
                        </option>

                        <option value="Otro">
                            Otro servicio
                        </option>

                    </select>

                </div>


                <div class="solicitar-campo">

                    <label for="descripcion">
                        Descripción de tu solicitud
                    </label>

                    <textarea
                        id="descripcion"
                        name="descripcion"
                        rows="6"
                        placeholder="Describe detalladamente qué necesitas..."
                        required
                    >{{ old('descripcion') }}</textarea>

                </div>


                <div class="solicitar-nota">

                    <span>ⓘ</span>

                    <p>
                        Verifica que tus datos sean correctos
                        antes de enviar el formulario.
                    </p>

                </div>


                <button type="submit"
                        class="solicitar-enviar">

                    <span>Enviar solicitud</span>
                    <span>→</span>

                </button>

            </form>

        </div>

    </section>


    <!-- AYUDA FINAL -->
    <section class="solicitar-ayuda">

        <div>
            <span>¿NECESITAS MÁS INFORMACIÓN?</span>

            <h2>
                Estamos aquí para ayudarte.
            </h2>

            <p>
                Si tienes dudas sobre nuestros servicios,
                visita nuestra sección de contacto.
            </p>
        </div>

        <a href="{{ route('contacto') }}"
           class="solicitar-ayuda-boton">

            Contactar con PSJ FIX →

        </a>

    </section>

</div>

@endsection

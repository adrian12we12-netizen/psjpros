
@extends('layouts.app')

@section('title', 'Contacto')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">
        <span class="bienvenida-etiqueta">ESTAMOS PARA AYUDARTE</span>

        <h2>
            Ponte en contacto
            <span>con PSJPROS.</span>
        </h2>

        <p>
            ¿Tienes dudas o deseas obtener información?
            Envíanos tu mensaje y lo registraremos para que
            nuestro equipo pueda darle seguimiento.
        </p>
    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">✉</div>
            <h3>Correo electrónico</h3>
            <p>Envíanos tus dudas y comentarios mediante nuestro formulario.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">◎</div>
            <h3>Atención tecnológica</h3>
            <p>Estamos para orientarte sobre nuestros servicios tecnológicos.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">＋</div>
            <h3>Envíanos un mensaje</h3>
            <p>Describe tu consulta para que podamos darle seguimiento.</p>
        </article>

    </div>

    <div class="tarjeta">

        <h3>Formulario de contacto</h3>

        @if(session('success'))
            <div class="alerta-exito">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alerta-error">
                <strong>Revisa los siguientes datos:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contacto.guardar') }}" method="POST">

            @csrf

            <div class="campo-formulario">
                <label for="contacto-nombre">Nombre</label>
                <input
                    type="text"
                    id="contacto-nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Tu nombre"
                    maxlength="255"
                    required
                >
            </div>

            <div class="campo-formulario">
                <label for="contacto-correo">Correo electrónico</label>
                <input
                    type="email"
                    id="contacto-correo"
                    name="correo"
                    value="{{ old('correo') }}"
                    placeholder="Tu correo electrónico"
                    maxlength="255"
                    required
                >
            </div>

            <div class="campo-formulario">
                <label for="contacto-mensaje">Mensaje</label>
                <textarea
                    id="contacto-mensaje"
                    name="mensaje"
                    rows="5"
                    maxlength="2000"
                    placeholder="Escribe tu mensaje..."
                    required
                >{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit" class="boton-principal">
                Enviar mensaje →
            </button>

        </form>

    </div>

</section>

@endsection

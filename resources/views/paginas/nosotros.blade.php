
@extends('layouts.app')

@section('title', 'Nosotros')

@section('content')

<section class="seccion-pagina nosotros-pagina">

    {{-- PORTADA --}}
    <div class="nosotros-portada">
        <div class="nosotros-portada-contenido">
            <span class="bienvenida-etiqueta">
                CONOCE MÁS SOBRE PSJ FIX
            </span>

            <h2>
                Somos tecnología,
                <span>innovación y soluciones.</span>
            </h2>

            <p>
                En PSJ FIX creemos que la tecnología debe ser una herramienta
                que facilite la vida de las personas. Nuestro propósito es
                ofrecer información, orientación y soluciones relacionadas
                con el mantenimiento y cuidado de los equipos de cómputo.
            </p>

            <a href="{{ route('servicios') }}" class="boton-explorar">
                Explorar nuestros servicios
                <span>→</span>
            </a>
        </div>

        <div class="nosotros-portada-visual">
            <div class="nosotros-circulo">
                <div class="nosotros-computadora">
                    <span>💻</span>
                    <strong>PSJ FIX</strong>
                    <small>Centro tecnológico</small>
                </div>
            </div>

            <div class="nosotros-etiqueta-flotante">
                <span>✦</span>
                Tecnología a tu alcance
            </div>
        </div>
    </div>

    {{-- PRESENTACIÓN --}}
    <div class="nosotros-introduccion">

        <div class="nosotros-subtitulo">
            <span class="bienvenida-etiqueta">QUIÉNES SOMOS</span>
            <h2>Conoce nuestra identidad</h2>
        </div>

        <p>
            PSJ FIX es un proyecto enfocado en el ámbito tecnológico,
            especialmente en el mantenimiento, funcionamiento y cuidado
            de los equipos de cómputo. Buscamos reunir información útil
            y organizada para que los usuarios puedan conocer mejor
            sus dispositivos y comprender la importancia de conservarlos
            en buenas condiciones.
        </p>

        <p>
            A través de nuestras secciones ofrecemos contenidos sobre
            hardware, software, seguridad informática, optimización,
            tutoriales y recomendaciones. Queremos que cada visitante
            encuentre información comprensible que le permita ampliar
            sus conocimientos tecnológicos.
        </p>

    </div>

    {{-- HISTORIA --}}
    <div class="nosotros-historia">

        <div class="nosotros-historia-icono">
            🚀
        </div>

        <div class="nosotros-historia-contenido">
            <span class="bienvenida-etiqueta">NUESTRO ORIGEN</span>

            <h2>¿Cómo nace PSJ FIX?</h2>

            <p>
                PSJ FIX surge de la necesidad de contar con un espacio
                dedicado a compartir conocimientos sobre tecnología y
                mantenimiento de computadoras. Con el crecimiento del
                uso de dispositivos digitales, también aumenta la
                importancia de conocer su funcionamiento, identificar
                posibles fallas y aprender a cuidarlos.
            </p>

            <p>
                Por ello, desarrollamos una plataforma informativa que
                organiza diferentes temas tecnológicos en un solo lugar,
                facilitando el acceso a contenidos que pueden ser útiles
                tanto para principiantes como para personas interesadas
                en ampliar sus conocimientos.
            </p>
        </div>

    </div>

    {{-- MISIÓN Y VISIÓN --}}
    <div class="nosotros-titulo-seccion">
        <span class="bienvenida-etiqueta">NUESTRO PROPÓSITO</span>
        <h2>Lo que nos identifica</h2>
        <p>
            Trabajamos con una orientación clara hacia el conocimiento,
            la innovación y el cuidado tecnológico.
        </p>
    </div>

    <div class="nosotros-proposito-grid">

        <article class="nosotros-proposito-card">
            <div class="nosotros-proposito-icono">🎯</div>

            <h3>Nuestra misión</h3>

            <p>
                Proporcionar información y orientación sobre el
                mantenimiento, funcionamiento y cuidado de equipos
                de cómputo, mediante contenidos claros y organizados
                que ayuden a los usuarios a comprender y aprovechar
                mejor sus dispositivos tecnológicos.
            </p>

            <a href="{{ route('mision') }}">
                Conocer nuestra misión →
            </a>
        </article>

        <article class="nosotros-proposito-card">
            <div class="nosotros-proposito-icono">🔭</div>

            <h3>Nuestra visión</h3>

            <p>
                Ser un espacio informativo reconocido por facilitar
                el aprendizaje tecnológico, promover buenas prácticas
                de mantenimiento y acercar conocimientos útiles sobre
                computadoras y soluciones digitales.
            </p>

            <a href="{{ route('vision') }}">
                Conocer nuestra visión →
            </a>
        </article>

    </div>

    {{-- VALORES --}}
    <div class="nosotros-valores">

        <div class="nosotros-titulo-seccion">
            <span class="bienvenida-etiqueta">NUESTRA FILOSOFÍA</span>
            <h2>Los valores que nos representan</h2>
            <p>
                Principios que orientan nuestro trabajo y la manera
                en que compartimos conocimientos tecnológicos.
            </p>
        </div>

        <div class="nosotros-valores-grid">

            <div class="nosotros-valor">
                <span>🤝</span>
                <h3>Responsabilidad</h3>
                <p>
                    Compartir información con seriedad y promover
                    el uso responsable de la tecnología.
                </p>
            </div>

            <div class="nosotros-valor">
                <span>💡</span>
                <h3>Innovación</h3>
                <p>
                    Mantener una actitud abierta al aprendizaje
                    y a las nuevas soluciones tecnológicas.
                </p>
            </div>

            <div class="nosotros-valor">
                <span>🔍</span>
                <h3>Compromiso</h3>
                <p>
                    Ofrecer contenidos organizados que respondan
                    a las necesidades de nuestros visitantes.
                </p>
            </div>

            <div class="nosotros-valor">
                <span>📚</span>
                <h3>Aprendizaje</h3>
                <p>
                    Impulsar la adquisición de conocimientos
                    sobre informática y mantenimiento.
                </p>
            </div>

            <div class="nosotros-valor">
                <span>🛡️</span>
                <h3>Confianza</h3>
                <p>
                    Fomentar buenas prácticas para el cuidado
                    y protección de los dispositivos.
                </p>
            </div>

            <div class="nosotros-valor">
                <span>⭐</span>
                <h3>Calidad</h3>
                <p>
                    Buscar que la información sea clara,
                    comprensible y útil para los usuarios.
                </p>
            </div>

        </div>

    </div>

    {{-- ÁREAS DE CONOCIMIENTO --}}
    <div class="nosotros-areas">

        <div class="nosotros-titulo-seccion">
            <span class="bienvenida-etiqueta">NUESTRO ENFOQUE</span>
            <h2>Áreas en las que nos enfocamos</h2>
            <p>
                Diferentes conocimientos que forman parte del mundo
                de la informática y el mantenimiento tecnológico.
            </p>
        </div>

        <div class="nosotros-areas-grid">

            <div class="nosotros-area">
                <span>⚙️</span>
                <div>
                    <h3>Mantenimiento</h3>
                    <p>Prevención y cuidado de los equipos de cómputo.</p>
                </div>
            </div>

            <div class="nosotros-area">
                <span>💻</span>
                <div>
                    <h3>Hardware</h3>
                    <p>Componentes físicos y funcionamiento interno.</p>
                </div>
            </div>

            <div class="nosotros-area">
                <span>🖥️</span>
                <div>
                    <h3>Software</h3>
                    <p>Programas, sistemas operativos y aplicaciones.</p>
                </div>
            </div>

            <div class="nosotros-area">
                <span>🔐</span>
                <div>
                    <h3>Seguridad digital</h3>
                    <p>Protección de información y dispositivos.</p>
                </div>
            </div>

        </div>

    </div>

    {{-- CIERRE --}}
    <div class="nosotros-final">

        <span class="bienvenida-etiqueta">
            GRACIAS POR VISITAR PSJ FIX
        </span>

        <h2>La tecnología se entiende mejor cuando compartimos conocimiento.</h2>

        <p>
            Explora nuestras secciones, descubre nuevos temas y conoce
            las recomendaciones que tenemos para ti.
        </p>

        <div class="nosotros-final-botones">

            <a href="{{ route('servicios') }}" class="boton-explorar">
                Explorar servicios →
            </a>

            <a href="{{ route('contacto') }}" class="boton-secundario">
                Contactar con nosotros
            </a>

        </div>

    </div>

</section>

@endsection

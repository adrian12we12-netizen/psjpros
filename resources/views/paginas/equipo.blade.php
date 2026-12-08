
@extends('layouts.app')

@section('title', 'Nuestro equipo')

@section('content')
<div class="psj-pagina-extra">

    {{-- PRESENTACIÓN --}}
   
<header class="psj-extra-hero">
    <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

    <h1>Nuestro equipo</h1>

    <p class="psj-extra-subtitulo">
        Especialistas comprometidos con el cuidado, mantenimiento y
        rendimiento de tu tecnología.
    </p>

    <p>
        **Nuestro equipo está integrado por:**
    </p>

    <h2 class="psj-equipo-nombres">
        Jonathan <span>·</span> Pamela <span>·</span> Sarahí
    </h2>

    <p>
        En PSJPROS creemos que detrás de cada solución tecnológica existe
        un equipo de personas responsables, dedicadas y dispuestas a ayudar.
        Nuestro objetivo es ofrecer atención de calidad, soluciones confiables
        y una experiencia satisfactoria para cada cliente.
    </p>

    <a class="psj-boton" href="{{ route('contacto') }}">
        Conoce nuestros servicios
    </a>
</header>


    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>QUIÉNES SOMOS</span>
            <h2>Personas que hacen posible PSJPROS</h2>
            <p>
                Somos un equipo que comparte el interés por la tecnología, la innovación
                y la solución de problemas informáticos. Trabajamos de manera organizada
                para brindar orientación y atención a las necesidades de nuestros clientes.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">✦</span>
                <h3>Trabajo en equipo</h3>
                <p>
                    Colaboramos, compartimos ideas y distribuimos responsabilidades
                    para conseguir mejores resultados en cada proyecto y servicio.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Conocimiento tecnológico</h3>
                <p>
                    Nos interesa aprender sobre computadoras, componentes, programas,
                    sistemas operativos y nuevas herramientas que permitan mejorar
                    nuestros servicios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◆</span>
                <h3>Responsabilidad</h3>
                <p>
                    Nos esforzamos por realizar cada actividad con cuidado, organización
                    y respeto por los equipos, la información y el tiempo de nuestros clientes.
                </p>
            </article>
        </div>
    </section>

    {{-- INTEGRANTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE A LOS INTEGRANTES</span>
            <h2>Las personas detrás de PSJPROS</h2>
            <p>
                Cada integrante aporta ideas, habilidades y compromiso para que
                nuestro centro tecnológico siga creciendo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">J</span>
                <h3>Jonathan</h3>
                <p><strong>Integrante del equipo</strong></p>
                <p>
                    Participa en la organización y desarrollo de las actividades
                    tecnológicas de PSJPROS. Su compromiso se enfoca en buscar
                    soluciones, analizar necesidades y colaborar para que cada
                    proyecto avance de manera ordenada.
                </p>
                <p>
                    Aporta ideas para mejorar los procesos de trabajo y contribuir
                    al crecimiento del centro tecnológico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">P</span>
                <h3>Pamela</h3>
                <p><strong>Integrante del equipo</strong></p>
                <p>
                    Forma parte del equipo encargado de apoyar la atención,
                    organización y seguimiento de las actividades de PSJPROS.
                    Su participación ayuda a mantener una comunicación clara
                    y una buena coordinación entre los integrantes.
                </p>
                <p>
                    Contribuye con responsabilidad, dedicación y propuestas
                    para ofrecer una mejor experiencia a los clientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">S</span>
                <h3>Sarahí</h3>
                <p><strong>Integrante del equipo</strong></p>
                <p>
                    Colabora en las actividades y proyectos del centro tecnológico,
                    aportando organización, creatividad y disposición para aprender.
                    Su participación fortalece el trabajo conjunto y el cumplimiento
                    de los objetivos del equipo.
                </p>
                <p>
                    Busca contribuir a que cada actividad se realice con atención,
                    calidad y compromiso.
                </p>
            </article>

        </div>
    </section>

    {{-- ÁREAS DE TRABAJO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRA ORGANIZACIÓN</span>
            <h2>¿En qué trabajamos?</h2>
            <p>
                Organizamos nuestras actividades en diferentes áreas para atender
                las necesidades tecnológicas de manera más eficiente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⌕</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Revisamos las condiciones de los equipos, identificamos posibles
                    fallas y analizamos las causas de los problemas antes de proponer
                    una solución.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Mantenimiento y reparación</h3>
                <p>
                    Apoyamos las actividades de limpieza, revisión de componentes,
                    mantenimiento preventivo y solución de problemas de hardware.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Software y sistemas</h3>
                <p>
                    Atendemos necesidades relacionadas con programas, sistemas
                    operativos, actualizaciones, configuración y seguridad informática.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◎</span>
                <h3>Atención al cliente</h3>
                <p>
                    Escuchamos las necesidades de cada persona, proporcionamos
                    orientación y damos seguimiento a las solicitudes de servicio.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◇</span>
                <h3>Organización de proyectos</h3>
                <p>
                    Planeamos actividades, establecemos objetivos y colaboramos
                    para desarrollar nuevas ideas que ayuden a mejorar PSJPROS.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✧</span>
                <h3>Mejora continua</h3>
                <p>
                    Buscamos nuevas formas de trabajar, aprendemos de cada experiencia
                    y analizamos cómo podemos ofrecer mejores resultados.
                </p>
            </article>
        </div>
    </section>

    {{-- FORMA DE TRABAJO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRA FORMA DE TRABAJAR</span>
            <h2>Un equipo organizado para mejores resultados</h2>
            <p>
                Seguimos una forma de trabajo que permite mantener el orden,
                la comunicación y la calidad en nuestras actividades.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Escuchamos</h3>
                <p>
                    Conocemos las necesidades del cliente y recopilamos información
                    sobre el problema que presenta su equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Analizamos</h3>
                <p>
                    Revisamos la situación, compartimos ideas y determinamos
                    qué actividades pueden ayudar a resolver el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Colaboramos</h3>
                <p>
                    Organizamos las tareas y trabajamos en conjunto para
                    desarrollar una solución adecuada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Verificamos</h3>
                <p>
                    Revisamos los resultados y comprobamos que las actividades
                    realizadas cumplan con el objetivo establecido.
                </p>
            </article>
        </div>
    </section>

    {{-- VALORES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>LO QUE NOS REPRESENTA</span>
            <h2>Nuestros valores como equipo</h2>
            <p>
                Estos principios orientan nuestras decisiones y la manera
                en que colaboramos dentro de PSJPROS.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Responsabilidad</h3>
                <p>
                    Cumplimos nuestras actividades con seriedad y cuidado,
                    procurando entregar resultados de calidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respeto</h3>
                <p>
                    Valoramos las opiniones, el tiempo y las necesidades
                    de cada integrante y de cada cliente.
                </p>
            </article>

            <article class="psj-card">
                <h3>Honestidad</h3>
                <p>
                    Procuramos comunicar con claridad las condiciones de los
                    equipos, las posibilidades de reparación y los resultados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Compromiso</h3>
                <p>
                    Trabajamos con dedicación para alcanzar los objetivos
                    y mejorar continuamente nuestros servicios.
                </p>
            </article>

            <article class="psj-card">
                <h3>Innovación</h3>
                <p>
                    Nos mantenemos abiertos a nuevas herramientas, conocimientos
                    y métodos de trabajo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Cooperación</h3>
                <p>
                    Compartimos conocimientos y nos apoyamos para resolver
                    dificultades y alcanzar metas comunes.
                </p>
            </article>
        </div>
    </section>

    {{-- CAPACITACIÓN --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>Aprender para seguir creciendo</h2>
        <p>
            La tecnología cambia constantemente. Por eso, Jonathan, Pamela y
            Sarahí reconocemos la importancia de mantenernos en aprendizaje,
            investigar nuevas soluciones y fortalecer nuestras habilidades.
        </p>
        <p>
            Cada proyecto representa una oportunidad para adquirir experiencia,
            mejorar nuestra organización y ofrecer una atención cada vez más completa.
        </p>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO COMPROMISO</span>
            <h2>Trabajamos para ofrecer confianza</h2>
            <p>
                En PSJPROS entendemos que los equipos tecnológicos pueden contener
                información importante para las personas y sus actividades.
                Por eso, buscamos actuar con cuidado, responsabilidad y comunicación.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Cuidado de los equipos</h3>
                <p>
                    Procuramos trabajar con orden y atención para evitar daños
                    durante las revisiones y actividades de mantenimiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Privacidad de la información</h3>
                <p>
                    Reconocemos la importancia de proteger los datos y mantener
                    un manejo responsable de la información de los clientes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Comunicación clara</h3>
                <p>
                    Consideramos importante explicar los problemas detectados,
                    las alternativas disponibles y los pasos del servicio.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO A LA ACCIÓN --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Necesitas ayuda con tu equipo?</h2>
        <p>
            Jonathan, Pamela y Sarahí te invitamos a conocer PSJPROS.
            Cuéntanos qué sucede con tu computadora y te orientaremos
            sobre el siguiente paso para encontrar una solución.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con nosotros</a>
    </section>

</div>
@endsection


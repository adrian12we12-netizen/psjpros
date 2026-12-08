
@extends('layouts.app')

@section('title', 'Instalación de sistemas operativos')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Instalación de sistemas operativos</h1>
        <p class="psj-extra-subtitulo">
            Instalación, configuración y optimización para que tu computadora
            funcione correctamente desde el primer día.
        </p>
        <p>
            Preparamos cada equipo de acuerdo con sus características técnicas,
            instalamos el sistema operativo adecuado y configuramos los elementos
            necesarios para ofrecer un funcionamiento estable, seguro y eficiente.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SERVICIO ESPECIALIZADO</span>
            <h2>¿En qué consiste la instalación de un sistema operativo?</h2>
            <p>
                Es el proceso mediante el cual se prepara una computadora para
                utilizar un sistema que administra sus componentes, programas,
                archivos y recursos.
            </p>
        </div>

        <p>
            El sistema operativo es una parte fundamental de cualquier computadora.
            Permite ejecutar aplicaciones, utilizar dispositivos, conectarse a
            internet, administrar documentos y realizar las actividades cotidianas
            del usuario.
        </p>

        <p>
            En PSJPROS realizamos instalaciones cuidadosas, tomando en cuenta
            el procesador, la memoria RAM, el almacenamiento, los requisitos
            del fabricante y las necesidades de cada persona.
        </p>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Instalación desde cero</h3>
                <p>
                    Preparamos el almacenamiento y realizamos una instalación
                    limpia cuando el equipo necesita comenzar con una configuración nueva.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Reinstalación del sistema</h3>
                <p>
                    Reinstalamos el sistema operativo cuando presenta errores,
                    daños en archivos del sistema o problemas persistentes de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Configuración segura</h3>
                <p>
                    Ajustamos las opciones iniciales, revisamos actualizaciones
                    y preparamos el equipo para un uso más confiable.
                </p>
            </article>
        </div>
    </section>

    {{-- PREPARACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PRIMER PASO</span>
            <h2>Preparación y revisión del equipo</h2>
            <p>
                Antes de instalar cualquier sistema operativo, verificamos
                que la computadora esté preparada para el procedimiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Revisión de componentes</h3>
                <p>
                    Comprobamos el estado general del procesador, memoria RAM,
                    disco duro o unidad SSD y otros componentes importantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Espacio de almacenamiento</h3>
                <p>
                    Revisamos la capacidad disponible y el estado de la unidad
                    donde se instalará el sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Compatibilidad</h3>
                <p>
                    Verificamos los requisitos mínimos y recomendados del sistema
                    operativo para evitar instalaciones incompatibles.
                </p>
            </article>
        </div>

        <p>
            También identificamos el tipo de instalación más conveniente.
            Antes de realizar cambios que puedan borrar información, es importante
            revisar los archivos del usuario y acordar si se necesita una copia
            de seguridad.
        </p>
    </section>

    {{-- SISTEMAS OPERATIVOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ALTERNATIVAS</span>
            <h2>Sistemas operativos y sus características</h2>
            <p>
                Cada sistema tiene características, requisitos y herramientas
                diferentes. La elección depende del equipo y del uso que se le dará.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🪟</span>
                <h3>Microsoft Windows</h3>
                <p>
                    Sistema ampliamente utilizado en computadoras personales.
                    Ofrece compatibilidad con una gran variedad de programas,
                    herramientas de productividad, videojuegos y dispositivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐧</span>
                <h3>Distribuciones Linux</h3>
                <p>
                    Alternativas de código abierto que ofrecen distintas
                    interfaces y herramientas. Pueden ser adecuadas para
                    programación, administración de sistemas y uso cotidiano.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Actualización de sistema</h3>
                <p>
                    Cuando el equipo lo permite, podemos orientar sobre la
                    actualización a una versión compatible para aprovechar
                    mejoras y funciones disponibles.
                </p>
            </article>
        </div>

        <div class="psj-extra-destacado">
            <h2>La compatibilidad es lo primero</h2>
            <p>
                No todos los sistemas operativos funcionan de la misma manera
                en todos los equipos. Por eso revisamos sus requisitos antes
                de recomendar una instalación.
            </p>
        </div>
    </section>

    {{-- INSTALACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESO TÉCNICO</span>
            <h2>¿Cómo realizamos la instalación?</h2>
            <p>
                Seguimos un procedimiento organizado para reducir errores
                y comprobar que el sistema quede correctamente preparado.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Evaluación inicial</h3>
                <p>
                    Revisamos las características del equipo, identificamos
                    sus necesidades y determinamos qué sistema es compatible.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Respaldo de información</h3>
                <p>
                    Identificamos los documentos importantes y, cuando se
                    solicita, preparamos una copia de seguridad antes de
                    modificar o formatear el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Preparación del medio</h3>
                <p>
                    Preparamos el medio de instalación y verificamos que
                    los archivos necesarios estén disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Configuración de arranque</h3>
                <p>
                    Revisamos las opciones de inicio del equipo para que
                    pueda ejecutar correctamente el instalador.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Instalación del sistema</h3>
                <p>
                    Realizamos el procedimiento de instalación y configuramos
                    las opciones correspondientes al equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Controladores</h3>
                <p>
                    Instalamos o verificamos los controladores necesarios
                    para que funcionen los componentes y dispositivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Configuración inicial</h3>
                <p>
                    Ajustamos idioma, región, conexión a internet, opciones
                    de usuario y preferencias básicas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas finales</h3>
                <p>
                    Comprobamos el inicio, el funcionamiento de los dispositivos,
                    la estabilidad y las actualizaciones disponibles.
                </p>
            </article>
        </div>
    </section>

    {{-- CONTROLADORES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONFIGURACIÓN</span>
            <h2>Instalación de controladores y dispositivos</h2>
            <p>
                Un sistema operativo necesita controladores para comunicarse
                correctamente con los componentes físicos de la computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Controlador de gráficos</h3>
                <p>
                    Permite el funcionamiento adecuado de los gráficos,
                    la resolución de pantalla y las funciones de video.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Red e internet</h3>
                <p>
                    Revisamos los controladores de red inalámbrica y Ethernet
                    para facilitar la conexión a internet.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔊</span>
                <h3>Audio y periféricos</h3>
                <p>
                    Comprobamos el sonido y el funcionamiento de dispositivos
                    como teclado, mouse, cámara y otros accesorios.
                </p>
            </article>
        </div>
    </section>

    {{-- CONFIGURACIÓN Y SEGURIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>DESPUÉS DE INSTALAR</span>
            <h2>Configuración, actualizaciones y seguridad</h2>
            <p>
                La instalación no termina cuando aparece el escritorio.
                También es importante preparar el sistema para su utilización.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Protección del equipo</h3>
                <p>
                    Revisamos las opciones de seguridad, protección integrada,
                    permisos y recomendaciones para mantener el sistema protegido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⬆️</span>
                <h3>Actualizaciones</h3>
                <p>
                    Comprobamos las actualizaciones disponibles para el sistema
                    y sus componentes, de acuerdo con la compatibilidad del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧰</span>
                <h3>Programas básicos</h3>
                <p>
                    Podemos orientar sobre la instalación de navegadores,
                    herramientas de oficina, lectores de archivos y aplicaciones
                    que el usuario necesite.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE INSTALACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>TIPOS DE SERVICIO</span>
            <h2>¿Qué tipo de instalación necesita tu computadora?</h2>
            <p>
                Elegimos el procedimiento de acuerdo con el estado actual
                del sistema y los objetivos del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Instalación limpia</h3>
                <p>
                    Se instala el sistema operativo desde cero. Puede ser
                    conveniente cuando se necesita comenzar con una configuración
                    nueva. Este proceso puede eliminar los archivos de la unidad
                    seleccionada, por lo que requiere autorización y respaldo previo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Reinstalación</h3>
                <p>
                    Se vuelve a instalar el sistema cuando presenta fallas,
                    errores persistentes o problemas que no se resuelven
                    mediante mantenimiento convencional.
                </p>
            </article>

            <article class="psj-card">
                <h3>Actualización</h3>
                <p>
                    Se revisa la posibilidad de instalar una versión más reciente
                    sin perder la configuración y los archivos personales,
                    siempre que el método y la compatibilidad lo permitan.
                </p>
            </article>
        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>VENTAJAS</span>
            <h2>Beneficios de una instalación correcta</h2>
            <p>
                Una instalación bien realizada ayuda a que el equipo esté
                preparado para trabajar de manera organizada y confiable.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Mejor organización</h3>
                <p>
                    Permite comenzar con una estructura de archivos y programas
                    organizada según las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <h3>Funcionamiento adecuado</h3>
                <p>
                    Una configuración compatible ayuda a que el sistema
                    reconozca los componentes y dispositivos del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mayor control</h3>
                <p>
                    Facilita revisar las aplicaciones instaladas, las opciones
                    de seguridad y las configuraciones principales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Preparación para trabajar</h3>
                <p>
                    Deja el equipo listo para configurar las herramientas
                    que se utilizan en actividades escolares, personales
                    o profesionales.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RECOMENDACIONES</span>
            <h2>¿Qué debes hacer antes de instalar?</h2>
            <p>
                Preparar tu información y conocer las características del equipo
                ayuda a realizar el proceso de forma más segura.
            </p>
        </div>

        <div class="psj-card">
            <ul>
                <li>Realiza una copia de seguridad de tus documentos importantes.</li>
                <li>Ten a la mano las licencias y claves de los programas que utilizas.</li>
                <li>Verifica que el equipo cumpla con los requisitos del sistema operativo.</li>
                <li>Identifica los programas que necesitas volver a instalar.</li>
                <li>Informa al técnico sobre cualquier falla que presente la computadora.</li>
                <li>Solicita información sobre los datos que podrían eliminarse durante el proceso.</li>
            </ul>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes</h2>
            <p>
                Información útil antes de solicitar una instalación.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>¿Se borran mis archivos?</h3>
                <p>
                    Depende del tipo de instalación. Una instalación limpia
                    puede borrar los datos de la unidad seleccionada. Por eso
                    recomendamos realizar un respaldo y confirmar el procedimiento
                    antes de comenzar.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Mi computadora puede tener cualquier sistema?</h3>
                <p>
                    No necesariamente. Cada sistema tiene requisitos específicos.
                    Es importante revisar el procesador, la memoria, el almacenamiento
                    y la compatibilidad del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿También instalan controladores?</h3>
                <p>
                    Sí. La configuración contempla revisar los controladores
                    necesarios para los componentes y dispositivos compatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo solicitar programas adicionales?</h3>
                <p>
                    Puedes indicar qué aplicaciones necesitas. Se revisará
                    su compatibilidad y disponibilidad para orientar su instalación.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda el servicio?</h3>
                <p>
                    El tiempo depende del equipo, el sistema operativo,
                    el estado del almacenamiento y los controladores necesarios.
                    Se puede estimar después de una revisión.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo conservar mis documentos?</h3>
                <p>
                    En algunos procedimientos es posible conservarlos,
                    pero siempre se recomienda respaldarlos antes de realizar
                    cambios importantes en el sistema.
                </p>
            </article>
        </div>
    </section>

    {{-- CIERRE --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>Prepara tu computadora para una nueva etapa</h2>
        <p>
            En PSJPROS te orientamos para elegir una instalación compatible
            con tu equipo. Nuestro objetivo es que cuentes con un sistema
            correctamente configurado y preparado para tus actividades.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con PSJPROS</a>
    </section>

</div>
@endsection


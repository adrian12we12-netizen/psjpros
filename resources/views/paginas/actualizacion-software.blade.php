
@extends('layouts.app')

@section('title', 'Actualización de software')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Actualización de software</h1>
        <p class="psj-extra-subtitulo">
            Mantén tus programas actualizados, mejora la seguridad y aprovecha
            las nuevas herramientas de tu computadora.
        </p>
        <p>
            Revisamos las actualizaciones disponibles, comprobamos la
            compatibilidad y ayudamos a mantener un entorno digital estable,
            seguro y preparado para tus actividades.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Qué es la actualización de software?</h2>
            <p>
                Es el proceso de instalar versiones recientes, mejoras y
                correcciones de los programas que utiliza una computadora.
            </p>
        </div>

        <p>
            El software necesita mantenerse actualizado para funcionar
            correctamente, corregir errores y adaptarse a nuevas tecnologías.
            Con el paso del tiempo, los desarrolladores publican versiones
            que pueden incluir mejoras de rendimiento, nuevas funciones
            y soluciones a problemas de seguridad.
        </p>

        <p>
            En PSJPROS revisamos el estado de los programas y recomendamos
            las actualizaciones adecuadas según las características del equipo,
            evitando instalaciones innecesarias o incompatibles.
        </p>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Sistema operativo</h3>
                <p>
                    Revisamos las versiones disponibles y las actualizaciones
                    del sistema operativo para mantener sus funciones y
                    componentes correctamente configurados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Controladores</h3>
                <p>
                    Comprobamos los controladores de los dispositivos para
                    mejorar la comunicación entre el sistema y los componentes
                    físicos de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Aplicaciones</h3>
                <p>
                    Revisamos navegadores, herramientas de oficina,
                    aplicaciones de trabajo y otros programas instalados
                    en el equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- IMPORTANCIA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>¿POR QUÉ ES IMPORTANTE?</span>
            <h2>Beneficios de mantener el software actualizado</h2>
            <p>
                Las actualizaciones ayudan a conservar un entorno de trabajo
                más confiable y preparado para las necesidades actuales.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Mayor seguridad</h3>
                <p>
                    Algunas actualizaciones corrigen vulnerabilidades
                    que podrían ser aprovechadas por programas maliciosos
                    o personas no autorizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Mejor funcionamiento</h3>
                <p>
                    Algunas versiones incorporan correcciones y mejoras
                    que ayudan a resolver errores y optimizar determinadas
                    funciones del software.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✨</span>
                <h3>Nuevas funciones</h3>
                <p>
                    Las versiones recientes pueden incorporar herramientas,
                    opciones y características que facilitan el trabajo
                    diario del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Corrección de errores</h3>
                <p>
                    Las actualizaciones pueden solucionar fallas conocidas,
                    cierres inesperados y problemas de compatibilidad.
                </p>
            </article>
        </div>
    </section>

    {{-- SISTEMA OPERATIVO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ACTUALIZACIONES DEL SISTEMA</span>
            <h2>Mantenimiento del sistema operativo</h2>
            <p>
                El sistema operativo administra los recursos y permite
                que los programas y dispositivos funcionen correctamente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🪟</span>
                <h3>Actualizaciones de Windows</h3>
                <p>
                    Revisamos las actualizaciones disponibles, las correcciones
                    del sistema y las opciones de configuración correspondientes
                    a la versión instalada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐧</span>
                <h3>Actualizaciones de Linux</h3>
                <p>
                    Comprobamos los paquetes del sistema, las mejoras
                    disponibles y las actualizaciones compatibles con
                    la distribución utilizada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Revisión de versiones</h3>
                <p>
                    Identificamos la versión instalada y verificamos si
                    existen actualizaciones recomendadas para el equipo.
                </p>
            </article>
        </div>

        <p>
            Antes de realizar una actualización importante, revisamos los
            requisitos del sistema, el espacio disponible y la compatibilidad
            de los programas que utiliza el usuario.
        </p>
    </section>

    {{-- CONTROLADORES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPONENTES DEL EQUIPO</span>
            <h2>Actualización de controladores</h2>
            <p>
                Los controladores permiten que el sistema operativo
                reconozca y utilice correctamente los dispositivos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Controladores gráficos</h3>
                <p>
                    Revisamos las versiones de los controladores de video
                    para comprobar compatibilidad y funcionamiento de
                    las características gráficas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Controladores de red</h3>
                <p>
                    Comprobamos los controladores de Wi-Fi y Ethernet
                    para ayudar a mantener una conexión de red estable.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔊</span>
                <h3>Controladores de audio</h3>
                <p>
                    Revisamos los componentes de sonido para identificar
                    versiones disponibles y resolver problemas de
                    reconocimiento o funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖨️</span>
                <h3>Dispositivos externos</h3>
                <p>
                    Comprobamos impresoras, cámaras, escáneres y otros
                    dispositivos que requieren controladores específicos.
                </p>
            </article>
        </div>
    </section>

    {{-- APLICACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROGRAMAS Y HERRAMIENTAS</span>
            <h2>Actualización de aplicaciones</h2>
            <p>
                Los programas también necesitan revisiones periódicas
                para aprovechar sus mejoras y mantener su compatibilidad.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌍</span>
                <h3>Navegadores web</h3>
                <p>
                    Revisamos navegadores utilizados para consultar páginas,
                    trabajar en línea y acceder a diferentes plataformas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📄</span>
                <h3>Herramientas de oficina</h3>
                <p>
                    Comprobamos versiones de procesadores de texto,
                    hojas de cálculo y aplicaciones para presentaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔒</span>
                <h3>Programas de seguridad</h3>
                <p>
                    Revisamos las actualizaciones de las herramientas
                    de protección para que cuenten con las versiones
                    y definiciones disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎨</span>
                <h3>Programas especializados</h3>
                <p>
                    Verificamos la disponibilidad de versiones para
                    aplicaciones de diseño, edición, programación
                    y otras actividades profesionales.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPATIBILIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>REVISIÓN TÉCNICA</span>
            <h2>Compatibilidad antes de actualizar</h2>
            <p>
                No todas las actualizaciones son adecuadas para todos
                los equipos. Por eso realizamos una revisión previa.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Requisitos del sistema</h3>
                <p>
                    Comprobamos que el procesador, la memoria RAM y el
                    almacenamiento cumplan con los requisitos de la versión.
                </p>
            </article>

            <article class="psj-card">
                <h3>Espacio disponible</h3>
                <p>
                    Revisamos el espacio necesario para descargar,
                    preparar e instalar los archivos de actualización.
                </p>
            </article>

            <article class="psj-card">
                <h3>Compatibilidad de programas</h3>
                <p>
                    Consideramos las aplicaciones utilizadas por el usuario
                    para reducir el riesgo de incompatibilidades.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respaldo de información</h3>
                <p>
                    Recomendamos respaldar documentos importantes antes
                    de realizar cambios importantes en el sistema.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo realizamos una actualización?</h2>
            <p>
                Seguimos un proceso organizado para revisar el equipo,
                aplicar los cambios necesarios y comprobar los resultados.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Evaluación inicial</h3>
                <p>
                    Identificamos el sistema operativo, las versiones
                    instaladas y las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Revisión de actualizaciones</h3>
                <p>
                    Buscamos versiones disponibles y verificamos
                    cuáles son apropiadas para el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Preparación</h3>
                <p>
                    Revisamos el almacenamiento, la conexión y los
                    respaldos necesarios antes de comenzar.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Instalación</h3>
                <p>
                    Aplicamos las actualizaciones seleccionadas
                    siguiendo las recomendaciones del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Reinicio y comprobación</h3>
                <p>
                    Cuando es necesario, reiniciamos el equipo
                    y verificamos que los cambios se hayan aplicado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Pruebas finales</h3>
                <p>
                    Comprobamos el funcionamiento del sistema,
                    los programas y los dispositivos principales.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROTECCIÓN DIGITAL</span>
            <h2>Actualizaciones y seguridad informática</h2>
            <p>
                Mantener el software al día es una parte importante
                de las medidas de protección de una computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Corrección de vulnerabilidades</h3>
                <p>
                    Algunas actualizaciones solucionan fallas de seguridad
                    que podrían poner en riesgo los datos y el funcionamiento
                    del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔑</span>
                <h3>Protección de cuentas</h3>
                <p>
                    Recomendamos utilizar contraseñas seguras y mantener
                    actualizadas las aplicaciones que administran información
                    personal o profesional.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Protección de archivos</h3>
                <p>
                    Orientamos sobre respaldos periódicos para reducir
                    el riesgo de pérdida de información ante fallas
                    o incidentes.
                </p>
            </article>
        </div>
    </section>

    {{-- PROBLEMAS COMUNES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>Señales de que tu software necesita atención</h2>
            <p>
                Algunos comportamientos pueden indicar que es necesario
                revisar las versiones y la configuración del sistema.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Programas que dejan de funcionar</h3>
                <p>
                    Algunas aplicaciones pueden presentar errores
                    cuando utilizan versiones antiguas o incompatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mensajes de actualización</h3>
                <p>
                    Las notificaciones pendientes pueden indicar
                    que existen correcciones o mejoras disponibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Problemas con dispositivos</h3>
                <p>
                    Un controlador desactualizado o incompatible
                    puede provocar fallas en determinados componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Errores frecuentes</h3>
                <p>
                    Los cierres inesperados y ciertos errores pueden
                    requerir una revisión del sistema y sus aplicaciones.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>BUENAS PRÁCTICAS</span>
            <h2>Consejos para mantener tu software en buen estado</h2>
            <p>
                Los hábitos de mantenimiento ayudan a conservar
                la computadora organizada y protegida.
            </p>
        </div>

        <div class="psj-card">
            <ul>
                <li>Instala actualizaciones desde fuentes oficiales y confiables.</li>
                <li>Evita descargar programas de páginas desconocidas.</li>
                <li>Realiza respaldos de tus documentos importantes.</li>
                <li>Comprueba que los programas sean compatibles antes de actualizarlos.</li>
                <li>No apagues el equipo mientras se instala una actualización importante.</li>
                <li>Mantén actualizado el sistema operativo y las aplicaciones que utilizas.</li>
                <li>Desinstala programas que ya no necesitas.</li>
                <li>Revisa periódicamente el espacio disponible en el almacenamiento.</li>
            </ul>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes</h2>
            <p>
                Conoce algunas respuestas sobre nuestro servicio de actualización.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>¿Actualizar el software mejora la velocidad?</h3>
                <p>
                    Algunas actualizaciones corrigen errores y mejoran
                    el rendimiento, aunque no todas aumentan la velocidad.
                    El resultado depende del equipo y del software.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Es necesario actualizar todos los programas?</h3>
                <p>
                    Es recomendable mantener actualizados los programas
                    que utilizas, siempre revisando su compatibilidad
                    y las recomendaciones de sus desarrolladores.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo perder mis archivos?</h3>
                <p>
                    Las actualizaciones habituales normalmente conservan
                    los archivos personales, pero siempre es recomendable
                    tener un respaldo antes de cambios importantes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda el servicio?</h3>
                <p>
                    Depende de la cantidad de programas, el tamaño
                    de las actualizaciones, la conexión a internet
                    y las características del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se pueden actualizar computadoras antiguas?</h3>
                <p>
                    Depende de sus componentes y de los requisitos
                    del software. Primero se debe comprobar la compatibilidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿También revisan los controladores?</h3>
                <p>
                    Sí. Podemos revisar los controladores y comprobar
                    si existen versiones compatibles y recomendadas
                    para los dispositivos del equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- CIERRE --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¡Mantén tu computadora al día con PSJPROS!</h2>
        <p>
            Evita trabajar con programas innecesariamente desactualizados.
            Solicita una revisión y recibe orientación para mantener
            tu equipo en condiciones adecuadas.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con PSJPROS</a>
    </section>

</div>
@endsection



@extends('layouts.app')

@section('title', 'Instalación de programas')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Instalación de programas</h1>
        <p class="psj-extra-subtitulo">
            Aplicaciones listas para trabajar, estudiar, crear y disfrutar.
        </p>
        <p>
            En PSJPROS ofrecemos instalación y configuración de programas
            legítimos de acuerdo con las necesidades de cada usuario.
            Revisamos la compatibilidad, los requisitos del sistema y el
            funcionamiento de cada aplicación para que puedas utilizarla
            correctamente en tu computadora.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿En qué consiste la instalación de programas?</h2>
            <p>
                Es el proceso de preparar una computadora para utilizar
                aplicaciones de manera correcta. Incluye revisar requisitos,
                obtener instaladores confiables, realizar la instalación,
                configurar las opciones principales y comprobar que el
                programa funcione adecuadamente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📥</span>
                <h3>Instalación guiada</h3>
                <p>
                    Realizamos el proceso de instalación siguiendo las
                    indicaciones del fabricante y verificando que los
                    componentes necesarios queden correctamente configurados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Configuración personalizada</h3>
                <p>
                    Ajustamos las preferencias principales de cada aplicación,
                    tomando en cuenta el tipo de actividad, las características
                    del equipo y las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✅</span>
                <h3>Pruebas de funcionamiento</h3>
                <p>
                    Abrimos las aplicaciones instaladas, revisamos sus
                    funciones principales y comprobamos que puedan ejecutarse
                    correctamente en el sistema.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE PROGRAMAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CATÁLOGO DE APLICACIONES</span>
            <h2>Tipos de programas que podemos instalar</h2>
            <p>
                Existen aplicaciones diseñadas para diferentes actividades.
                Te orientamos para seleccionar e instalar las que sean
                compatibles con tu computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📄</span>
                <h3>Ofimática y productividad</h3>
                <p>
                    Aplicaciones para crear documentos, elaborar hojas de
                    cálculo, preparar presentaciones, organizar información
                    y realizar actividades administrativas o escolares.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Navegadores web</h3>
                <p>
                    Instalación y configuración de navegadores para acceder
                    a páginas de internet, utilizar plataformas educativas,
                    consultar información y trabajar en servicios en línea.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎨</span>
                <h3>Diseño y edición</h3>
                <p>
                    Programas para edición de imágenes, diseño gráfico,
                    ilustración, creación de contenido visual y
                    procesamiento de fotografías.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎬</span>
                <h3>Edición de video y audio</h3>
                <p>
                    Herramientas para editar videos, recortar grabaciones,
                    trabajar con pistas de audio, preparar contenido
                    multimedia y realizar proyectos audiovisuales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Programación y desarrollo</h3>
                <p>
                    Entornos de desarrollo, editores de código, herramientas
                    para administrar proyectos y programas necesarios
                    para aprender o trabajar en programación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Seguridad informática</h3>
                <p>
                    Aplicaciones de protección, herramientas de análisis
                    y utilidades que ayudan a mantener el sistema y la
                    información del usuario protegidos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📚</span>
                <h3>Programas educativos</h3>
                <p>
                    Software para estudiar, practicar matemáticas,
                    consultar materiales, aprender idiomas, realizar
                    investigaciones y desarrollar actividades académicas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🗜️</span>
                <h3>Compresión de archivos</h3>
                <p>
                    Herramientas para comprimir, descomprimir y organizar
                    archivos, facilitando el almacenamiento y el intercambio
                    de documentos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Aplicaciones de entretenimiento</h3>
                <p>
                    Instalación de plataformas y aplicaciones de
                    entretenimiento, siempre que el equipo cumpla
                    con los requisitos necesarios.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPATIBILIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>REVISIÓN PREVIA</span>
            <h2>Verificamos la compatibilidad de cada programa</h2>
            <p>
                Antes de instalar una aplicación comprobamos que la
                computadora tenga las condiciones necesarias para ejecutarla.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Sistema operativo</h3>
                <p>
                    Revisamos la versión de Windows, Linux u otro sistema
                    operativo, así como la arquitectura y las condiciones
                    que requiere el programa.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Memoria RAM</h3>
                <p>
                    Comprobamos que exista memoria suficiente para ejecutar
                    la aplicación y permitir que el sistema continúe
                    funcionando correctamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Procesador</h3>
                <p>
                    Revisamos el modelo y las capacidades del procesador
                    para determinar si cumple con los requisitos
                    de funcionamiento del software.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Espacio de almacenamiento</h3>
                <p>
                    Verificamos que exista suficiente espacio disponible
                    para descargar, instalar y utilizar la aplicación,
                    incluyendo sus archivos adicionales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Tarjeta gráfica</h3>
                <p>
                    Para programas de diseño, edición y videojuegos,
                    revisamos las capacidades gráficas y los requisitos
                    de video indicados por el fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Conexión a internet</h3>
                <p>
                    Comprobamos si el programa requiere conexión para
                    descargar archivos, activarse, actualizarse o
                    utilizar funciones en línea.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCEDIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo realizamos la instalación?</h2>
            <p>
                Seguimos un procedimiento organizado para reducir errores
                y asegurar que las aplicaciones queden listas para utilizarse.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Identificación de necesidades</h3>
                <p>
                    Conversamos con el usuario para conocer qué programa
                    necesita, para qué actividad lo utilizará y qué
                    funciones espera obtener.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Revisión del equipo</h3>
                <p>
                    Analizamos el sistema operativo, procesador, memoria
                    RAM y almacenamiento para verificar que el equipo
                    pueda ejecutar la aplicación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Obtención del instalador</h3>
                <p>
                    Localizamos el instalador desde el sitio oficial
                    del fabricante o una fuente autorizada, evitando
                    archivos modificados o de procedencia desconocida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Preparación del sistema</h3>
                <p>
                    Revisamos el espacio disponible, los permisos
                    necesarios y los componentes adicionales que
                    requiere el programa.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Instalación del programa</h3>
                <p>
                    Ejecutamos el instalador y seguimos los pasos
                    correspondientes, seleccionando las opciones
                    adecuadas para el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Configuración inicial</h3>
                <p>
                    Ajustamos las preferencias principales, idioma,
                    ubicación de archivos y otras opciones disponibles
                    según el tipo de aplicación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Actualización y activación</h3>
                <p>
                    Comprobamos si existen actualizaciones y, cuando
                    corresponda, orientamos sobre la activación mediante
                    una licencia válida del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas y entrega</h3>
                <p>
                    Abrimos el programa, comprobamos sus funciones
                    principales y explicamos al usuario cómo comenzar
                    a utilizarlo.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>INSTALACIÓN RESPONSABLE</span>
            <h2>Seguridad y legalidad del software</h2>
            <p>
                La seguridad es una parte fundamental de cualquier
                instalación. Utilizar programas confiables ayuda a
                proteger el equipo y la información personal.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Fuentes oficiales</h3>
                <p>
                    Preferimos descargar aplicaciones desde las páginas
                    oficiales de sus desarrolladores o distribuidores
                    autorizados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Prevención de amenazas</h3>
                <p>
                    Evitamos instaladores desconocidos, archivos
                    modificados y paquetes que puedan incluir
                    programas no deseados o malware.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📜</span>
                <h3>Licencias legítimas</h3>
                <p>
                    Respetamos las condiciones de uso del software
                    y recomendamos utilizar licencias válidas,
                    versiones gratuitas o alternativas autorizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Actualizaciones</h3>
                <p>
                    Revisamos las actualizaciones disponibles para
                    mantener las aplicaciones corregidas y compatibles
                    con el sistema.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE LICENCIA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>INFORMACIÓN IMPORTANTE</span>
            <h2>Tipos de software y licencias</h2>
            <p>
                No todos los programas funcionan bajo las mismas
                condiciones de uso. Es importante conocer sus
                características antes de instalarlos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🆓</span>
                <h3>Software gratuito</h3>
                <p>
                    Aplicaciones que pueden utilizarse sin pagar
                    por una licencia, de acuerdo con las condiciones
                    establecidas por sus desarrolladores.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💳</span>
                <h3>Software de pago</h3>
                <p>
                    Programas que requieren adquirir una licencia
                    o suscripción para acceder a sus funciones
                    y condiciones de uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔓</span>
                <h3>Software de código abierto</h3>
                <p>
                    Aplicaciones cuyo código fuente está disponible
                    bajo una licencia que permite determinados usos,
                    modificaciones y distribuciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">☁️</span>
                <h3>Aplicaciones en línea</h3>
                <p>
                    Herramientas que funcionan mediante un navegador
                    o conexión a internet y que pueden requerir
                    una cuenta para utilizarse.
                </p>
            </article>
        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>VENTAJAS DEL SERVICIO</span>
            <h2>Beneficios de instalar correctamente tus programas</h2>
            <p>
                Una instalación adecuada facilita el uso de las
                aplicaciones y ayuda a evitar problemas posteriores.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">✅</span>
                <h3>Funcionamiento correcto</h3>
                <p>
                    Comprobamos que el programa se abra y ejecute
                    sus funciones principales después de instalarlo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏱️</span>
                <h3>Ahorro de tiempo</h3>
                <p>
                    Recibes orientación para tener las aplicaciones
                    necesarias sin invertir tiempo en procesos
                    complicados de instalación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Software adecuado</h3>
                <p>
                    Te ayudamos a identificar opciones que se adapten
                    a tus actividades y a las capacidades de tu equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔒</span>
                <h3>Mayor seguridad</h3>
                <p>
                    La utilización de fuentes confiables reduce el riesgo
                    de instalar archivos peligrosos o aplicaciones
                    modificadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Configuración personalizada</h3>
                <p>
                    Las aplicaciones quedan preparadas de acuerdo
                    con las preferencias y necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📚</span>
                <h3>Orientación de uso</h3>
                <p>
                    Explicamos las funciones iniciales para que puedas
                    comenzar a utilizar el programa con mayor facilidad.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONSEJOS PARA EL USUARIO</span>
            <h2>Recomendaciones antes y después de instalar programas</h2>
            <p>
                Seguir estas recomendaciones ayuda a mantener
                tu computadora organizada y protegida.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Descarga desde sitios confiables</h3>
                <p>
                    Evita páginas desconocidas y archivos que prometan
                    versiones modificadas o funciones no autorizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Comprueba los requisitos</h3>
                <p>
                    Revisa la memoria, almacenamiento y sistema operativo
                    que necesita cada aplicación antes de instalarla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Lee las opciones de instalación</h3>
                <p>
                    Revisa los componentes adicionales y evita aceptar
                    instalaciones de software que no necesitas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Mantén los programas actualizados</h3>
                <p>
                    Instala las actualizaciones disponibles desde
                    los mecanismos oficiales de cada aplicación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Desinstala aplicaciones innecesarias</h3>
                <p>
                    Retira los programas que ya no utilizas mediante
                    las opciones correspondientes del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Conserva tus licencias</h3>
                <p>
                    Guarda los comprobantes, cuentas y datos de activación
                    de los programas que hayas adquirido legalmente.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes</h2>
            <p>
                Conoce las respuestas a algunas de las preguntas
                más comunes sobre instalación de programas.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Pueden instalar cualquier programa?</h3>
                <p>
                    Podemos orientarte e instalar programas compatibles
                    con tu equipo, siempre que se puedan obtener legalmente
                    y cumplan sus condiciones de uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Necesito tener una licencia?</h3>
                <p>
                    Depende de la aplicación. Algunas son gratuitas,
                    otras utilizan suscripciones y algunas requieren
                    adquirir una licencia para su utilización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Pueden instalar programas en una laptop?</h3>
                <p>
                    Sí. Revisamos las características de la laptop
                    y los requisitos del software antes de realizar
                    la instalación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Qué sucede si mi computadora no es compatible?</h3>
                <p>
                    Te explicamos qué requisito no cumple y podemos
                    orientarte sobre alternativas compatibles o
                    posibles actualizaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Pueden configurar los programas?</h3>
                <p>
                    Sí. Podemos ajustar las opciones iniciales
                    disponibles para que la aplicación se adapte
                    mejor a tus necesidades.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Mis archivos personales se mantienen seguros?</h3>
                <p>
                    La instalación se realiza procurando conservar
                    tus documentos. Si algún procedimiento pudiera
                    afectar tus archivos, debe revisarse previamente
                    y contar con tu autorización.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>Tu computadora preparada para nuevas actividades</h2>
        <p>
            En PSJPROS buscamos que cada aplicación instalada responda
            a una necesidad real. Te orientamos durante el proceso,
            revisamos la compatibilidad y comprobamos el funcionamiento
            del software.
        </p>
        <p>
            Nuestro compromiso es trabajar con responsabilidad,
            utilizar fuentes confiables y respetar las licencias
            y condiciones de cada programa.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">
            Contactar con PSJPROS
        </a>
    </section>

    {{-- SOLICITUD --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Qué programa necesitas instalar?</h2>
        <p>
            Cuéntanos qué aplicación necesitas, para qué la utilizarás
            y qué tipo de computadora tienes. Te orientaremos sobre
            la compatibilidad y el siguiente paso.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar servicio
        </a>
    </section>

</div>
@endsection

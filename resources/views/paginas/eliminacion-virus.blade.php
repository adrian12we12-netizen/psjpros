
@extends('layouts.app')

@section('title', 'Detección y eliminación de malware')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Detección y eliminación de malware</h1>
        <p class="psj-extra-subtitulo">
            Recupera un entorno digital más seguro, protege tu información
            y mejora el funcionamiento de tu computadora.
        </p>
        <p>
            Analizamos comportamientos sospechosos, identificamos posibles
            amenazas y aplicamos medidas de limpieza y prevención para
            reducir los riesgos de seguridad en tu equipo.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Qué es el malware?</h2>
            <p>
                El malware es un tipo de software malicioso diseñado para
                afectar el funcionamiento de los dispositivos, acceder
                a información o realizar actividades sin autorización.
            </p>
        </div>

        <p>
            Una computadora puede infectarse al descargar archivos
            desconocidos, abrir enlaces sospechosos, instalar programas
            de fuentes no confiables o conectar dispositivos que contienen
            archivos maliciosos.
        </p>

        <p>
            Algunas amenazas pueden provocar lentitud, mostrar publicidad
            no deseada, modificar configuraciones, recopilar información
            o impedir el acceso normal a los archivos y programas.
        </p>

        <p>
            En PSJPROS realizamos una revisión técnica para identificar
            posibles amenazas, analizar el comportamiento del equipo
            y determinar las acciones necesarias para recuperar un entorno
            de trabajo más seguro.
        </p>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Análisis de amenazas</h3>
                <p>
                    Revisamos archivos, procesos, aplicaciones y
                    comportamientos sospechosos para detectar posibles
                    infecciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza del sistema</h3>
                <p>
                    Aplicamos herramientas de seguridad para identificar,
                    poner en cuarentena o eliminar amenazas detectadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Protección preventiva</h3>
                <p>
                    Proporcionamos recomendaciones para reducir el riesgo
                    de nuevas infecciones y proteger la información.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE MALWARE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>TIPOS DE AMENAZAS</span>
            <h2>Principales tipos de malware</h2>
            <p>
                Existen diferentes amenazas informáticas y cada una puede
                afectar al equipo de distintas maneras.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🦠</span>
                <h3>Virus informáticos</h3>
                <p>
                    Programas maliciosos que pueden infectar archivos
                    y propagarse cuando estos se ejecutan o comparten.
                    Pueden alterar el funcionamiento del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐴</span>
                <h3>Troyanos</h3>
                <p>
                    Programas que aparentan ser legítimos, pero ocultan
                    funciones maliciosas que pueden permitir acciones
                    no autorizadas en el dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔒</span>
                <h3>Ransomware</h3>
                <p>
                    Amenaza que puede cifrar archivos y exigir un pago
                    para intentar recuperar el acceso a la información.
                    Es especialmente importante contar con respaldos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🕵️</span>
                <h3>Spyware</h3>
                <p>
                    Software diseñado para recopilar información
                    sobre la actividad del usuario sin su conocimiento
                    o autorización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📢</span>
                <h3>Adware malicioso</h3>
                <p>
                    Puede mostrar publicidad excesiva, modificar
                    el navegador o redirigir al usuario hacia páginas
                    no deseadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🪱</span>
                <h3>Gusanos informáticos</h3>
                <p>
                    Amenazas capaces de propagarse entre dispositivos
                    o redes aprovechando determinadas vulnerabilidades
                    o configuraciones inseguras.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Keyloggers</h3>
                <p>
                    Herramientas maliciosas que pueden registrar
                    las pulsaciones del teclado y comprometer
                    información escrita por el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Secuestradores del navegador</h3>
                <p>
                    Modifican la página de inicio, el buscador
                    o las configuraciones del navegador sin
                    el consentimiento del usuario.
                </p>
            </article>
        </div>
    </section>

    {{-- SEÑALES DE INFECCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>Señales de que tu computadora podría estar infectada</h2>
            <p>
                Algunos comportamientos pueden indicar la presencia
                de programas no deseados o amenazas informáticas.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🐢</span>
                <h3>Rendimiento lento</h3>
                <p>
                    El equipo tarda más de lo habitual en iniciar,
                    abrir aplicaciones o realizar tareas sencillas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📢</span>
                <h3>Publicidad inesperada</h3>
                <p>
                    Aparecen ventanas, anuncios o redirecciones
                    incluso cuando no se está navegando por internet.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Errores desconocidos</h3>
                <p>
                    Se presentan mensajes extraños, aplicaciones
                    que se cierran o comportamientos inusuales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Consumo elevado de recursos</h3>
                <p>
                    El procesador, la memoria o la red presentan
                    actividad elevada sin una explicación aparente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Comportamiento extraño del navegador</h3>
                <p>
                    Cambia el buscador, aparecen extensiones desconocidas
                    o se abren páginas que el usuario no solicitó.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Archivos modificados</h3>
                <p>
                    Algunos documentos desaparecen, cambian de nombre
                    o dejan de abrirse correctamente.
                </p>
            </article>
        </div>

        <div class="psj-extra-destacado">
            <h2>Importante: no todas las fallas son malware</h2>
            <p>
                La lentitud, los errores y el sobrecalentamiento también
                pueden deberse a problemas de hardware, falta de espacio
                o configuraciones incorrectas. Por eso es importante
                realizar un diagnóstico antes de tomar medidas.
            </p>
        </div>
    </section>

    {{-- ANÁLISIS DE AMENAZAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>DIAGNÓSTICO DE SEGURIDAD</span>
            <h2>Análisis de amenazas informáticas</h2>
            <p>
                Revisamos diferentes áreas del sistema para identificar
                actividades que puedan representar un riesgo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Archivos sospechosos</h3>
                <p>
                    Analizamos archivos descargados, documentos y elementos
                    que presentan características inusuales o alertas
                    de las herramientas de seguridad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Programas instalados</h3>
                <p>
                    Revisamos las aplicaciones presentes en el equipo
                    para identificar programas desconocidos,
                    innecesarios o potencialmente peligrosos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Procesos del sistema</h3>
                <p>
                    Comprobamos procesos activos y el uso de recursos
                    para identificar comportamientos que requieren
                    una investigación adicional.
                </p>
            </article>

            <article class="psj-card">
                <h3>Inicio automático</h3>
                <p>
                    Revisamos los programas configurados para ejecutarse
                    al iniciar Windows u otro sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Navegadores y extensiones</h3>
                <p>
                    Comprobamos extensiones, permisos y configuraciones
                    que podrían haber sido modificadas por software no deseado.
                </p>
            </article>

            <article class="psj-card">
                <h3>Conexiones de red</h3>
                <p>
                    Revisamos comportamientos de conexión inusuales
                    que puedan requerir un análisis de seguridad.
                </p>
            </article>
        </div>
    </section>

    {{-- ELIMINACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>LIMPIEZA ESPECIALIZADA</span>
            <h2>Detección y eliminación de amenazas</h2>
            <p>
                Después del diagnóstico, determinamos qué acciones
                son apropiadas para atender los problemas encontrados.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔎</span>
                <h3>Análisis de seguridad</h3>
                <p>
                    Ejecutamos revisiones con herramientas de protección
                    para detectar archivos y aplicaciones sospechosas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Eliminación o cuarentena</h3>
                <p>
                    Cuando se confirma una amenaza, aplicamos las opciones
                    de limpieza o aislamiento disponibles para evitar
                    que continúe afectando el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Corrección de configuraciones</h3>
                <p>
                    Revisamos cambios no deseados en el navegador,
                    aplicaciones y opciones del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Revisión posterior</h3>
                <p>
                    Realizamos comprobaciones adicionales para verificar
                    si persisten señales de infección o comportamientos
                    sospechosos.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESO DE SERVICIO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo trabajamos en PSJPROS?</h2>
            <p>
                Seguimos un proceso ordenado para atender cada caso
                de acuerdo con sus características y nivel de riesgo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Escuchamos los síntomas reportados por el usuario
                    y recopilamos información sobre el comportamiento
                    de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Diagnóstico inicial</h3>
                <p>
                    Revisamos el estado general del sistema y buscamos
                    indicios de actividad sospechosa.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Identificación de amenazas</h3>
                <p>
                    Analizamos los resultados de las herramientas
                    de seguridad y determinamos los riesgos encontrados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Protección de información</h3>
                <p>
                    Evaluamos la necesidad de respaldar archivos
                    importantes antes de realizar cambios en el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Limpieza del equipo</h3>
                <p>
                    Aplicamos las medidas de eliminación, aislamiento
                    y corrección correspondientes al diagnóstico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Verificación</h3>
                <p>
                    Comprobamos el funcionamiento del sistema y realizamos
                    nuevos análisis cuando es necesario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Recomendaciones</h3>
                <p>
                    Explicamos los resultados y proporcionamos medidas
                    para mejorar la protección del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega del equipo</h3>
                <p>
                    Informamos sobre el trabajo realizado y las
                    recomendaciones para el uso posterior.
                </p>
            </article>
        </div>
    </section>

    {{-- PROTECCIÓN DE DATOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>INFORMACIÓN IMPORTANTE</span>
            <h2>Protección de archivos y datos personales</h2>
            <p>
                La seguridad informática también implica proteger
                los documentos y la información del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Copias de seguridad</h3>
                <p>
                    Recomendamos conservar copias de documentos importantes
                    en medios o servicios seguros y separados del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔑</span>
                <h3>Contraseñas</h3>
                <p>
                    Si existen indicios de robo de credenciales, recomendamos
                    cambiar las contraseñas desde un dispositivo confiable
                    y activar la verificación en dos pasos cuando esté disponible.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Privacidad</h3>
                <p>
                    Evita compartir contraseñas, códigos de acceso
                    o información privada durante la revisión técnica.
                </p>
            </article>
        </div>

        <div class="psj-extra-destacado">
            <h2>¿Sospechas de ransomware?</h2>
            <p>
                Si tus archivos aparecen bloqueados o con extensiones
                desconocidas, evita seguir utilizando el equipo y no
                realices pagos ni descargues supuestas herramientas
                de recuperación sin una evaluación especializada.
            </p>
        </div>
    </section>

    {{-- PREVENCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PREVENCIÓN</span>
            <h2>Consejos para evitar futuras infecciones</h2>
            <p>
                Los buenos hábitos digitales ayudan a reducir
                la posibilidad de que nuevas amenazas afecten tu computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Descargas confiables</h3>
                <p>
                    Descarga programas únicamente desde páginas oficiales
                    o fuentes verificadas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Correos sospechosos</h3>
                <p>
                    Evita abrir archivos adjuntos o enlaces inesperados,
                    especialmente cuando solicitan información personal.
                </p>
            </article>

            <article class="psj-card">
                <h3>Software actualizado</h3>
                <p>
                    Mantén actualizado el sistema operativo, el navegador
                    y las aplicaciones que utilizas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Protección activa</h3>
                <p>
                    Utiliza herramientas de seguridad confiables
                    y conserva activadas sus funciones de protección.
                </p>
            </article>

            <article class="psj-card">
                <h3>Dispositivos USB</h3>
                <p>
                    Evita conectar memorias USB de origen desconocido
                    y analiza los dispositivos antes de abrir sus archivos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respaldos periódicos</h3>
                <p>
                    Guarda copias de seguridad de tus documentos
                    para reducir el impacto de una infección o falla.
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
                Conoce más sobre nuestro servicio de detección
                y eliminación de malware.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>¿Cómo sé si mi computadora tiene un virus?</h3>
                <p>
                    La lentitud, los anuncios inesperados y los errores
                    pueden ser señales, pero no confirman por sí solos
                    una infección. Es necesario realizar un análisis.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿El malware puede robar mis contraseñas?</h3>
                <p>
                    Algunas amenazas están diseñadas para obtener
                    credenciales e información personal. Si sospechas
                    de una infección, cambia tus contraseñas desde
                    un dispositivo confiable.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se pueden recuperar los archivos afectados?</h3>
                <p>
                    Depende del tipo de amenaza y del estado de los archivos.
                    Los respaldos son la alternativa más confiable
                    para recuperar información.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Es necesario formatear la computadora?</h3>
                <p>
                    No siempre. Primero se debe evaluar la amenaza.
                    En algunos casos puede ser suficiente una limpieza;
                    otros pueden requerir reinstalar el sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Un antivirus elimina todas las amenazas?</h3>
                <p>
                    Ninguna herramienta garantiza detectar todo tipo
                    de amenaza. Por eso también son importantes
                    el diagnóstico y los hábitos de prevención.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tarda la limpieza?</h3>
                <p>
                    El tiempo depende de la cantidad de amenazas,
                    la capacidad del equipo, el estado del sistema
                    y las acciones necesarias.
                </p>
            </article>
        </div>
    </section>

    {{-- CIERRE --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¡Protege tu computadora con PSJPROS!</h2>
        <p>
            No ignores los comportamientos sospechosos de tu equipo.
            Solicita una revisión técnica para identificar posibles amenazas,
            proteger tu información y recibir recomendaciones de seguridad.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con PSJPROS</a>
    </section>

</div>
@endsection


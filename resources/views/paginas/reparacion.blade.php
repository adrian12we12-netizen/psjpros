
@extends('layouts.app')

@section('title', 'Reparación de equipos')

@section('content')

<div class="psj-pagina-extra">

    {{-- =====================================================
         1. PRESENTACIÓN PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">

        <span class="psj-extra-etiqueta">
            PSJPROS · CENTRO TECNOLÓGICO
        </span>

        <h1>Reparación de equipos</h1>

        <p class="psj-extra-subtitulo">
            Soluciones técnicas para recuperar el funcionamiento,
            rendimiento y confiabilidad de tus dispositivos.
        </p>

        <p>
            La reparación de equipos informáticos es un servicio especializado
            que tiene como finalidad solucionar problemas físicos y técnicos
            que afectan el funcionamiento de computadoras de escritorio,
            laptops y otros dispositivos relacionados con la informática.
        </p>

        <p>
            En PSJPROS realizamos una evaluación de las condiciones del equipo
            para identificar los componentes que presentan fallas y determinar
            las alternativas de reparación más adecuadas. Nuestro objetivo
            es recuperar las funciones del dispositivo, aprovechar sus
            componentes y ofrecer soluciones que respondan a las necesidades
            de cada usuario.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>

    </header>


    {{-- =====================================================
         2. ¿QUÉ ES LA REPARACIÓN DE EQUIPOS?
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONOCE NUESTRO SERVICIO</span>

            <h2>¿Qué es la reparación de equipos informáticos?</h2>

            <p>
                Es el conjunto de procedimientos técnicos utilizados
                para identificar y solucionar daños o problemas que
                impiden que una computadora funcione correctamente.
                Puede involucrar la revisión de componentes electrónicos,
                sustitución de piezas, reparación de conexiones,
                configuración del sistema operativo y solución
                de problemas relacionados con los programas.
            </p>

            <p>
                Una reparación debe comenzar con un diagnóstico.
                No todos los problemas requieren cambiar piezas:
                algunas fallas pueden solucionarse mediante ajustes,
                limpieza técnica, configuraciones o correcciones
                del sistema.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⌕</span>

                <h3>Evaluación del dispositivo</h3>

                <p>
                    Revisamos las condiciones físicas y funcionales
                    de la computadora para conocer los síntomas,
                    detectar anomalías y establecer las posibles
                    causas del problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>

                <h3>Reparación especializada</h3>

                <p>
                    Realizamos los procedimientos necesarios para
                    corregir la falla, recuperar conexiones,
                    configurar componentes o sustituir piezas
                    cuando sea técnicamente necesario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>

                <h3>Comprobación final</h3>

                <p>
                    Verificamos que las funciones relacionadas con
                    la reparación trabajen correctamente y que
                    el equipo responda de manera adecuada.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         3. TIPOS DE EQUIPOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>TIPOS DE DISPOSITIVOS</span>

            <h2>Equipos que pueden necesitar reparación</h2>

            <p>
                Los dispositivos informáticos cuentan con diferentes
                características y componentes. Por eso, cada reparación
                debe adaptarse al modelo, diseño, funcionamiento
                y condiciones particulares del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>

                <h3>Computadoras de escritorio</h3>

                <p>
                    Estos equipos permiten revisar y sustituir
                    diferentes componentes internos, como memoria RAM,
                    unidades de almacenamiento, fuentes de alimentación,
                    tarjetas y sistemas de refrigeración.
                </p>

                <p>
                    Las reparaciones pueden incluir problemas de encendido,
                    conexiones, rendimiento, ventilación y funcionamiento
                    general del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Computadoras portátiles</h3>

                <p>
                    Las laptops requieren procedimientos específicos
                    debido a su diseño compacto y a la integración
                    de sus componentes.
                </p>

                <p>
                    Se pueden evaluar problemas de batería, teclado,
                    pantalla, conectores, almacenamiento, refrigeración
                    y funcionamiento del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>

                <h3>Dispositivos y periféricos</h3>

                <p>
                    También pueden presentarse problemas en teclados,
                    mouse, monitores, impresoras y otros dispositivos
                    utilizados junto con la computadora.
                </p>

                <p>
                    La revisión permite determinar si la falla está
                    en el periférico, en su conexión o en la configuración
                    del equipo principal.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         4. REPARACIÓN DE HARDWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>COMPONENTES FÍSICOS</span>

            <h2>Reparación de hardware</h2>

            <p>
                El hardware está formado por todos los elementos físicos
                que integran una computadora. Estos componentes trabajan
                en conjunto para procesar información, almacenar datos,
                mostrar imágenes y permitir la interacción con el usuario.
            </p>

            <p>
                Cuando uno de ellos presenta daños o deja de funcionar
                correctamente, puede afectar el rendimiento de todo
                el sistema. Por eso es importante identificar el componente
                responsable antes de realizar cualquier intervención.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Reparación de memoria RAM</h3>

                <p>
                    La memoria RAM almacena temporalmente los datos
                    que utilizan los programas mientras están funcionando.
                    Sus fallas pueden provocar bloqueos, reinicios,
                    errores de sistema y problemas de arranque.
                </p>

                <p>
                    Se realizan pruebas de funcionamiento, revisión
                    de conexiones y comprobación de compatibilidad
                    para determinar si el módulo puede seguir utilizándose
                    o necesita reemplazo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>

                <h3>Reparación de discos duros y SSD</h3>

                <p>
                    Los discos duros y unidades de estado sólido
                    almacenan el sistema operativo, programas
                    y documentos del usuario.
                </p>

                <p>
                    Pueden presentar errores de lectura, lentitud,
                    dificultades de reconocimiento y fallas de arranque.
                    Se revisa su estado para determinar si es posible
                    solucionar el problema o si conviene sustituir
                    la unidad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>

                <h3>Reparación de fuentes de alimentación</h3>

                <p>
                    La fuente de alimentación proporciona energía
                    a los diferentes componentes de una computadora
                    de escritorio.
                </p>

                <p>
                    Una falla puede provocar que el equipo no encienda,
                    se apague inesperadamente o presente inestabilidad.
                    Se revisan las conexiones y el estado de la fuente.
                    Las intervenciones eléctricas deben realizarse
                    con las medidas de seguridad correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>

                <h3>Sistemas de refrigeración</h3>

                <p>
                    Los ventiladores y disipadores ayudan a controlar
                    la temperatura de los componentes internos.
                    Cuando no funcionan correctamente, puede aparecer
                    sobrecalentamiento.
                </p>

                <p>
                    La revisión puede incluir ventiladores, disipadores,
                    flujo de aire y condiciones de la pasta térmica,
                    cuando corresponda.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>

                <h3>Reparación de pantallas</h3>

                <p>
                    Las pantallas pueden presentar líneas, parpadeos,
                    manchas, ausencia de imagen o problemas de iluminación.
                </p>

                <p>
                    Se revisan las conexiones, el panel y los elementos
                    relacionados con la salida de video para determinar
                    el origen de la falla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>

                <h3>Reparación de teclados</h3>

                <p>
                    Un teclado puede presentar teclas que no responden,
                    caracteres incorrectos, daños físicos o problemas
                    de conexión.
                </p>

                <p>
                    Se comprueba su funcionamiento y se determina
                    si es posible realizar una limpieza, corrección
                    de conexión o sustitución del componente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>

                <h3>Conectores y puertos</h3>

                <p>
                    Los puertos USB, conectores de audio, entradas
                    de alimentación y conexiones de video pueden
                    dañarse por desgaste o manipulación incorrecta.
                </p>

                <p>
                    Se inspeccionan las conexiones y se comprueba
                    si existe daño físico o un problema de comunicación
                    con el dispositivo conectado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▥</span>

                <h3>Tarjetas y componentes internos</h3>

                <p>
                    Las tarjetas electrónicas y otros componentes
                    internos pueden presentar problemas de conexión,
                    incompatibilidad o fallas de funcionamiento.
                </p>

                <p>
                    Se realizan comprobaciones para determinar
                    si el componente necesita ajustes, sustitución
                    o una revisión más especializada.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         5. REPARACIÓN DE SOFTWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>SISTEMAS Y PROGRAMAS</span>

            <h2>Reparación de software</h2>

            <p>
                El software es la parte lógica de la computadora.
                Incluye el sistema operativo, controladores,
                aplicaciones y herramientas necesarias para realizar
                diferentes actividades.
            </p>

            <p>
                Los errores de instalación, archivos dañados,
                configuraciones incorrectas y problemas de seguridad
                pueden impedir que los programas funcionen adecuadamente.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Reparación del sistema operativo</h3>

                <p>
                    Se revisan problemas que afectan el inicio,
                    estabilidad y funcionamiento del sistema operativo.
                    Pueden incluir archivos dañados, errores de arranque
                    y configuraciones incorrectas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⟳</span>

                <h3>Corrección de controladores</h3>

                <p>
                    Se identifican problemas relacionados con los drivers
                    que permiten la comunicación entre el sistema operativo
                    y los componentes físicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌘</span>

                <h3>Reparación de programas</h3>

                <p>
                    Se revisan aplicaciones que se cierran inesperadamente,
                    no abren, presentan errores o tienen instalaciones
                    incompletas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⛨</span>

                <h3>Eliminación de software malicioso</h3>

                <p>
                    Se realizan revisiones para identificar programas
                    maliciosos, archivos sospechosos y comportamientos
                    que puedan comprometer la seguridad del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>

                <h3>Corrección de configuraciones</h3>

                <p>
                    Se revisan ajustes del sistema, servicios,
                    permisos y configuraciones que puedan ocasionar
                    errores durante el uso de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⇧</span>

                <h3>Solución de errores de actualización</h3>

                <p>
                    Se revisan fallas relacionadas con actualizaciones
                    interrumpidas, incompatibilidades y problemas
                    que aparecen después de instalar nuevas versiones.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         6. PROBLEMAS FRECUENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>IDENTIFICACIÓN DE FALLAS</span>

            <h2>Problemas frecuentes que requieren reparación</h2>

            <p>
                Algunos síntomas pueden indicar que existe un problema
                físico o lógico. Identificarlos a tiempo permite
                solicitar una evaluación y evitar intervenciones
                que puedan empeorar las condiciones del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>La computadora no enciende</h3>

                <p>
                    Puede estar relacionado con la fuente de alimentación,
                    batería, cargador, conexiones internas o tarjeta madre.
                    Es necesario realizar pruebas para identificar
                    el origen del problema.
                </p>
            </article>

            <article class="psj-card">
                <h3>La computadora se reinicia sola</h3>

                <p>
                    Los reinicios inesperados pueden estar relacionados
                    con temperaturas elevadas, errores de memoria,
                    problemas eléctricos o fallas del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <h3>La pantalla permanece negra</h3>

                <p>
                    Puede existir un problema de pantalla, memoria,
                    conexión de video, tarjeta gráfica o arranque.
                    Se deben revisar los componentes relacionados.
                </p>
            </article>

            <article class="psj-card">
                <h3>El equipo trabaja demasiado lento</h3>

                <p>
                    La lentitud puede tener diferentes causas,
                    como almacenamiento defectuoso, recursos insuficientes,
                    programas innecesarios o errores del sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>Se escuchan ruidos extraños</h3>

                <p>
                    Los sonidos anormales pueden provenir de ventiladores
                    o unidades mecánicas de almacenamiento. Si se sospecha
                    una falla del disco duro, conviene apagar el equipo
                    y evitar seguir utilizándolo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Los dispositivos no son reconocidos</h3>

                <p>
                    Cuando una computadora no detecta memorias USB,
                    impresoras, teclados u otros periféricos,
                    puede existir un problema de conexión,
                    controlador o configuración.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         7. PROCESO DE REPARACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>NUESTRO PROCEDIMIENTO</span>

            <h2>Proceso profesional de reparación</h2>

            <p>
                Una reparación adecuada requiere organización,
                análisis y comprobación. En PSJPROS consideramos
                importante seguir un procedimiento que permita
                conocer el problema y mantener informado al usuario.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>

                <h3>Recepción del dispositivo</h3>

                <p>
                    Se registra el equipo y se recopila la descripción
                    de los síntomas, antecedentes y problemas que
                    ha experimentado el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>

                <h3>Inspección física</h3>

                <p>
                    Se revisa el estado exterior, conexiones,
                    pantalla, teclado, carcasa y otros elementos
                    visibles que puedan presentar daños.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>

                <h3>Diagnóstico técnico</h3>

                <p>
                    Se realizan pruebas de hardware y software
                    para determinar qué componente o configuración
                    está provocando el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>

                <h3>Evaluación de soluciones</h3>

                <p>
                    Se analizan las alternativas de reparación,
                    la disponibilidad de piezas y las condiciones
                    necesarias para recuperar el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>

                <h3>Presupuesto y autorización</h3>

                <p>
                    Se informa sobre el problema, el trabajo
                    propuesto y los posibles componentes necesarios.
                    La intervención se realiza después de recibir
                    la autorización correspondiente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>

                <h3>Intervención técnica</h3>

                <p>
                    Se llevan a cabo los procedimientos de reparación,
                    ajustes, limpieza, configuración o sustitución
                    de componentes que hayan sido autorizados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>

                <h3>Pruebas de calidad</h3>

                <p>
                    Se comprueba el encendido, estabilidad y funcionamiento
                    de los elementos relacionados con la reparación.
                    También se revisa que no existan nuevos problemas
                    derivados del procedimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>

                <h3>Entrega y recomendaciones</h3>

                <p>
                    Se explica qué trabajo se realizó, cuáles fueron
                    los resultados y qué medidas pueden ayudar
                    a conservar el equipo en buenas condiciones.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         8. HERRAMIENTAS Y EQUIPAMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>HERRAMIENTAS DE TRABAJO</span>

            <h2>Herramientas utilizadas para reparar equipos</h2>

            <p>
                Las herramientas adecuadas permiten realizar revisiones
                con mayor precisión y reducir riesgos durante
                la manipulación de componentes electrónicos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>

                <h3>Destornilladores de precisión</h3>

                <p>
                    Se utilizan para desmontar carcasas, retirar
                    tornillos y acceder a los componentes internos
                    de computadoras de escritorio y portátiles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">ϟ</span>

                <h3>Multímetro digital</h3>

                <p>
                    Permite realizar mediciones eléctricas y comprobar
                    determinados valores en conexiones y circuitos,
                    siguiendo los procedimientos de seguridad adecuados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>

                <h3>Herramientas de diagnóstico</h3>

                <p>
                    Se emplean programas especializados para comprobar
                    el estado de la memoria, almacenamiento,
                    temperaturas y funcionamiento de diferentes componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⛨</span>

                <h3>Protección antiestática</h3>

                <p>
                    Las pulseras, superficies y otros recursos
                    antiestáticos ayudan a reducir el riesgo
                    de descargas que puedan afectar componentes sensibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✧</span>

                <h3>Material de limpieza</h3>

                <p>
                    Se utilizan brochas, paños y productos apropiados
                    para retirar polvo y suciedad de determinadas
                    superficies y componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Medios de recuperación</h3>

                <p>
                    Se pueden utilizar memorias USB de arranque
                    y herramientas de recuperación para solucionar
                    determinados problemas del sistema operativo.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         9. BENEFICIOS DE LA REPARACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>VENTAJAS DEL SERVICIO</span>

            <h2>Beneficios de reparar tu equipo</h2>

            <p>
                Una reparación realizada de acuerdo con el diagnóstico
                puede permitir que una computadora recupere sus funciones
                sin necesidad de sustituir todo el dispositivo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>

                <h3>Recuperación de funciones</h3>

                <p>
                    Permite solucionar problemas que impiden utilizar
                    correctamente determinados componentes o programas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">↗</span>

                <h3>Mejor funcionamiento</h3>

                <p>
                    Corregir errores puede ayudar a recuperar
                    la estabilidad y respuesta de la computadora
                    en las actividades cotidianas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌂</span>

                <h3>Aprovechamiento de componentes</h3>

                <p>
                    Cuando es viable, reparar o sustituir una pieza
                    permite seguir aprovechando el resto del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>

                <h3>Mayor vida útil</h3>

                <p>
                    Solucionar determinadas fallas puede contribuir
                    a prolongar el tiempo de utilización del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏱</span>

                <h3>Menos interrupciones</h3>

                <p>
                    Recuperar el funcionamiento del equipo facilita
                    continuar con las actividades escolares,
                    laborales y personales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">♻</span>

                <h3>Menor desperdicio electrónico</h3>

                <p>
                    Cuando una reparación es técnicamente viable,
                    puede evitar desechar un dispositivo completo
                    y contribuir al aprovechamiento responsable
                    de sus componentes.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         10. SEGURIDAD Y PROTECCIÓN DE DATOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>SEGURIDAD INFORMÁTICA</span>

            <h2>Protección de información durante la reparación</h2>

            <p>
                La información almacenada en una computadora puede
                incluir documentos personales, fotografías,
                proyectos escolares, archivos laborales y otros datos
                importantes para el usuario.
            </p>

            <p>
                Por este motivo, antes de realizar procedimientos
                que puedan modificar el almacenamiento o el sistema
                operativo, es importante considerar medidas
                para proteger los archivos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Respaldos de información</h3>

                <p>
                    Se recomienda realizar copias de seguridad
                    antes de efectuar procedimientos que puedan
                    afectar los archivos guardados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Privacidad del usuario</h3>

                <p>
                    La información personal debe manejarse
                    responsablemente y limitarse a lo necesario
                    para realizar el trabajo autorizado.
                </p>
            </article>

            <article class="psj-card">
                <h3>Autorización de procedimientos</h3>

                <p>
                    Antes de realizar cambios importantes,
                    se deben explicar los procedimientos
                    y solicitar la autorización correspondiente.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         11. RECOMENDACIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDADO Y PREVENCIÓN</span>

            <h2>¿Cómo evitar futuras reparaciones?</h2>

            <p>
                Aunque algunos problemas son inevitables,
                existen hábitos que ayudan a conservar
                una computadora en mejores condiciones.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Mantén limpio tu equipo</h3>

                <p>
                    Evita la acumulación excesiva de polvo,
                    especialmente en ventiladores y entradas
                    de aire. Utiliza métodos de limpieza adecuados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Utiliza protección eléctrica</h3>

                <p>
                    Considera utilizar un regulador o sistema
                    de alimentación ininterrumpida compatible
                    con las características de tu computadora.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita golpes y caídas</h3>

                <p>
                    Manipula cuidadosamente los dispositivos,
                    especialmente las laptops y unidades
                    de almacenamiento externas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Actualiza tus programas</h3>

                <p>
                    Mantén el sistema operativo, controladores
                    y aplicaciones actualizados desde fuentes
                    confiables.
                </p>
            </article>

            <article class="psj-card">
                <h3>Instala protección informática</h3>

                <p>
                    Utiliza herramientas de seguridad confiables
                    y evita abrir archivos o enlaces sospechosos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Solicita revisiones periódicas</h3>

                <p>
                    Una revisión preventiva permite identificar
                    señales de desgaste y posibles problemas
                    antes de que provoquen una falla mayor.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         12. PREGUNTAS FRECUENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RESOLVEMOS TUS DUDAS</span>

            <h2>Preguntas frecuentes sobre reparación de equipos</h2>

            <p>
                Conoce algunas respuestas a las dudas más comunes
                antes de solicitar una reparación.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Todas las computadoras se pueden reparar?</h3>

                <p>
                    No siempre. La posibilidad de reparación depende
                    del tipo de daño, el estado del dispositivo,
                    la disponibilidad de componentes y la viabilidad
                    técnica y económica del procedimiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Es necesario cambiar las piezas dañadas?</h3>

                <p>
                    Depende del diagnóstico. Algunas fallas pueden
                    solucionarse mediante ajustes o correcciones,
                    mientras que otras requieren sustituir
                    el componente defectuoso.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda una reparación?</h3>

                <p>
                    El tiempo depende de la complejidad del problema,
                    las pruebas necesarias y la disponibilidad
                    de las piezas que puedan requerirse.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo conservar mis archivos?</h3>

                <p>
                    En muchos casos los archivos pueden conservarse,
                    pero depende del estado del almacenamiento
                    y del procedimiento requerido. Siempre es
                    recomendable realizar respaldos.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Qué pasa si mi computadora no enciende?</h3>

                <p>
                    Se debe realizar una revisión de alimentación,
                    conexiones y componentes relacionados con
                    el arranque para identificar la causa.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Qué garantía tiene una reparación?</h3>

                <p>
                    Las condiciones de garantía dependen del trabajo
                    realizado, los componentes utilizados y las
                    políticas del servicio. Es importante consultar
                    los términos antes de autorizar la reparación.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         13. LLAMADO FINAL
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>¿Tu computadora necesita una reparación?</h2>

        <p>
            En PSJPROS queremos ayudarte a recuperar el funcionamiento
            de tu equipo. Describe los síntomas que presenta,
            solicita una revisión y conoce las posibles alternativas
            para solucionar el problema.
        </p>

        <p>
            Nuestro objetivo es ofrecer información clara,
            atención responsable y procedimientos técnicos
            adecuados para cada dispositivo.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar reparación de equipo
        </a>

    </section>

</div>

@endsection

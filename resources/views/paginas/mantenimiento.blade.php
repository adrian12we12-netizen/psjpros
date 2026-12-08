
@extends('layouts.app')

@section('title', 'Mantenimiento correctivo')

@section('content')
<div class="psj-pagina-extra">

    {{-- ENCABEZADO PRINCIPAL --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h1>Mantenimiento correctivo</h1>

        <p class="psj-extra-subtitulo">
            Recupera el funcionamiento, rendimiento y estabilidad de tu computadora.
        </p>

        <p>
            El mantenimiento correctivo consiste en identificar, diagnosticar y
            solucionar problemas que afectan el funcionamiento de una computadora.
            Su finalidad es encontrar el origen de cada falla y aplicar una solución
            técnica adecuada para recuperar la funcionalidad del equipo.
        </p>

        <p>
            Las fallas pueden presentarse en los componentes físicos, el sistema
            operativo, los programas instalados o los dispositivos conectados.
            Una intervención adecuada permite conocer qué está sucediendo y
            determinar si es necesario reparar, configurar o sustituir algún elemento.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>
    </header>

    {{-- ¿QUÉ ES EL MANTENIMIENTO CORRECTIVO? --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>INFORMACIÓN GENERAL</span>
            <h2>¿Qué es el mantenimiento correctivo?</h2>

            <p>
                Es un conjunto de procedimientos técnicos que se realizan cuando
                una computadora presenta una falla física o de software. A diferencia
                del mantenimiento preventivo, este servicio se enfoca en corregir
                problemas que ya están afectando al equipo.
            </p>

            <p>
                Puede incluir desde la corrección de errores de configuración hasta
                la reparación o sustitución de componentes. El procedimiento depende
                de la naturaleza del problema, las condiciones del dispositivo y
                los resultados del diagnóstico.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⌕</span>
                <h3>Diagnóstico del problema</h3>
                <p>
                    Revisamos los componentes y el funcionamiento del sistema para
                    localizar el origen de la falla, recopilar síntomas y determinar
                    qué solución necesita el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Reparación del equipo</h3>
                <p>
                    Aplicamos procedimientos técnicos para corregir errores,
                    reparar componentes dañados, realizar configuraciones o
                    sustituir piezas cuando sea necesario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Pruebas de funcionamiento</h3>
                <p>
                    Comprobamos que el equipo funcione correctamente después
                    de la reparación y verificamos que la falla identificada
                    haya sido solucionada.
                </p>
            </article>

        </div>
    </section>

    {{-- DIFERENCIA ENTRE MANTENIMIENTO PREVENTIVO Y CORRECTIVO --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONCEPTOS IMPORTANTES</span>
            <h2>¿En qué se diferencia del mantenimiento preventivo?</h2>

            <p>
                Ambos tipos de mantenimiento son importantes para conservar
                una computadora en buenas condiciones, pero tienen objetivos
                diferentes.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Mantenimiento preventivo</h3>
                <p>
                    Se realiza para reducir la posibilidad de que aparezcan
                    problemas. Incluye limpieza, revisiones periódicas,
                    actualizaciones y comprobaciones generales.
                </p>
                <p>
                    Su objetivo principal es prevenir fallas antes de que
                    afecten el funcionamiento del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Mantenimiento correctivo</h3>
                <p>
                    Se realiza cuando ya existe un problema que necesita
                    atención. Incluye diagnóstico, reparación, configuración
                    y sustitución de componentes cuando corresponde.
                </p>
                <p>
                    Su objetivo es recuperar el funcionamiento del dispositivo
                    y solucionar la falla detectada.
                </p>
            </article>

        </div>
    </section>

    {{-- FALLAS MÁS COMUNES --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROBLEMAS FRECUENTES</span>
            <h2>¿Qué problemas podemos corregir?</h2>

            <p>
                Una computadora puede presentar diferentes fallas debido al
                desgaste de sus componentes, errores del sistema, configuraciones
                incorrectas, problemas eléctricos o daños físicos.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Problemas de encendido</h3>
                <p>
                    Equipos que no encienden, se apagan inesperadamente o presentan
                    dificultades durante el arranque. Se pueden revisar la fuente
                    de alimentación, batería, cargador, conexiones y otros elementos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌁</span>
                <h3>Lentitud del sistema</h3>
                <p>
                    Computadoras que tardan demasiado en iniciar, abrir programas
                    o ejecutar tareas cotidianas. Se revisan los recursos utilizados,
                    el almacenamiento y los procesos activos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Errores de software</h3>
                <p>
                    Fallos del sistema operativo, programas que dejan de responder,
                    errores de configuración, controladores defectuosos y problemas
                    de compatibilidad entre aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>
                <h3>Fallas de hardware</h3>
                <p>
                    Problemas relacionados con memoria RAM, discos de almacenamiento,
                    ventiladores, fuentes de alimentación, tarjetas gráficas y
                    otros componentes internos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>
                <h3>Problemas de temperatura</h3>
                <p>
                    Sobrecalentamiento, ventiladores que no funcionan correctamente,
                    acumulación de polvo y apagados provocados por temperaturas
                    elevadas durante el uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>
                <h3>Problemas de periféricos</h3>
                <p>
                    Fallas en teclados, pantallas, mouse, puertos USB, bocinas,
                    cámaras y otros dispositivos conectados a la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Problemas de conectividad</h3>
                <p>
                    Dificultades para conectarse a internet, desconexiones frecuentes,
                    errores de configuración de red y fallas en adaptadores
                    inalámbricos o conexiones físicas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Problemas de energía</h3>
                <p>
                    Baterías que no conservan la carga, cargadores que no funcionan,
                    conexiones de alimentación dañadas y problemas relacionados
                    con el suministro eléctrico.
                </p>
            </article>

        </div>
    </section>

    {{-- REPARACIÓN DE HARDWARE --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>COMPONENTES FÍSICOS</span>
            <h2>Corrección de fallas de hardware</h2>

            <p>
                El hardware está formado por todas las piezas físicas de una
                computadora. Cuando alguno de estos componentes presenta daños,
                el funcionamiento general puede verse afectado.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Memoria RAM</h3>
                <p>
                    Se revisan errores de memoria, módulos mal instalados,
                    incompatibilidades y problemas que pueden provocar bloqueos,
                    reinicios o dificultades al ejecutar programas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Discos duros y SSD</h3>
                <p>
                    Se comprueba el estado del almacenamiento, errores de lectura,
                    reconocimiento de unidades y problemas que afectan el arranque
                    o la apertura de archivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Fuente de alimentación</h3>
                <p>
                    Se revisan problemas relacionados con el suministro eléctrico,
                    conexiones y funcionamiento de la fuente. Una alimentación
                    inestable puede provocar apagados o impedir el encendido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Tarjeta madre</h3>
                <p>
                    Se inspeccionan conexiones, puertos, ranuras y señales de
                    posibles daños. La tarjeta madre permite la comunicación
                    entre los componentes principales del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Tarjeta gráfica</h3>
                <p>
                    Se investigan problemas de imagen, artefactos visuales,
                    errores de controladores, temperaturas elevadas y fallas
                    durante aplicaciones que utilizan gráficos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">❄️</span>
                <h3>Sistema de refrigeración</h3>
                <p>
                    Se revisan ventiladores, disipadores y circulación del aire.
                    También se identifican ruidos anormales y posibles problemas
                    que provoquen temperaturas excesivas.
                </p>
            </article>

        </div>
    </section>

    {{-- CORRECCIÓN DE SOFTWARE --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>SISTEMA Y APLICACIONES</span>
            <h2>Solución de problemas de software</h2>

            <p>
                No todas las fallas se deben a componentes físicos. En muchas
                ocasiones, el origen se encuentra en el sistema operativo,
                los controladores, las aplicaciones o las configuraciones.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Sistema operativo</h3>
                <p>
                    Se revisan errores de inicio, archivos del sistema dañados,
                    configuraciones incorrectas, actualizaciones problemáticas
                    y fallas que impiden utilizar correctamente la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Programas y aplicaciones</h3>
                <p>
                    Se investigan aplicaciones que no abren, se cierran
                    inesperadamente, presentan errores o dejan de funcionar
                    después de una actualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Controladores</h3>
                <p>
                    Se revisan los controladores de audio, video, red,
                    impresoras y otros dispositivos para corregir problemas
                    de comunicación entre el hardware y el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Errores de seguridad</h3>
                <p>
                    Se evalúan posibles infecciones, configuraciones inseguras,
                    programas sospechosos y otros factores que puedan afectar
                    la integridad del sistema.
                </p>
            </article>

        </div>
    </section>

    {{-- PROCESO DE TRABAJO --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo realizamos el mantenimiento correctivo?</h2>

            <p>
                Seguimos un proceso organizado para atender cada equipo con
                cuidado, claridad y responsabilidad. Cada etapa permite
                comprender mejor el problema y verificar la solución.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Conocemos el problema que presenta la computadora y recopilamos
                    información sobre los síntomas, antecedentes y condiciones
                    en las que ocurre la falla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Realizamos pruebas y revisiones para identificar los componentes,
                    programas o configuraciones que podrían estar provocando
                    el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Propuesta de solución</h3>
                <p>
                    Explicamos la falla detectada, las posibles alternativas
                    de reparación, los materiales necesarios y los trabajos
                    que podrían realizarse.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Autorización del trabajo</h3>
                <p>
                    Antes de comenzar la intervención, se informa al usuario
                    sobre el procedimiento recomendado y se solicita su
                    autorización para realizarlo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Corrección de la falla</h3>
                <p>
                    Una vez autorizada la reparación, realizamos los ajustes,
                    configuraciones, limpieza técnica o sustituciones de
                    componentes necesarios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Verificación del equipo</h3>
                <p>
                    Comprobamos el funcionamiento general, revisamos las tareas
                    relacionadas con la falla y verificamos la estabilidad
                    del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Registro de resultados</h3>
                <p>
                    Se documentan las acciones realizadas, los componentes
                    revisados y las observaciones importantes relacionadas
                    con el estado del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega y recomendaciones</h3>
                <p>
                    Informamos sobre el trabajo realizado y proporcionamos
                    recomendaciones para ayudar a evitar problemas similares
                    y conservar el equipo.
                </p>
            </article>

        </div>
    </section>

    {{-- HERRAMIENTAS UTILIZADAS --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>RECURSOS TÉCNICOS</span>
            <h2>Herramientas para el mantenimiento correctivo</h2>

            <p>
                Para realizar una revisión adecuada pueden utilizarse
                herramientas físicas y programas de diagnóstico.
                La selección depende del tipo de computadora y de la falla.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🪛</span>
                <h3>Herramientas de precisión</h3>
                <p>
                    Destornilladores, pinzas y herramientas adecuadas para
                    abrir gabinetes, retirar componentes y realizar
                    intervenciones físicas con cuidado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Material de limpieza</h3>
                <p>
                    Productos y accesorios apropiados para retirar polvo
                    y suciedad de las superficies y componentes sin
                    provocar daños.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Programas de diagnóstico</h3>
                <p>
                    Herramientas de software que permiten consultar
                    temperaturas, estado de almacenamiento, uso de memoria
                    y comportamiento general del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Instrumentos de medición</h3>
                <p>
                    Equipos como multímetros que pueden ayudar a comprobar
                    valores eléctricos y revisar determinados problemas
                    de alimentación, cuando corresponde.
                </p>
            </article>

        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VENTAJAS DEL SERVICIO</span>
            <h2>Beneficios del mantenimiento correctivo</h2>

            <p>
                Una reparación adecuada permite recuperar la funcionalidad
                del equipo y reducir los inconvenientes ocasionados por
                las fallas técnicas.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Recuperación del funcionamiento</h3>
                <p>
                    Ayuda a que la computadora vuelva a realizar correctamente
                    las actividades para las que fue diseñada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">↗</span>
                <h3>Mejor rendimiento</h3>
                <p>
                    La solución de errores y fallas puede mejorar la estabilidad,
                    velocidad y respuesta del sistema cuando el problema
                    afectaba esos aspectos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌂</span>
                <h3>Mayor vida útil</h3>
                <p>
                    Corregir oportunamente ciertos problemas puede ayudar
                    a evitar daños adicionales en otros componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Conocimiento del estado del equipo</h3>
                <p>
                    El diagnóstico permite conocer qué componentes necesitan
                    atención y qué aspectos deben vigilarse en el futuro.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Protección de información</h3>
                <p>
                    Una evaluación adecuada permite considerar el estado
                    de los archivos y las opciones de respaldo antes
                    de realizar procedimientos que afecten el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Soluciones fundamentadas</h3>
                <p>
                    Un diagnóstico ayuda a evitar cambios innecesarios
                    y permite seleccionar procedimientos relacionados
                    con la causa identificada.
                </p>
            </article>

        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>RECOMENDACIONES</span>
            <h2>¿Cuándo necesitas este servicio?</h2>

            <p>
                Es recomendable solicitar una revisión técnica cuando observes
                alguno de los siguientes síntomas o cambios en el funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Se apaga inesperadamente</h3>
                <p>
                    Si tu computadora se apaga o reinicia sin motivo aparente,
                    podría existir un problema de temperatura, energía,
                    batería o hardware.
                </p>
            </article>

            <article class="psj-card">
                <h3>Presenta errores constantes</h3>
                <p>
                    Si aparecen mensajes de error, bloqueos o pantallas
                    inesperadas, es importante identificar su causa
                    antes de que el problema avance.
                </p>
            </article>

            <article class="psj-card">
                <h3>Dejó de funcionar correctamente</h3>
                <p>
                    Si algunos dispositivos o programas ya no responden
                    como antes, una evaluación técnica puede ayudar
                    a encontrar la solución.
                </p>
            </article>

            <article class="psj-card">
                <h3>Hace ruidos anormales</h3>
                <p>
                    Sonidos mecánicos inusuales, vibraciones o ventiladores
                    demasiado ruidosos pueden indicar que es necesario
                    revisar determinados componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>No reconoce dispositivos</h3>
                <p>
                    Si la computadora no detecta unidades de almacenamiento,
                    memorias USB, impresoras o periféricos, puede existir
                    un problema de conexión o configuración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Presenta problemas de imagen</h3>
                <p>
                    Si aparecen líneas, parpadeos, pantalla negra o
                    interrupciones de video, conviene revisar las conexiones,
                    pantalla y componentes gráficos.
                </p>
            </article>

        </div>
    </section>

    {{-- SEGURIDAD Y PRECAUCIONES --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>TRABAJO RESPONSABLE</span>
            <h2>Precauciones durante una reparación</h2>

            <p>
                La intervención de una computadora requiere cuidado para
                evitar daños adicionales, proteger los datos y conservar
                la integridad de sus componentes.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Desconexión eléctrica</h3>
                <p>
                    Antes de manipular componentes internos, el equipo debe
                    apagarse y desconectarse de la alimentación siguiendo
                    las medidas de seguridad correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧤</span>
                <h3>Protección contra electricidad estática</h3>
                <p>
                    Se deben aplicar medidas para reducir el riesgo de
                    descargas electrostáticas que puedan dañar circuitos
                    y componentes sensibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Privacidad de los archivos</h3>
                <p>
                    La información personal debe manejarse con cuidado.
                    Se deben evitar accesos, copias o modificaciones
                    que no sean necesarios para el trabajo autorizado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📄</span>
                <h3>Autorización de procedimientos</h3>
                <p>
                    Antes de formatear, reinstalar un sistema o sustituir
                    piezas, se debe explicar el procedimiento y obtener
                    la autorización correspondiente.
                </p>
            </article>

        </div>
    </section>

    {{-- INFORMACIÓN IMPORTANTE --}}
    <section class="psj-extra-section psj-extra-destacado">

        <h2>Protege tu información antes de reparar</h2>

        <p>
            Antes de realizar trabajos que puedan afectar el almacenamiento,
            recomendamos respaldar tus documentos, fotografías y archivos
            importantes. Si el equipo no permite hacerlo, podemos evaluar
            las opciones disponibles antes de iniciar la reparación.
        </p>

        <p>
            Si escuchas ruidos mecánicos inusuales en un disco duro, detectas
            olor a quemado, observas humo o notas una batería hinchada,
            deja de utilizar el equipo y solicita una revisión especializada.
            No intentes abrir o manipular componentes eléctricos peligrosos.
        </p>

        <p>
            Ninguna reparación debe realizarse sin explicar previamente
            el problema detectado, los trabajos propuestos y los posibles
            riesgos relacionados con el procedimiento.
        </p>

    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre el mantenimiento correctivo</h2>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Cuándo debo realizarlo?</h3>
                <p>
                    Cuando la computadora presenta una falla que afecta
                    su funcionamiento, como apagados inesperados, errores,
                    lentitud anormal o problemas con sus componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Siempre es necesario cambiar una pieza?</h3>
                <p>
                    No. Algunas fallas se solucionan mediante limpieza,
                    ajustes, configuraciones, actualizaciones o correcciones
                    de software. El diagnóstico determina si se requiere
                    sustituir algún componente.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se pueden recuperar mis archivos?</h3>
                <p>
                    Depende del tipo de daño y del estado del dispositivo
                    de almacenamiento. Primero se debe evaluar la unidad
                    para conocer las posibilidades de recuperación.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda una reparación?</h3>
                <p>
                    El tiempo depende de la complejidad de la falla,
                    la disponibilidad de componentes y las pruebas
                    necesarias para verificar el resultado.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo seguir usando mi equipo si presenta fallas?</h3>
                <p>
                    Depende del problema. Si hay sobrecalentamiento severo,
                    olor a quemado, batería hinchada o ruidos mecánicos
                    preocupantes, es mejor dejar de utilizarlo y solicitar
                    una revisión.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cómo puedo prevenir futuras fallas?</h3>
                <p>
                    Realizando mantenimiento preventivo, manteniendo el
                    sistema actualizado, cuidando la ventilación y
                    respaldando periódicamente la información.
                </p>
            </article>

        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section psj-extra-destacado">

        <h2>Nuestro compromiso con tu equipo</h2>

        <p>
            En PSJPROS consideramos que una reparación debe comenzar
            con un diagnóstico responsable y una explicación clara
            de los problemas encontrados.
        </p>

        <p>
            Buscamos que cada usuario conozca las condiciones de su
            computadora, comprenda las alternativas disponibles y
            pueda tomar decisiones informadas sobre el mantenimiento
            de sus dispositivos.
        </p>

        <p>
            Nuestro enfoque se basa en el cuidado de los componentes,
            la protección de la información y la comprobación del
            funcionamiento después de cada intervención.
        </p>

    </section>

    {{-- LLAMADO A LA ACCIÓN --}}
    <section class="psj-extra-section psj-extra-destacado">

        <h2>¿Tu computadora presenta alguna falla?</h2>

        <p>
            En PSJPROS podemos orientarte para encontrar una solución.
            Cuéntanos qué problema presenta tu equipo, qué síntomas has
            observado y desde cuándo ocurre. Con esa información podremos
            conocer mejor tu situación y orientarte sobre los siguientes pasos.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar servicio
        </a>

    </section>

</div>
@endsection



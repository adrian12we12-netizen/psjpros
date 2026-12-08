
@extends('layouts.app')

@section('title', 'Reparación de laptops')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Reparación de laptops</h1>
        <p class="psj-extra-subtitulo">
            Atención técnica para recuperar el funcionamiento, rendimiento y confiabilidad de tu equipo portátil.
        </p>
        <p>
            Evaluamos problemas de encendido, temperatura, pantalla, teclado,
            batería, almacenamiento, sistema operativo y componentes internos.
            Nuestro objetivo es identificar la causa de cada falla y ofrecer
            una solución adecuada para las características de tu laptop.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SERVICIO TÉCNICO ESPECIALIZADO</span>
            <h2>¿En qué consiste la reparación de laptops?</h2>
            <p>
                Es un proceso de revisión, diagnóstico y solución de problemas
                físicos o de software que afectan el funcionamiento de una
                computadora portátil.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Identificación de fallas</h3>
                <p>
                    Analizamos los síntomas del equipo para determinar si el
                    problema está relacionado con el hardware, el software,
                    la alimentación eléctrica o la configuración del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛠️</span>
                <h3>Solución técnica</h3>
                <p>
                    De acuerdo con el diagnóstico, se determina si es necesario
                    realizar limpieza, ajustes, reparación, sustitución de
                    componentes o mantenimiento del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Verificación final</h3>
                <p>
                    Comprobamos las funciones principales de la laptop después
                    de la intervención para revisar su estabilidad y correcto
                    funcionamiento.
                </p>
            </article>
        </div>
    </section>

    {{-- FALLAS COMUNES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROBLEMAS FRECUENTES</span>
            <h2>Fallas que atendemos en laptops</h2>
            <p>
                Una computadora portátil puede presentar diferentes síntomas
                dependiendo del componente afectado y del uso que recibe.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>No enciende</h3>
                <p>
                    Revisamos el cargador, conector de alimentación, batería,
                    circuito de carga y otros elementos relacionados con el
                    suministro de energía.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Sobrecalentamiento</h3>
                <p>
                    Evaluamos ventiladores, salidas de aire, disipadores y
                    acumulación de polvo. Una temperatura excesiva puede
                    provocar lentitud, apagados inesperados y pérdida de
                    rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Pantalla dañada</h3>
                <p>
                    Identificamos problemas como líneas, parpadeos, manchas,
                    imagen distorsionada, pantalla negra o daños físicos
                    en el panel.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Teclado y touchpad</h3>
                <p>
                    Revisamos teclas que no responden, escritura incorrecta,
                    fallas de conexión y problemas con el panel táctil
                    integrado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Problemas de batería</h3>
                <p>
                    Evaluamos baterías que se descargan rápidamente, no
                    reconocen la carga, presentan poca autonomía o requieren
                    revisión del sistema de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐢</span>
                <h3>Lentitud del sistema</h3>
                <p>
                    Analizamos el consumo de memoria, almacenamiento,
                    aplicaciones de inicio, procesos en segundo plano
                    y posibles problemas del sistema operativo.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPONENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ANÁLISIS DE HARDWARE</span>
            <h2>Componentes que revisamos</h2>
            <p>
                La revisión interna permite identificar daños, conexiones
                deficientes, desgaste y componentes que necesitan atención.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Memoria RAM</h3>
                <p>
                    Comprobamos el reconocimiento de la memoria, su
                    funcionamiento, compatibilidad y posibles errores
                    que provoquen bloqueos o reinicios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Disco duro y SSD</h3>
                <p>
                    Revisamos el estado del almacenamiento, errores de lectura,
                    velocidad, capacidad disponible y funcionamiento de la
                    unidad donde se guardan los archivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Procesador</h3>
                <p>
                    Evaluamos el comportamiento del procesador, temperaturas,
                    rendimiento y posibles limitaciones relacionadas con
                    la refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Conectores y puertos</h3>
                <p>
                    Comprobamos puertos USB, HDMI, audio, alimentación y
                    conexiones internas que pueden presentar desgaste
                    o daños físicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌀</span>
                <h3>Sistema de refrigeración</h3>
                <p>
                    Inspeccionamos ventiladores, disipadores y conductos
                    de ventilación para detectar obstrucciones o problemas
                    que afecten la temperatura.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Alimentación eléctrica</h3>
                <p>
                    Revisamos el cargador, batería y circuito de alimentación
                    para identificar interrupciones o irregularidades
                    en el suministro de energía.
                </p>
            </article>
        </div>
    </section>

    {{-- SOFTWARE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>REVISIÓN DE SOFTWARE</span>
            <h2>Problemas del sistema operativo y programas</h2>
            <p>
                No todas las fallas de una laptop son físicas. Algunas se
                originan en archivos dañados, configuraciones incorrectas
                o aplicaciones que afectan el rendimiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Sistema operativo</h3>
                <p>
                    Revisamos errores de inicio, bloqueos, actualizaciones
                    pendientes, archivos del sistema y configuraciones
                    que impiden utilizar correctamente el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Virus y malware</h3>
                <p>
                    Buscamos programas sospechosos, amenazas informáticas
                    y comportamientos anormales que puedan comprometer
                    el funcionamiento y la seguridad del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Programas y controladores</h3>
                <p>
                    Comprobamos aplicaciones instaladas, controladores
                    de dispositivos y posibles incompatibilidades
                    que generen errores.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE SERVICIO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>TIPOS DE INTERVENCIÓN</span>
            <h2>Servicios de reparación y mantenimiento</h2>
            <p>
                La intervención depende de los resultados del diagnóstico
                y de las condiciones particulares de cada computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza interna</h3>
                <p>
                    Retiramos polvo y suciedad acumulada en las áreas
                    correspondientes, revisando el sistema de ventilación
                    y las condiciones internas del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Sustitución de componentes</h3>
                <p>
                    Evaluamos la posibilidad de reemplazar piezas dañadas
                    o desgastadas, considerando compatibilidad, disponibilidad
                    y características del modelo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Mejora de rendimiento</h3>
                <p>
                    Analizamos opciones como ampliar la memoria RAM,
                    instalar una unidad SSD compatible y optimizar
                    el sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Revisión de pantalla</h3>
                <p>
                    Identificamos fallas del panel, iluminación,
                    conexiones internas y otros elementos relacionados
                    con la visualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Revisión de carga</h3>
                <p>
                    Comprobamos el adaptador de corriente, el conector
                    y los elementos relacionados con la carga de la batería.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Reinstalación del sistema</h3>
                <p>
                    Cuando es necesario, evaluamos la reinstalación
                    del sistema operativo y la configuración de los
                    controladores y programas esenciales.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCEDIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo realizamos una reparación?</h2>
            <p>
                Seguimos un proceso organizado para conocer el problema,
                determinar las acciones necesarias y comprobar los resultados.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Registramos el modelo de la laptop, sus condiciones
                    físicas y los síntomas que describe el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Evaluación inicial</h3>
                <p>
                    Comprobamos el encendido, la pantalla, las conexiones,
                    la alimentación y las funciones básicas disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Realizamos pruebas para identificar la causa probable
                    de la falla y determinar qué componentes o sistemas
                    requieren atención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Propuesta de solución</h3>
                <p>
                    Explicamos el problema detectado, las opciones de
                    reparación y los componentes que podrían necesitarse.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Intervención técnica</h3>
                <p>
                    Con la autorización correspondiente, realizamos
                    las tareas acordadas siguiendo las precauciones
                    necesarias para el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Pruebas de funcionamiento</h3>
                <p>
                    Verificamos las funciones relacionadas con la reparación,
                    revisando estabilidad, temperatura y respuesta general.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Revisión de resultados</h3>
                <p>
                    Informamos las acciones realizadas y cualquier
                    recomendación adicional para conservar el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega del equipo</h3>
                <p>
                    Explicamos el resultado de la intervención y
                    proporcionamos indicaciones de uso y cuidado.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD DE DATOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROTECCIÓN DE INFORMACIÓN</span>
            <h2>Cuidado de tus archivos y datos personales</h2>
            <p>
                La información almacenada en una laptop puede ser tan
                importante como el propio equipo. Por eso, antes de
                realizar una intervención, es importante considerar
                la protección de los archivos del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Respaldo de información</h3>
                <p>
                    Recomendamos respaldar documentos, fotografías,
                    proyectos y archivos importantes antes de realizar
                    procedimientos que puedan afectar el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Privacidad</h3>
                <p>
                    La información personal debe tratarse con
                    responsabilidad y utilizarse únicamente cuando
                    sea necesario para el servicio autorizado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💽</span>
                <h3>Protección del almacenamiento</h3>
                <p>
                    Antes de formatear, reinstalar o sustituir una unidad,
                    es importante revisar si existen archivos que el usuario
                    desea conservar.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDA TU LAPTOP</span>
            <h2>Recomendaciones para prolongar su vida útil</h2>
            <p>
                Los buenos hábitos de uso ayudan a prevenir problemas
                y conservar el rendimiento de una computadora portátil.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌬️</span>
                <h3>Mantén libres las ventilaciones</h3>
                <p>
                    Evita utilizar la laptop sobre camas, cobijas o
                    superficies que bloqueen las entradas y salidas de aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💧</span>
                <h3>Evita líquidos cerca del equipo</h3>
                <p>
                    Los derrames pueden provocar cortocircuitos,
                    corrosión y daños permanentes en los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎒</span>
                <h3>Transporta con cuidado</h3>
                <p>
                    Utiliza una funda protectora y evita golpes,
                    presión sobre la pantalla y movimientos bruscos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Actualiza el sistema</h3>
                <p>
                    Mantén actualizado el sistema operativo y utiliza
                    programas de seguridad confiables.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Utiliza cargadores adecuados</h3>
                <p>
                    Emplea un adaptador compatible con las especificaciones
                    de voltaje, corriente y conexión del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Realiza copias de seguridad</h3>
                <p>
                    Guarda periódicamente tus archivos importantes
                    en una unidad externa o servicio de almacenamiento seguro.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>INFORMACIÓN PARA EL USUARIO</span>
            <h2>Preguntas frecuentes sobre reparación de laptops</h2>
            <p>
                Respuestas a algunas dudas comunes antes de solicitar
                una revisión técnica.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi laptop se apaga sola?</h3>
                <p>
                    Puede deberse a temperaturas elevadas, problemas
                    de alimentación, batería deteriorada, memoria
                    defectuosa o errores del sistema. Es necesario
                    realizar pruebas para identificar la causa.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se puede reparar una laptop lenta?</h3>
                <p>
                    En muchos casos sí. Primero se debe revisar
                    el almacenamiento, la memoria RAM, los programas
                    instalados y el estado general del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Es posible cambiar la pantalla?</h3>
                <p>
                    Depende del modelo, tipo de panel, conectores
                    y disponibilidad de una pieza compatible.
                    Es importante identificar el repuesto correcto.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se pueden conservar mis archivos?</h3>
                <p>
                    En muchos procedimientos es posible conservarlos,
                    pero depende de la falla y del estado del
                    almacenamiento. Se recomienda realizar un respaldo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Cada cuánto debo darle mantenimiento?</h3>
                <p>
                    Depende del ambiente, intensidad de uso y condiciones
                    del equipo. Si presenta temperaturas elevadas,
                    ruido excesivo o acumulación de polvo, conviene
                    solicitar una revisión.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo seguir usando una laptop dañada?</h3>
                <p>
                    Si presenta olor a quemado, batería inflada,
                    líquido derramado, chispas o calentamiento anormal,
                    deja de utilizarla y solicita una revisión técnica.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>Atención enfocada en cada equipo</h2>
            <p>
                Cada laptop tiene características diferentes. Por eso,
                consideramos el modelo, sus componentes, el uso que recibe
                y los síntomas reportados antes de proponer una solución.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Diagnóstico responsable</h3>
                <p>
                    Buscamos identificar el origen del problema antes
                    de recomendar una intervención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Comunicación clara</h3>
                <p>
                    Explicamos las condiciones del equipo y las opciones
                    disponibles para que el usuario pueda tomar una decisión.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Verificación del servicio</h3>
                <p>
                    Revisamos las funciones relacionadas con el trabajo
                    realizado antes de concluir la intervención.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu laptop presenta alguna falla?</h2>
        <p>
            No dejes que un problema pequeño se convierta en una falla mayor.
            Cuéntanos qué sucede, qué modelo de laptop utilizas y desde cuándo
            presenta el problema. En PSJPROS podemos orientarte sobre el
            siguiente paso para revisar tu equipo.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection


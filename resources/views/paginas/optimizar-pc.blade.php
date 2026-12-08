
@extends('layouts.app')

@section('title', 'Optimización de computadora')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Optimización de computadora</h1>
        <p class="psj-extra-subtitulo">
            Mejora la velocidad, estabilidad y rendimiento de tu computadora.
        </p>
        <p>
            En PSJPROS analizamos el funcionamiento de tu equipo para identificar
            procesos innecesarios, programas que consumen recursos, problemas de
            almacenamiento y configuraciones que afectan su desempeño.
            Nuestro objetivo es ayudarte a aprovechar mejor los recursos de tu computadora.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Qué es la optimización de una computadora?</h2>
            <p>
                Es un conjunto de revisiones y ajustes técnicos que permiten mejorar
                el funcionamiento general de un equipo sin comprometer la seguridad
                de sus archivos ni la estabilidad del sistema.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Mayor velocidad</h3>
                <p>
                    Revisamos los procesos que se ejecutan al iniciar el sistema,
                    identificamos aplicaciones innecesarias y ajustamos la
                    configuración para conseguir una respuesta más fluida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Almacenamiento organizado</h3>
                <p>
                    Analizamos el espacio disponible, archivos temporales,
                    aplicaciones instaladas y elementos que pueden ocupar
                    almacenamiento sin aportar utilidad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Configuración eficiente</h3>
                <p>
                    Ajustamos opciones del sistema operativo y aplicaciones
                    para aprovechar mejor la memoria, el procesador y los
                    recursos disponibles.
                </p>
            </article>
        </div>
    </section>

    {{-- PROBLEMAS DE RENDIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>¿Cómo saber si tu computadora necesita optimización?</h2>
            <p>
                Existen diferentes señales que indican que un equipo podría
                estar trabajando por debajo de su capacidad.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🐢</span>
                <h3>Computadora lenta</h3>
                <p>
                    Los programas tardan demasiado en abrir, las ventanas
                    responden lentamente o el sistema se queda pensando
                    al realizar tareas sencillas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏳</span>
                <h3>Inicio demasiado lento</h3>
                <p>
                    El equipo tarda mucho en estar listo después de encenderlo
                    debido a programas que se ejecutan automáticamente
                    y consumen recursos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Uso elevado de recursos</h3>
                <p>
                    La memoria RAM o el procesador presentan un consumo elevado
                    incluso cuando no se están utilizando aplicaciones exigentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💿</span>
                <h3>Poco espacio disponible</h3>
                <p>
                    El almacenamiento está casi lleno y el sistema presenta
                    dificultades para guardar archivos, instalar programas
                    o realizar actualizaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Bloqueos frecuentes</h3>
                <p>
                    Algunas aplicaciones dejan de responder, aparecen
                    interrupciones inesperadas o el equipo presenta
                    dificultades al realizar varias tareas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura elevada</h3>
                <p>
                    El equipo se calienta demasiado y puede reducir
                    automáticamente su rendimiento para proteger
                    sus componentes internos.
                </p>
            </article>
        </div>
    </section>

    {{-- ÁREAS DE OPTIMIZACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ANÁLISIS TÉCNICO</span>
            <h2>Áreas que revisamos durante la optimización</h2>
            <p>
                Cada computadora tiene características diferentes.
                Por eso revisamos sus componentes y configuración antes
                de realizar cualquier ajuste.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Programas de inicio</h3>
                <p>
                    Identificamos aplicaciones que se ejecutan automáticamente
                    al encender el equipo y determinamos cuáles pueden
                    desactivarse sin afectar funciones importantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Memoria RAM</h3>
                <p>
                    Revisamos el consumo de memoria, los procesos activos
                    y las aplicaciones que utilizan demasiados recursos.
                    También evaluamos si la capacidad instalada es suficiente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💽</span>
                <h3>Disco duro o SSD</h3>
                <p>
                    Comprobamos el espacio disponible, el estado de la unidad
                    y su funcionamiento. También evaluamos si una unidad SSD
                    podría representar una mejora para el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Sistema operativo</h3>
                <p>
                    Revisamos actualizaciones, configuraciones, servicios
                    y opciones del sistema que pueden influir en su
                    velocidad, estabilidad y seguridad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Seguridad informática</h3>
                <p>
                    Comprobamos la presencia de software sospechoso,
                    aplicaciones no deseadas y configuraciones que
                    puedan afectar el funcionamiento del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌬️</span>
                <h3>Temperatura y ventilación</h3>
                <p>
                    Revisamos las temperaturas de trabajo y el sistema
                    de refrigeración para detectar posibles problemas
                    de ventilación o acumulación de polvo.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCEDIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo realizamos la optimización?</h2>
            <p>
                Seguimos un procedimiento organizado para identificar
                las causas del bajo rendimiento y aplicar mejoras adecuadas.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Evaluación inicial</h3>
                <p>
                    Escuchamos los problemas que presenta el usuario,
                    identificamos las características del equipo y
                    revisamos su estado general.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Análisis del rendimiento</h3>
                <p>
                    Comprobamos el uso del procesador, memoria RAM,
                    almacenamiento y aplicaciones que se encuentran
                    ejecutándose.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Revisión de programas</h3>
                <p>
                    Identificamos software innecesario, aplicaciones
                    duplicadas y programas que pueden afectar el
                    inicio o funcionamiento del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Limpieza de archivos</h3>
                <p>
                    Revisamos archivos temporales y elementos que pueden
                    eliminarse de forma segura, evitando borrar documentos
                    personales o información importante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Ajustes del sistema</h3>
                <p>
                    Configuramos opciones de inicio, aplicaciones y
                    recursos para mejorar la experiencia de uso,
                    respetando las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Actualización y seguridad</h3>
                <p>
                    Verificamos las actualizaciones necesarias y
                    revisamos que el sistema cuente con medidas
                    básicas de protección.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Pruebas de funcionamiento</h3>
                <p>
                    Comprobamos el inicio, la apertura de aplicaciones
                    y la respuesta general del equipo después de
                    realizar los ajustes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega y recomendaciones</h3>
                <p>
                    Explicamos las acciones realizadas y compartimos
                    recomendaciones para conservar un buen rendimiento
                    durante más tiempo.
                </p>
            </article>
        </div>
    </section>

    {{-- HERRAMIENTAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>HERRAMIENTAS DE TRABAJO</span>
            <h2>Herramientas utilizadas para el análisis</h2>
            <p>
                Utilizamos herramientas de diagnóstico y administración
                que permiten conocer el estado del sistema y sus componentes.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📈</span>
                <h3>Administrador de tareas</h3>
                <p>
                    Permite observar los procesos activos y el consumo
                    de CPU, memoria, disco y otros recursos del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Herramientas de diagnóstico</h3>
                <p>
                    Ayudan a identificar errores, revisar el estado
                    del almacenamiento y analizar el comportamiento
                    general del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Monitoreo de temperatura</h3>
                <p>
                    Permite revisar las temperaturas de componentes
                    compatibles y detectar posibles problemas
                    de refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Herramientas de seguridad</h3>
                <p>
                    Se utilizan para analizar amenazas, revisar
                    aplicaciones sospechosas y mejorar la protección
                    del sistema.
                </p>
            </article>
        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>VENTAJAS DEL SERVICIO</span>
            <h2>Beneficios de mantener tu computadora optimizada</h2>
            <p>
                Una computadora bien configurada puede ofrecer una experiencia
                de uso más cómoda, estable y eficiente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Mejor respuesta</h3>
                <p>
                    Puedes realizar tareas cotidianas con mayor fluidez
                    cuando se identifican y corrigen los factores
                    que afectan el rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📚</span>
                <h3>Mayor productividad</h3>
                <p>
                    Reduce interrupciones durante actividades escolares,
                    laborales, administrativas y de entretenimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Mejor aprovechamiento</h3>
                <p>
                    Permite utilizar de manera más eficiente los recursos
                    disponibles y conocer si el equipo requiere
                    alguna actualización de hardware.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔒</span>
                <h3>Mayor control</h3>
                <p>
                    Ayuda a identificar programas desconocidos,
                    configuraciones innecesarias y posibles riesgos
                    de seguridad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Experiencia de uso mejorada</h3>
                <p>
                    Un sistema ordenado y correctamente configurado
                    facilita el uso diario de aplicaciones y herramientas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Información del equipo</h3>
                <p>
                    Conocer el estado de los componentes permite tomar
                    mejores decisiones sobre mantenimiento y futuras
                    actualizaciones.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDA TU COMPUTADORA</span>
            <h2>Recomendaciones para conservar un buen rendimiento</h2>
            <p>
                Los siguientes hábitos ayudan a mantener el sistema
                organizado y reducir problemas de funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Desinstala programas que no utilizas</h3>
                <p>
                    Mantén únicamente las aplicaciones que necesitas
                    y evita instalar software de procedencia desconocida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Mantén espacio disponible</h3>
                <p>
                    Organiza tus documentos, elimina archivos temporales
                    de forma segura y conserva espacio suficiente
                    para el funcionamiento del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Actualiza tus aplicaciones</h3>
                <p>
                    Instala actualizaciones de fuentes confiables
                    para obtener correcciones, mejoras y protección.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Utiliza protección informática</h3>
                <p>
                    Mantén activa una solución de seguridad confiable
                    y evita abrir archivos o enlaces sospechosos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Realiza copias de seguridad</h3>
                <p>
                    Guarda tus documentos importantes en una unidad
                    externa o en un servicio de almacenamiento confiable.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Evita el sobrecalentamiento</h3>
                <p>
                    Mantén libres las salidas de ventilación y evita
                    colocar laptops sobre superficies que bloqueen
                    la circulación del aire.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre optimización</h2>
            <p>
                Conoce las respuestas a algunas de las dudas más comunes
                sobre el rendimiento de una computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿La optimización elimina mis archivos personales?</h3>
                <p>
                    No debería hacerlo. Los ajustes se realizan procurando
                    conservar documentos, fotografías y archivos personales.
                    Antes de cualquier acción que pueda afectar información,
                    se debe revisar y solicitar autorización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Una computadora antigua puede mejorar?</h3>
                <p>
                    En muchos casos sí. Se pueden realizar ajustes de
                    configuración y mantenimiento. Sin embargo, los
                    resultados dependen de sus componentes y de su estado físico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿La optimización sustituye una actualización de hardware?</h3>
                <p>
                    No siempre. Si el equipo tiene poca memoria RAM,
                    un almacenamiento lento o componentes limitados,
                    podría necesitar una actualización física para
                    conseguir mejoras adicionales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Cada cuánto tiempo debo optimizar mi equipo?</h3>
                <p>
                    Depende de la frecuencia de uso, los programas instalados
                    y las condiciones del equipo. Es recomendable revisar
                    su funcionamiento periódicamente y cuando aparezcan
                    problemas de rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se puede optimizar una laptop?</h3>
                <p>
                    Sí. Se pueden revisar sus programas, almacenamiento,
                    memoria, temperatura, ventilación y configuración
                    para mejorar su funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿La optimización garantiza que el equipo sea más rápido?</h3>
                <p>
                    Los resultados dependen de la causa del problema
                    y de las características del equipo. Primero se
                    realiza un diagnóstico para determinar qué mejoras
                    son posibles.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>En PSJPROS trabajamos para mejorar tu experiencia tecnológica</h2>
        <p>
            Nuestro compromiso es ofrecer atención responsable, explicar
            los procedimientos realizados y recomendar soluciones de
            acuerdo con las características de cada computadora.
        </p>
        <p>
            Queremos que aproveches mejor tu equipo, mantengas tu información
            protegida y puedas realizar tus actividades con mayor comodidad.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con PSJPROS</a>
    </section>

    {{-- LLAMADA A LA ACCIÓN --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu computadora está lenta?</h2>
        <p>
            Cuéntanos qué sucede: si tarda en iniciar, se bloquea,
            tiene poco espacio o presenta problemas al ejecutar programas.
            Podemos orientarte sobre el siguiente paso.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection



@extends('layouts.app')

@section('title', 'Diagnóstico técnico')

@section('content')

<div class="psj-pagina-extra">

    {{-- =====================================================
         1. PRESENTACIÓN PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">

        <span class="psj-extra-etiqueta">
            PSJPROS · CENTRO TECNOLÓGICO
        </span>

        <h1>Diagnóstico técnico</h1>

        <p class="psj-extra-subtitulo">
            Conoce el estado de tu computadora antes de repararla.
        </p>

        <p>
            El diagnóstico técnico es un proceso de evaluación que permite
            identificar problemas, analizar el comportamiento de los componentes
            y determinar las posibles causas de una falla informática.
        </p>

        <p>
            En PSJPROS buscamos que cada revisión tenga un propósito claro:
            conocer las condiciones del equipo, detectar posibles errores
            y proporcionar información que permita elegir una solución adecuada.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>

    </header>


    {{-- =====================================================
         2. DEFINICIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONOCE EL SERVICIO</span>

            <h2>¿Qué es un diagnóstico técnico?</h2>

            <p>
                Es un conjunto de revisiones, pruebas y procedimientos
                utilizados para conocer el estado de una computadora.
                Su objetivo es encontrar el origen de los problemas
                y determinar qué acciones pueden ayudar a solucionarlos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⌕</span>
                <h3>Identificación de fallas</h3>
                <p>
                    Se analizan los síntomas que presenta el equipo,
                    como lentitud, bloqueos, errores, apagados inesperados
                    o problemas al iniciar.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Análisis de componentes</h3>
                <p>
                    Se revisa el estado de los elementos físicos
                    y los recursos del sistema para identificar
                    posibles fallas de hardware o software.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Evaluación de soluciones</h3>
                <p>
                    Se analizan las alternativas disponibles
                    y se determina qué procedimiento podría ser
                    el más conveniente según el problema encontrado.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         3. IMPORTANCIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>IMPORTANCIA DEL DIAGNÓSTICO</span>

            <h2>¿Por qué es importante revisar tu computadora?</h2>

            <p>
                Realizar pruebas antes de intervenir un equipo permite
                evitar reparaciones innecesarias y conocer mejor
                las condiciones en las que se encuentra.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Detecta el origen del problema</h3>
                <p>
                    Ayuda a distinguir entre una falla física,
                    un error del sistema operativo, un problema
                    de configuración o una incompatibilidad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Evita gastos innecesarios</h3>
                <p>
                    Permite conocer qué componente o función
                    presenta dificultades antes de considerar
                    la sustitución de piezas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Ayuda a proteger los datos</h3>
                <p>
                    Permite identificar posibles problemas
                    de almacenamiento y considerar medidas
                    para proteger los archivos importantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Facilita la reparación</h3>
                <p>
                    Conocer la causa probable de una falla
                    ayuda a seleccionar los procedimientos
                    técnicos que deben realizarse.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         4. REVISIÓN DE HARDWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>ANÁLISIS FÍSICO</span>

            <h2>Diagnóstico de hardware</h2>

            <p>
                El hardware está formado por las partes físicas
                de la computadora. Su revisión permite detectar
                problemas relacionados con el desgaste,
                las conexiones, las temperaturas y el funcionamiento
                de los componentes.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Procesador</h3>
                <p>
                    Se observa el comportamiento del procesador,
                    sus temperaturas y su respuesta durante
                    diferentes niveles de actividad.
                </p>
                <p>
                    Esto ayuda a identificar posibles problemas
                    de rendimiento o refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Memoria RAM</h3>
                <p>
                    Se comprueba el funcionamiento de la memoria
                    y se buscan posibles errores que puedan provocar
                    bloqueos o reinicios inesperados.
                </p>
                <p>
                    También se revisa que los módulos estén
                    correctamente conectados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▥</span>
                <h3>Disco duro y SSD</h3>
                <p>
                    Se revisa el estado de las unidades de almacenamiento,
                    su capacidad, comportamiento y posibles errores
                    de lectura o escritura.
                </p>
                <p>
                    Es importante detectar señales de deterioro
                    que puedan poner en riesgo los archivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>
                <h3>Tarjeta madre</h3>
                <p>
                    Se inspeccionan las conexiones y condiciones visibles
                    de la tarjeta principal, así como posibles señales
                    de daño físico.
                </p>
                <p>
                    También se revisa el funcionamiento de los puertos
                    y conexiones disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>
                <h3>Sistema de refrigeración</h3>
                <p>
                    Se revisan ventiladores, disipadores y circulación
                    del aire para detectar posibles dificultades
                    relacionadas con la temperatura.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">ϟ</span>
                <h3>Fuente de alimentación</h3>
                <p>
                    Se comprueban las condiciones de alimentación
                    y las conexiones para identificar posibles
                    problemas eléctricos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Tarjeta gráfica</h3>
                <p>
                    Se analiza la salida de video, el comportamiento
                    gráfico y posibles errores relacionados
                    con la tarjeta o sus controladores.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>
                <h3>Periféricos y conexiones</h3>
                <p>
                    Se comprueba el funcionamiento de teclados,
                    mouse, monitores, puertos USB y otros dispositivos
                    conectados a la computadora.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         5. PRUEBAS DE SOFTWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>ANÁLISIS DEL SISTEMA</span>

            <h2>Diagnóstico de software</h2>

            <p>
                El software incluye el sistema operativo, los controladores
                y las aplicaciones instaladas. Una configuración incorrecta,
                archivos dañados o programas incompatibles pueden ocasionar
                problemas durante el uso de la computadora.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Revisión del sistema operativo</h3>
                <p>
                    Se comprueba el inicio del sistema, su estabilidad,
                    los mensajes de error y el funcionamiento
                    de sus principales características.
                </p>
            </article>

            <article class="psj-card">
                <h3>Controladores</h3>
                <p>
                    Se revisa que los controladores permitan
                    la comunicación correcta entre el sistema operativo
                    y los componentes físicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Programas instalados</h3>
                <p>
                    Se identifican aplicaciones que presentan errores,
                    consumen demasiados recursos o generan conflictos
                    con otros programas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Seguridad informática</h3>
                <p>
                    Se buscan indicios de software malicioso,
                    programas sospechosos y configuraciones
                    que puedan comprometer la seguridad del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Actualizaciones</h3>
                <p>
                    Se comprueba el estado de las actualizaciones
                    del sistema y se identifican posibles errores
                    durante su instalación.
                </p>
            </article>

            <article class="psj-card">
                <h3>Configuración general</h3>
                <p>
                    Se revisan los ajustes del sistema, los servicios,
                    los permisos y las opciones que pueden afectar
                    el funcionamiento de la computadora.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         6. PRUEBAS DE RENDIMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RENDIMIENTO DEL EQUIPO</span>

            <h2>¿Cómo evaluamos el rendimiento?</h2>

            <p>
                El rendimiento permite conocer qué tan bien responde
                una computadora al realizar sus actividades.
                Las pruebas ayudan a identificar limitaciones
                y posibles causas de lentitud.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⏱</span>
                <h3>Tiempo de inicio</h3>
                <p>
                    Se observa cuánto tarda el equipo en iniciar
                    y quedar disponible para trabajar.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▥</span>
                <h3>Uso de memoria</h3>
                <p>
                    Se analiza el consumo de memoria RAM
                    y la disponibilidad de recursos durante
                    la ejecución de programas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Actividad del procesador</h3>
                <p>
                    Se observa el uso del procesador para identificar
                    procesos que puedan generar una carga excesiva.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Velocidad de almacenamiento</h3>
                <p>
                    Se revisa la respuesta de la unidad de almacenamiento
                    y su influencia en la apertura de archivos
                    y aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>
                <h3>Temperatura</h3>
                <p>
                    Se comprueba el comportamiento térmico
                    para detectar posibles limitaciones
                    relacionadas con el calentamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌘</span>
                <h3>Estabilidad general</h3>
                <p>
                    Se observa si aparecen bloqueos, cierres
                    inesperados o interrupciones durante
                    las actividades habituales.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         7. FALLAS QUE PODEMOS INVESTIGAR
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>IDENTIFICACIÓN DE PROBLEMAS</span>

            <h2>Problemas comunes que requieren diagnóstico</h2>

            <p>
                Si tu computadora presenta alguno de estos síntomas,
                una evaluación técnica puede ayudar a encontrar
                la causa del inconveniente.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>La computadora no enciende</h3>
                <p>
                    Se revisan las conexiones eléctricas,
                    la fuente de alimentación, la tarjeta madre
                    y otros componentes relacionados con el encendido.
                </p>
            </article>

            <article class="psj-card">
                <h3>El equipo está demasiado lento</h3>
                <p>
                    Se analizan los recursos del sistema,
                    el almacenamiento, los programas activos
                    y posibles problemas de configuración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Se reinicia constantemente</h3>
                <p>
                    Se investigan errores del sistema operativo,
                    temperaturas elevadas, problemas eléctricos
                    y fallas de memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>No reconoce dispositivos</h3>
                <p>
                    Se comprueban los puertos, las conexiones,
                    los controladores y la compatibilidad
                    de los dispositivos externos.
                </p>
            </article>

            <article class="psj-card">
                <h3>No hay conexión a internet</h3>
                <p>
                    Se revisan los adaptadores de red,
                    la configuración de conexión y el funcionamiento
                    de los componentes relacionados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Se escuchan sonidos extraños</h3>
                <p>
                    Se investiga el origen de los ruidos
                    para determinar si provienen de ventiladores,
                    unidades mecánicas u otros componentes.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         8. PROCESO DEL DIAGNÓSTICO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>PROCESO DE EVALUACIÓN</span>

            <h2>¿Cómo realizamos un diagnóstico técnico?</h2>

            <p>
                Seguimos una serie de etapas para conocer las condiciones
                del equipo, analizar los resultados y orientar
                al usuario sobre las posibles soluciones.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Se recopila información sobre la computadora,
                    sus características y los problemas que presenta.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Descripción de los síntomas</h3>
                <p>
                    Se escucha al usuario y se identifican
                    las situaciones en las que aparece la falla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Inspección física</h3>
                <p>
                    Se revisan las condiciones externas,
                    las conexiones y los componentes visibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Pruebas de hardware</h3>
                <p>
                    Se realizan comprobaciones de los componentes
                    que podrían estar relacionados con el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Pruebas de software</h3>
                <p>
                    Se analiza el sistema operativo, los programas,
                    los controladores y las configuraciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Análisis de resultados</h3>
                <p>
                    Se comparan los síntomas y las pruebas
                    para determinar las posibles causas de la falla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Propuesta de solución</h3>
                <p>
                    Se explican las alternativas de reparación
                    o mantenimiento que podrían ser necesarias.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega de resultados</h3>
                <p>
                    Se informa al usuario sobre las condiciones
                    encontradas y los siguientes pasos recomendados.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         9. HERRAMIENTAS DE DIAGNÓSTICO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RECURSOS TECNOLÓGICOS</span>

            <h2>Herramientas utilizadas para evaluar equipos</h2>

            <p>
                Según las características de la computadora,
                pueden utilizarse instrumentos físicos y programas
                especializados para realizar diferentes comprobaciones.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Multímetro digital</h3>
                <p>
                    Permite realizar mediciones eléctricas
                    para comprobar determinados valores
                    en conexiones y circuitos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Software de monitoreo</h3>
                <p>
                    Permite observar información relacionada
                    con temperaturas, frecuencias y comportamiento
                    de diferentes componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Pruebas de memoria</h3>
                <p>
                    Se utilizan herramientas que ayudan
                    a comprobar el funcionamiento de los módulos
                    de memoria RAM.
                </p>
            </article>

            <article class="psj-card">
                <h3>Herramientas de almacenamiento</h3>
                <p>
                    Permiten consultar el estado de discos duros
                    y unidades SSD, así como identificar alertas
                    relacionadas con su funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Herramientas del sistema operativo</h3>
                <p>
                    Se utilizan utilidades integradas para revisar
                    procesos, eventos, servicios y posibles errores
                    del sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>Herramientas de seguridad</h3>
                <p>
                    Permiten analizar archivos, programas
                    y posibles amenazas que puedan afectar
                    el funcionamiento del equipo.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         10. INFORME DE RESULTADOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RESULTADOS DEL ANÁLISIS</span>

            <h2>¿Qué información proporciona el diagnóstico?</h2>

            <p>
                Una vez terminadas las pruebas, los resultados
                permiten explicar las condiciones observadas
                y orientar la toma de decisiones.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Problema identificado</h3>
                <p>
                    Se describen los síntomas observados
                    y las posibles causas encontradas durante
                    la revisión técnica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Componentes revisados</h3>
                <p>
                    Se indican las partes del equipo que fueron
                    evaluadas y los resultados de las pruebas
                    realizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Alternativas de solución</h3>
                <p>
                    Se explican los procedimientos que podrían
                    ayudar a corregir el problema detectado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Recomendaciones</h3>
                <p>
                    Se proporcionan indicaciones para el cuidado
                    del equipo y para reducir la posibilidad
                    de que aparezcan problemas similares.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         11. BENEFICIOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>VENTAJAS DEL SERVICIO</span>

            <h2>Beneficios de realizar un diagnóstico técnico</h2>

            <p>
                Conocer el estado de una computadora permite
                tomar decisiones con mayor información
                antes de realizar cambios o reparaciones.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Mayor claridad</h3>
                <p>
                    El usuario puede conocer qué síntomas presenta
                    el equipo y cuáles son las posibles causas
                    del problema.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejores decisiones</h3>
                <p>
                    La información obtenida permite comparar
                    alternativas antes de autorizar una intervención.
                </p>
            </article>

            <article class="psj-card">
                <h3>Atención más organizada</h3>
                <p>
                    Las pruebas ayudan a orientar el trabajo técnico
                    y a establecer qué aspectos requieren atención.
                </p>
            </article>

            <article class="psj-card">
                <h3>Prevención de riesgos</h3>
                <p>
                    Detectar señales de deterioro puede ayudar
                    a tomar precauciones para proteger componentes
                    y archivos importantes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Orientación especializada</h3>
                <p>
                    Los resultados sirven como base para explicar
                    las posibles soluciones de acuerdo con
                    las condiciones del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Seguimiento del problema</h3>
                <p>
                    La información de la revisión puede servir
                    como referencia para futuras intervenciones
                    y comprobaciones.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         12. SEGURIDAD DE LA INFORMACIÓN
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>Protección de tus archivos y datos personales</h2>

        <p>
            Durante un diagnóstico técnico es importante considerar
            la información almacenada en la computadora. Los documentos,
            fotografías, proyectos y archivos personales deben tratarse
            con responsabilidad.
        </p>

        <p>
            Antes de realizar procedimientos que puedan modificar
            el sistema o las unidades de almacenamiento, es recomendable
            contar con una copia de seguridad de los archivos importantes.
        </p>

        <p>
            En PSJPROS consideramos importante informar al usuario
            sobre los procedimientos que se proponen y solicitar
            su autorización antes de realizar intervenciones.
        </p>

    </section>


    {{-- =====================================================
         13. RECOMENDACIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDADO DE TU COMPUTADORA</span>

            <h2>Recomendaciones después del diagnóstico</h2>

            <p>
                Después de conocer el estado del equipo,
                es importante seguir hábitos que ayuden
                a conservar su funcionamiento.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Realiza copias de seguridad</h3>
                <p>
                    Guarda periódicamente tus archivos importantes
                    en un dispositivo externo o servicio de respaldo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mantén el sistema actualizado</h3>
                <p>
                    Instala actualizaciones de seguridad
                    y utiliza controladores compatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita el sobrecalentamiento</h3>
                <p>
                    Mantén libres las entradas de aire
                    y coloca tu computadora en un espacio ventilado.
                </p>
            </article>

            <article class="psj-card">
                <h3>Utiliza programas confiables</h3>
                <p>
                    Descarga aplicaciones desde sitios oficiales
                    y evita instalar archivos de procedencia desconocida.
                </p>
            </article>

            <article class="psj-card">
                <h3>Observa los cambios de rendimiento</h3>
                <p>
                    Si aparecen lentitud, bloqueos o ruidos extraños,
                    solicita una revisión para conocer su origen.
                </p>
            </article>

            <article class="psj-card">
                <h3>Programa revisiones periódicas</h3>
                <p>
                    El mantenimiento preventivo ayuda a detectar
                    condiciones que podrían ocasionar fallas.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         14. PREGUNTAS FRECUENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RESOLVEMOS TUS DUDAS</span>

            <h2>Preguntas frecuentes sobre el diagnóstico técnico</h2>

            <p>
                Conoce algunas respuestas a las dudas más comunes
                antes de solicitar una evaluación para tu computadora.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Cuándo debo solicitar un diagnóstico?</h3>
                <p>
                    Cuando la computadora presenta lentitud,
                    errores, bloqueos, apagados inesperados
                    o cualquier comportamiento fuera de lo normal.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿El diagnóstico implica reparar el equipo?</h3>
                <p>
                    No necesariamente. Su objetivo principal
                    es evaluar el equipo e identificar problemas.
                    La reparación es un procedimiento adicional
                    que debe revisarse y autorizarse.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se revisan todas las piezas?</h3>
                <p>
                    La revisión depende de los síntomas,
                    las características del equipo y las pruebas
                    que sean necesarias para investigar la falla.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda?</h3>
                <p>
                    Depende de la complejidad del problema,
                    las pruebas necesarias y las condiciones
                    de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Pueden encontrar cualquier falla?</h3>
                <p>
                    Las pruebas ayudan a identificar muchas causas,
                    pero algunos problemas intermitentes o daños
                    especializados pueden requerir evaluaciones adicionales.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Qué sucede después del diagnóstico?</h3>
                <p>
                    Se explican los resultados y las alternativas
                    disponibles. El usuario puede decidir
                    si desea continuar con una reparación.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         15. LLAMADO FINAL
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>¿Necesitas conocer el estado de tu computadora?</h2>

        <p>
            No esperes a que una falla afecte tus actividades.
            Una evaluación técnica puede ayudarte a comprender
            qué sucede con tu equipo y qué alternativas existen.
        </p>

        <p>
            En PSJPROS queremos orientarte con información clara
            para que conozcas las condiciones de tu computadora
            y puedas tomar una decisión sobre los siguientes pasos.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar diagnóstico técnico
        </a>

    </section>

</div>

@endsection


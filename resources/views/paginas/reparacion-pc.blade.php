
@extends('layouts.app')

@section('title', 'Reparación de PC de escritorio')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Reparación de PC de escritorio</h1>
        <p class="psj-extra-subtitulo">
            Diagnóstico, mantenimiento y soluciones técnicas para computadoras de escritorio.
        </p>
        <p>
            En PSJPROS atendemos problemas relacionados con fuentes de poder,
            tarjetas madre, procesadores, memoria RAM, almacenamiento,
            tarjetas gráficas, conexiones y sistemas operativos.
            Nuestro objetivo es identificar el origen de cada falla y
            encontrar una solución adecuada para recuperar el funcionamiento
            y rendimiento de tu computadora.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SERVICIO ESPECIALIZADO</span>
            <h2>¿En qué consiste la reparación de una PC?</h2>
            <p>
                La reparación de una computadora de escritorio comprende
                la inspección de sus componentes, identificación de fallas,
                pruebas técnicas y aplicación de procedimientos para
                solucionar problemas físicos o de software.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Inspección de componentes</h3>
                <p>
                    Revisamos las condiciones físicas de la computadora,
                    conexiones internas, cables, ventiladores, tarjetas
                    y demás elementos que intervienen en su funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧪</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Realizamos comprobaciones para identificar problemas
                    de alimentación, temperatura, memoria, almacenamiento
                    y estabilidad del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛠️</span>
                <h3>Solución de fallas</h3>
                <p>
                    Determinamos las acciones necesarias, que pueden incluir
                    limpieza, ajustes, reparación, configuración o sustitución
                    de componentes compatibles.
                </p>
            </article>
        </div>
    </section>

    {{-- FALLAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROBLEMAS FRECUENTES</span>
            <h2>Fallas comunes en computadoras de escritorio</h2>
            <p>
                Una PC puede presentar síntomas diferentes dependiendo
                del componente afectado, su antigüedad y las condiciones
                de uso.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>La computadora no enciende</h3>
                <p>
                    Revisamos el cable de alimentación, interruptor,
                    fuente de poder, conexiones y posibles fallas
                    en la tarjeta madre que impidan el encendido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>No muestra imagen</h3>
                <p>
                    Comprobamos el monitor, cable de video, tarjeta gráfica,
                    memoria RAM y conexiones para identificar por qué
                    la computadora enciende sin mostrar imagen.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Sobrecalentamiento</h3>
                <p>
                    Evaluamos ventiladores, disipadores, pasta térmica
                    y flujo de aire para detectar temperaturas elevadas
                    que puedan provocar apagados o pérdida de rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐢</span>
                <h3>Rendimiento lento</h3>
                <p>
                    Analizamos el procesador, memoria RAM, almacenamiento,
                    aplicaciones de inicio y procesos que consumen
                    recursos del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Reinicios inesperados</h3>
                <p>
                    Revisamos posibles problemas de energía, temperatura,
                    memoria, controladores y errores del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔊</span>
                <h3>Ruidos anormales</h3>
                <p>
                    Inspeccionamos ventiladores, unidades mecánicas
                    y otros componentes que puedan producir sonidos
                    inusuales durante el funcionamiento.
                </p>
            </article>
        </div>
    </section>

    {{-- FUENTE DE PODER --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ALIMENTACIÓN ELÉCTRICA</span>
            <h2>Revisión de la fuente de poder</h2>
            <p>
                La fuente de poder suministra energía a los diferentes
                componentes de la computadora. Su funcionamiento es
                fundamental para la estabilidad del equipo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Conexiones de alimentación</h3>
                <p>
                    Revisamos los conectores principales de la tarjeta
                    madre, alimentación del procesador y conexiones
                    de tarjetas gráficas y unidades de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Problemas de energía</h3>
                <p>
                    Investigamos síntomas como apagados repentinos,
                    ausencia de encendido, inestabilidad y fallas
                    relacionadas con el suministro eléctrico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Capacidad de alimentación</h3>
                <p>
                    Evaluamos si la fuente cuenta con la capacidad
                    y conexiones adecuadas para los componentes
                    instalados en el equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- TARJETA MADRE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PLACA PRINCIPAL</span>
            <h2>Diagnóstico de tarjeta madre</h2>
            <p>
                La tarjeta madre conecta y permite la comunicación
                entre los componentes principales de una computadora.
                Una falla en ella puede afectar diferentes funciones.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Inspección física</h3>
                <p>
                    Revisamos conectores, ranuras, puertos, componentes
                    visibles y posibles señales de daño físico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧩</span>
                <h3>Ranuras y conexiones</h3>
                <p>
                    Comprobamos las ranuras de memoria, conexiones
                    de almacenamiento, puertos de expansión y
                    conectores internos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💡</span>
                <h3>Señales de diagnóstico</h3>
                <p>
                    Cuando están disponibles, analizamos indicadores
                    luminosos, códigos de error y señales de diagnóstico
                    para orientar la identificación de fallas.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESADOR --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESAMIENTO</span>
            <h2>Revisión del procesador</h2>
            <p>
                El procesador ejecuta instrucciones y realiza operaciones
                necesarias para el funcionamiento de los programas.
                Su estado y temperatura influyen en el rendimiento general.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Comportamiento del CPU</h3>
                <p>
                    Analizamos su uso, frecuencia y respuesta durante
                    diferentes tareas para identificar comportamientos
                    anormales o limitaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura del procesador</h3>
                <p>
                    Revisamos las temperaturas y el funcionamiento
                    del sistema de refrigeración para prevenir
                    problemas relacionados con el calor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Compatibilidad</h3>
                <p>
                    Comprobamos socket, chipset y especificaciones
                    de la tarjeta madre cuando se considera sustituir
                    o actualizar el procesador.
                </p>
            </article>
        </div>
    </section>

    {{-- MEMORIA RAM --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>MEMORIA DEL SISTEMA</span>
            <h2>Revisión y reparación de problemas de memoria RAM</h2>
            <p>
                La memoria RAM permite que el sistema acceda rápidamente
                a los datos que utilizan los programas. Los errores
                de memoria pueden provocar bloqueos e inestabilidad.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Reconocimiento de memoria</h3>
                <p>
                    Comprobamos si el sistema y la BIOS reconocen
                    correctamente la capacidad instalada y cada módulo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧪</span>
                <h3>Pruebas de estabilidad</h3>
                <p>
                    Podemos utilizar herramientas de diagnóstico
                    para detectar errores que afecten la estabilidad
                    y el funcionamiento de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Ampliación de RAM</h3>
                <p>
                    Evaluamos la compatibilidad de nuevos módulos,
                    capacidad máxima, generación y frecuencia
                    admitida por la tarjeta madre.
                </p>
            </article>
        </div>
    </section>

    {{-- ALMACENAMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>UNIDADES DE ALMACENAMIENTO</span>
            <h2>Diagnóstico de discos duros y unidades SSD</h2>
            <p>
                El almacenamiento conserva el sistema operativo,
                los programas y los archivos personales. Su estado
                es importante para la velocidad y confiabilidad
                de la computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💽</span>
                <h3>Discos duros HDD</h3>
                <p>
                    Revisamos el estado de la unidad, posibles errores
                    de lectura, sectores defectuosos, ruidos anormales
                    y condiciones generales de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Unidades SSD</h3>
                <p>
                    Comprobamos la salud, capacidad, interfaz,
                    velocidad y funcionamiento de las unidades
                    de estado sólido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Protección de archivos</h3>
                <p>
                    Recomendamos respaldar documentos y archivos
                    importantes antes de realizar procedimientos
                    que puedan modificar el almacenamiento.
                </p>
            </article>
        </div>
    </section>

    {{-- TARJETA GRÁFICA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESAMIENTO GRÁFICO</span>
            <h2>Revisión de tarjetas gráficas</h2>
            <p>
                La tarjeta gráfica procesa imágenes y contenido visual.
                Es especialmente importante en videojuegos, diseño,
                edición y aplicaciones que utilizan aceleración gráfica.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Problemas de imagen</h3>
                <p>
                    Revisamos ausencia de señal, artefactos visuales,
                    parpadeos, errores gráficos y problemas
                    de conexión con el monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura de la GPU</h3>
                <p>
                    Comprobamos el comportamiento térmico,
                    ventiladores y condiciones de refrigeración
                    de la tarjeta gráfica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Conexiones y energía</h3>
                <p>
                    Inspeccionamos la instalación física, ranura
                    de expansión y conectores de alimentación
                    cuando el modelo los requiere.
                </p>
            </article>
        </div>
    </section>

    {{-- REFRIGERACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>TEMPERATURA Y VENTILACIÓN</span>
            <h2>Sistema de refrigeración y limpieza interna</h2>
            <p>
                Una ventilación adecuada ayuda a mantener temperaturas
                apropiadas y evita que el calor afecte el rendimiento
                de los componentes.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌀</span>
                <h3>Ventiladores</h3>
                <p>
                    Revisamos su funcionamiento, conexiones,
                    acumulación de polvo y posibles ruidos
                    que indiquen desgaste.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">❄️</span>
                <h3>Disipadores</h3>
                <p>
                    Inspeccionamos los disipadores y su correcta
                    instalación para favorecer la transferencia
                    de calor de los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza interna</h3>
                <p>
                    Retiramos polvo acumulado utilizando procedimientos
                    y materiales apropiados para evitar daños
                    en los componentes electrónicos.
                </p>
            </article>
        </div>
    </section>

    {{-- SOFTWARE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SISTEMA OPERATIVO</span>
            <h2>Reparación de problemas de software</h2>
            <p>
                Algunas fallas se originan en configuraciones,
                controladores, aplicaciones o archivos del sistema,
                por lo que también es importante revisar el software.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Errores de inicio</h3>
                <p>
                    Investigamos problemas que impiden iniciar
                    el sistema operativo o acceder correctamente
                    al escritorio.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Controladores</h3>
                <p>
                    Revisamos los controladores de audio,
                    video, red y otros dispositivos para
                    solucionar incompatibilidades.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Virus y amenazas</h3>
                <p>
                    Analizamos posibles infecciones, aplicaciones
                    sospechosas y configuraciones que puedan
                    comprometer el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Actualizaciones</h3>
                <p>
                    Comprobamos actualizaciones disponibles
                    y posibles errores derivados de instalaciones
                    o configuraciones incorrectas.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCEDIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESO DE REPARACIÓN</span>
            <h2>¿Cómo realizamos el servicio técnico?</h2>
            <p>
                Seguimos un procedimiento organizado para conocer
                las condiciones de la computadora y determinar
                las acciones necesarias.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Registramos las características de la PC,
                    sus condiciones físicas y los problemas
                    reportados por el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Inspección inicial</h3>
                <p>
                    Revisamos conexiones, cables, periféricos,
                    ventilación y señales visibles de daño.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Realizamos pruebas para identificar
                    el componente o sistema relacionado
                    con el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Propuesta de reparación</h3>
                <p>
                    Explicamos los resultados, las alternativas
                    disponibles y los componentes que podrían
                    necesitar atención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Intervención autorizada</h3>
                <p>
                    Realizamos las tareas acordadas siguiendo
                    las medidas de seguridad correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Pruebas funcionales</h3>
                <p>
                    Comprobamos el encendido, estabilidad,
                    temperatura y funciones relacionadas
                    con la reparación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Revisión de resultados</h3>
                <p>
                    Informamos las acciones realizadas
                    y las recomendaciones para conservar
                    el equipo en buenas condiciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Entrega de la computadora</h3>
                <p>
                    Explicamos el resultado de la intervención
                    y orientamos sobre el cuidado y uso
                    adecuado del equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- HERRAMIENTAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RECURSOS TÉCNICOS</span>
            <h2>Herramientas utilizadas en el diagnóstico</h2>
            <p>
                Las herramientas permiten realizar inspecciones,
                comprobaciones y procedimientos adecuados
                para cada tipo de componente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🪛</span>
                <h3>Herramientas de precisión</h3>
                <p>
                    Destornilladores y accesorios para desmontar,
                    instalar y revisar componentes de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Multímetro</h3>
                <p>
                    Instrumento utilizado para realizar mediciones
                    eléctricas cuando el diagnóstico lo requiere
                    y bajo las precauciones correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Software de monitoreo</h3>
                <p>
                    Aplicaciones que permiten consultar temperaturas,
                    uso de recursos, características del hardware
                    y estado de algunos componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧤</span>
                <h3>Material de protección</h3>
                <p>
                    Elementos de protección y control de electricidad
                    estática para reducir riesgos durante
                    la manipulación de componentes.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD DE INFORMACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROTECCIÓN DE DATOS</span>
            <h2>Cuidado de la información almacenada</h2>
            <p>
                Los archivos personales y laborales pueden ser
                fundamentales para el usuario. Por eso, es importante
                considerar su protección antes de realizar cambios
                en el sistema o almacenamiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Copias de seguridad</h3>
                <p>
                    Recomendamos respaldar documentos, fotografías,
                    proyectos y archivos importantes antes
                    de intervenciones que puedan afectarlos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Privacidad</h3>
                <p>
                    La información del usuario debe manejarse
                    responsablemente y utilizarse únicamente
                    para las actividades autorizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Revisión del almacenamiento</h3>
                <p>
                    Antes de formatear o sustituir una unidad,
                    se debe comprobar si existen archivos
                    que el usuario necesita conservar.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDADO DEL EQUIPO</span>
            <h2>Recomendaciones para evitar futuras fallas</h2>
            <p>
                Los hábitos adecuados de uso y mantenimiento
                ayudan a conservar los componentes y mejorar
                la vida útil de una computadora de escritorio.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌬️</span>
                <h3>Mantén una buena ventilación</h3>
                <p>
                    Coloca el gabinete en un espacio ventilado
                    y evita bloquear las entradas y salidas de aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Realiza limpieza periódica</h3>
                <p>
                    Revisa la acumulación de polvo en filtros,
                    ventiladores y rejillas de ventilación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Protege la alimentación</h3>
                <p>
                    Utiliza conexiones eléctricas adecuadas
                    y considera protección contra variaciones
                    de voltaje según las condiciones de instalación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Mantén actualizado el sistema</h3>
                <p>
                    Instala actualizaciones de seguridad
                    y utiliza controladores compatibles
                    con los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Respalda tus archivos</h3>
                <p>
                    Conserva copias de tus documentos importantes
                    en una unidad externa o servicio confiable.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Atiende los primeros síntomas</h3>
                <p>
                    No ignores ruidos extraños, apagados repentinos,
                    temperaturas elevadas o errores frecuentes.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre reparación de PC</h2>
            <p>
                Información útil para comprender algunas fallas
                y conocer cuándo es conveniente solicitar
                una revisión técnica.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi PC enciende pero no da imagen?</h3>
                <p>
                    Puede existir un problema con la memoria RAM,
                    tarjeta gráfica, monitor, cable de video
                    o tarjeta madre. Se necesitan pruebas
                    para identificar la causa.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se puede reparar una fuente de poder?</h3>
                <p>
                    Primero debe evaluarse su estado. Dependiendo
                    de la falla y las condiciones de seguridad,
                    puede ser más conveniente sustituirla por
                    una unidad compatible y confiable.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi computadora se apaga?</h3>
                <p>
                    Algunas causas posibles son temperaturas elevadas,
                    problemas eléctricos, memoria defectuosa
                    o errores del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo mejorar una PC antigua?</h3>
                <p>
                    En muchos casos se pueden actualizar componentes
                    como memoria RAM o almacenamiento. Primero
                    se debe comprobar la compatibilidad y el estado
                    general del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se pierden mis archivos al reparar la PC?</h3>
                <p>
                    No necesariamente. Sin embargo, algunos
                    procedimientos pueden afectar la información.
                    Es recomendable respaldar los archivos
                    antes de realizar cambios importantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Cuándo debo solicitar mantenimiento?</h3>
                <p>
                    Cuando aparecen temperaturas elevadas,
                    polvo excesivo, ruido anormal, lentitud
                    o problemas frecuentes de funcionamiento.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>Atención técnica enfocada en cada computadora</h2>
            <p>
                Cada equipo tiene características, componentes
                y necesidades diferentes. Por eso, buscamos
                comprender el problema antes de recomendar
                una intervención.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Diagnóstico responsable</h3>
                <p>
                    Analizamos las condiciones del equipo
                    para identificar posibles causas
                    antes de proponer una solución.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Comunicación clara</h3>
                <p>
                    Explicamos las fallas detectadas
                    y las alternativas disponibles
                    de manera comprensible.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Verificación final</h3>
                <p>
                    Comprobamos las funciones relacionadas
                    con el servicio realizado y compartimos
                    recomendaciones de cuidado.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu computadora de escritorio necesita reparación?</h2>
        <p>
            Cuéntanos qué sucede, qué componentes tiene tu equipo
            y cuáles son los síntomas que presenta. En PSJPROS
            podemos orientarte sobre el diagnóstico y el servicio
            que podría necesitar tu computadora.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection

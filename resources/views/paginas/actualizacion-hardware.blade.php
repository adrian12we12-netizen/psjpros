
@extends('layouts.app')

@section('title', 'Actualización de hardware')

@section('content')
<div class="psj-pagina-extra">

    {{-- =====================================================
         1. ENCABEZADO PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h1>Actualización de hardware</h1>

        <p class="psj-extra-subtitulo">
            Dale nueva vida a tu computadora y mejora su capacidad
            para responder a tus necesidades actuales.
        </p>

        <p>
            Analizamos la compatibilidad de los componentes y las
            posibilidades de mejora para ampliar memoria, almacenamiento,
            capacidad gráfica y rendimiento general.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>
    </header>


    {{-- =====================================================
         2. INTRODUCCIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>MEJORA TU EQUIPO</span>
            <h2>¿Qué es una actualización de hardware?</h2>
            <p>
                Es el proceso de mejorar o sustituir determinados componentes
                físicos de una computadora para aumentar sus capacidades,
                solucionar limitaciones y prolongar su vida útil.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Mayor rendimiento</h3>
                <p>
                    La incorporación de componentes adecuados puede mejorar
                    la velocidad de respuesta, reducir los tiempos de carga
                    y facilitar el trabajo con varias aplicaciones.
                </p>
                <p>
                    El resultado depende de la configuración original,
                    el componente actualizado y las tareas que realiza
                    el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">♻</span>
                <h3>Mayor vida útil</h3>
                <p>
                    Actualizar una computadora permite aprovechar los
                    componentes que todavía funcionan correctamente,
                    evitando sustituir todo el equipo cuando solamente
                    necesita una mejora específica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Mejor capacidad</h3>
                <p>
                    Se pueden incorporar más recursos para ejecutar
                    aplicaciones exigentes, almacenar archivos y realizar
                    actividades que anteriormente resultaban limitadas.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         3. MEMORIA RAM
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>MEMORIA DEL SISTEMA</span>
            <h2>Ampliación y actualización de memoria RAM</h2>
            <p>
                La memoria RAM permite que el procesador acceda rápidamente
                a los datos que utilizan el sistema operativo y las
                aplicaciones que están en funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Para qué sirve la RAM?</h3>
                <p>
                    Almacena temporalmente la información necesaria
                    para ejecutar programas, mantener varias ventanas
                    abiertas y realizar diferentes tareas al mismo tiempo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Ampliación de capacidad</h3>
                <p>
                    Se puede aumentar la cantidad de memoria instalada
                    cuando la tarjeta madre y el procesador permiten
                    utilizar módulos adicionales o de mayor capacidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Compatibilidad de módulos</h3>
                <p>
                    Se revisan el tipo de memoria, la generación DDR,
                    la velocidad, la capacidad máxima admitida y
                    las características de los módulos instalados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Configuración de doble canal</h3>
                <p>
                    Algunas plataformas permiten utilizar dos módulos
                    compatibles para aprovechar el funcionamiento
                    de doble canal y mejorar el ancho de banda disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Detección de problemas</h3>
                <p>
                    Se pueden realizar pruebas para identificar errores
                    de memoria, módulos defectuosos o incompatibilidades
                    que ocasionen bloqueos y reinicios.
                </p>
            </article>

            <article class="psj-card">
                <h3>Beneficios de la ampliación</h3>
                <p>
                    Una capacidad adecuada puede facilitar la multitarea,
                    el uso de programas de oficina, navegación con varias
                    pestañas y aplicaciones de edición.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         4. UNIDADES DE ALMACENAMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ALMACENAMIENTO DIGITAL</span>
            <h2>Instalación y actualización de discos SSD y HDD</h2>
            <p>
                El almacenamiento permite guardar el sistema operativo,
                programas, documentos, fotografías, videos y demás
                archivos del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Unidades SSD</h3>
                <p>
                    Las unidades de estado sólido utilizan memoria flash
                    y ofrecen tiempos de acceso reducidos. Son una opción
                    para mejorar la velocidad de arranque y carga de
                    aplicaciones en equipos compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Discos duros HDD</h3>
                <p>
                    Los discos mecánicos permiten disponer de diferentes
                    capacidades de almacenamiento. Pueden ser útiles
                    para conservar grandes cantidades de información.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⇧</span>
                <h3>Ampliación de capacidad</h3>
                <p>
                    Se evalúa la posibilidad de instalar una unidad
                    de mayor capacidad para almacenar archivos,
                    programas y proyectos sin depender de un espacio
                    demasiado limitado.
                </p>
            </article>

            <article class="psj-card">
                <h3>Conexiones SATA</h3>
                <p>
                    Se revisa la disponibilidad de puertos SATA,
                    conexiones de alimentación y espacio físico
                    para instalar unidades compatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Unidades M.2 NVMe</h3>
                <p>
                    Algunas tarjetas madre permiten instalar unidades
                    M.2 que utilizan el protocolo NVMe. Es importante
                    comprobar el formato, la interfaz y las capacidades
                    admitidas por el equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Migración de información</h3>
                <p>
                    Cuando se sustituye una unidad, se puede evaluar
                    la migración del sistema y los archivos para
                    conservar la información, siempre que las condiciones
                    del almacenamiento lo permitan.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         5. TARJETAS GRÁFICAS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROCESAMIENTO GRÁFICO</span>
            <h2>Actualización de tarjetas gráficas</h2>
            <p>
                La tarjeta gráfica procesa y genera las imágenes
                que aparecen en el monitor. Su actualización puede
                ser importante para videojuegos, diseño, modelado
                y edición de contenido multimedia.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Gráficos integrados</h3>
                <p>
                    Algunos procesadores incorporan capacidades gráficas
                    integradas que permiten realizar tareas cotidianas
                    sin necesidad de una tarjeta gráfica independiente.
                </p>
            </article>

            <article class="psj-card">
                <h3>Tarjetas gráficas dedicadas</h3>
                <p>
                    Son componentes independientes que cuentan con
                    recursos propios para procesar gráficos y ejecutar
                    aplicaciones que requieren mayor capacidad visual.
                </p>
            </article>

            <article class="psj-card">
                <h3>Memoria de video</h3>
                <p>
                    Se analiza la cantidad de memoria VRAM necesaria
                    de acuerdo con la resolución, los programas,
                    los proyectos y las actividades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <h3>Compatibilidad física</h3>
                <p>
                    Se comprueba que la tarjeta pueda instalarse
                    en el gabinete y que exista espacio suficiente
                    para sus dimensiones y sistema de refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Alimentación eléctrica</h3>
                <p>
                    Se revisa que la fuente de poder proporcione
                    la potencia necesaria y cuente con los conectores
                    requeridos por el modelo de tarjeta gráfica.
                </p>
            </article>

            <article class="psj-card">
                <h3>Controladores gráficos</h3>
                <p>
                    Después de una actualización se comprueba
                    la instalación de controladores adecuados
                    para permitir el funcionamiento correcto
                    del componente.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         6. PROCESADOR Y TARJETA MADRE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>COMPONENTES PRINCIPALES</span>
            <h2>Actualización de procesador y tarjeta madre</h2>
            <p>
                Estos componentes determinan buena parte de las
                capacidades y posibilidades de expansión de una computadora.
                Por ello, cualquier cambio requiere una revisión cuidadosa.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Procesador (CPU)</h3>
                <p>
                    Se evalúa la posibilidad de instalar un procesador
                    con mayor capacidad de procesamiento, considerando
                    las necesidades de trabajo y las características
                    de la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>Socket compatible</h3>
                <p>
                    El procesador debe ser compatible con el socket
                    de la tarjeta madre. También se revisan las listas
                    de procesadores admitidos por el fabricante.
                </p>
            </article>

            <article class="psj-card">
                <h3>Chipset y características</h3>
                <p>
                    Se comprueba el chipset, las funciones disponibles,
                    las posibilidades de expansión y las limitaciones
                    de la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <h3>BIOS y firmware</h3>
                <p>
                    Algunos procesadores requieren una versión específica
                    de BIOS. Se comprueba la compatibilidad antes
                    de realizar cualquier sustitución.
                </p>
            </article>

            <article class="psj-card">
                <h3>Refrigeración del procesador</h3>
                <p>
                    Una actualización puede requerir revisar el disipador,
                    el ventilador, el sistema de refrigeración y
                    la capacidad térmica disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Expansión de la plataforma</h3>
                <p>
                    Si la tarjeta madre limita las mejoras necesarias,
                    se puede evaluar un cambio de plataforma,
                    considerando memoria, procesador y almacenamiento.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         7. FUENTE DE PODER Y REFRIGERACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ESTABILIDAD DEL SISTEMA</span>
            <h2>Fuente de poder y refrigeración</h2>
            <p>
                Una actualización debe considerar la alimentación
                eléctrica y la temperatura de los componentes.
                Ambos factores son importantes para mantener
                un funcionamiento estable.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Fuente de alimentación</h3>
                <p>
                    Se revisa la potencia disponible, la calidad
                    de la fuente, sus conectores y la capacidad
                    para alimentar los componentes nuevos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Ventiladores adicionales</h3>
                <p>
                    Se puede evaluar la incorporación de ventiladores
                    para mejorar la circulación del aire dentro
                    del gabinete.
                </p>
            </article>

            <article class="psj-card">
                <h3>Disipadores térmicos</h3>
                <p>
                    Se comprueba que los disipadores sean adecuados
                    para los componentes instalados y que exista
                    una correcta transferencia de calor.
                </p>
            </article>

            <article class="psj-card">
                <h3>Flujo de aire</h3>
                <p>
                    Se analiza la entrada y salida de aire para
                    evitar acumulaciones de calor y mejorar
                    las condiciones de refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Temperaturas de funcionamiento</h3>
                <p>
                    Se pueden utilizar herramientas de monitoreo
                    para comprobar el comportamiento térmico
                    durante diferentes actividades.
                </p>
            </article>

            <article class="psj-card">
                <h3>Conexiones eléctricas</h3>
                <p>
                    Se verifican los conectores de alimentación
                    de la tarjeta madre, procesador, tarjeta gráfica
                    y unidades de almacenamiento.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         8. COMPATIBILIDAD DE COMPONENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ANTES DE ACTUALIZAR</span>
            <h2>¿Cómo comprobamos la compatibilidad?</h2>
            <p>
                No todos los componentes pueden instalarse en cualquier
                computadora. Antes de recomendar una actualización
                se deben comprobar las características de cada equipo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Modelo de tarjeta madre</h3>
                <p>
                    Se identifica el fabricante, modelo, chipset,
                    socket, ranuras y características de expansión.
                </p>
            </article>

            <article class="psj-card">
                <h3>Tipo de memoria</h3>
                <p>
                    Se comprueba la generación de RAM, la capacidad
                    máxima y las velocidades compatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Espacio disponible</h3>
                <p>
                    Se revisan las dimensiones del gabinete,
                    las ranuras de expansión y el espacio necesario
                    para instalar nuevos componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Fuente de poder</h3>
                <p>
                    Se verifica que la fuente pueda alimentar
                    correctamente todos los componentes
                    después de la actualización.
                </p>
            </article>

            <article class="psj-card">
                <h3>Conectividad</h3>
                <p>
                    Se revisan los puertos SATA, M.2, PCI Express,
                    USB y otras conexiones necesarias.
                </p>
            </article>

            <article class="psj-card">
                <h3>Requisitos del sistema</h3>
                <p>
                    Se comprueba que los nuevos componentes
                    funcionen con el sistema operativo y
                    los programas que utiliza el usuario.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         9. PROCESO DE ACTUALIZACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROCEDIMIENTO DE TRABAJO</span>
            <h2>¿Cómo realizamos una actualización de hardware?</h2>
            <p>
                Seguimos un proceso organizado para identificar
                las necesidades del equipo y realizar los cambios
                de manera adecuada.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Conocemos las características de la computadora
                    y escuchamos las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Revisión inicial</h3>
                <p>
                    Identificamos los componentes instalados,
                    sus condiciones y las posibles limitaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Análisis de compatibilidad</h3>
                <p>
                    Comprobamos qué componentes pueden instalarse
                    y cuáles son sus requisitos técnicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Propuesta de mejora</h3>
                <p>
                    Explicamos las alternativas disponibles,
                    sus beneficios y las limitaciones de cada opción.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Autorización</h3>
                <p>
                    Antes de realizar el trabajo se confirma
                    el procedimiento y los componentes que se utilizarán.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Instalación</h3>
                <p>
                    Se realiza el montaje o sustitución de los
                    componentes con las precauciones correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Configuración</h3>
                <p>
                    Se comprueba el reconocimiento del hardware
                    y se realizan los ajustes necesarios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas finales</h3>
                <p>
                    Se verifica el funcionamiento de los componentes
                    y la estabilidad general del equipo.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         10. BENEFICIOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VENTAJAS DE ACTUALIZAR</span>
            <h2>Beneficios de mejorar tu computadora</h2>
            <p>
                Una actualización bien seleccionada puede ayudar
                a que el equipo responda mejor a las actividades
                diarias y a las necesidades futuras.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Mayor velocidad de respuesta</h3>
                <p>
                    Dependiendo del componente actualizado,
                    se pueden reducir tiempos de espera y mejorar
                    la experiencia de uso.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejor multitarea</h3>
                <p>
                    Una capacidad de memoria adecuada facilita
                    el uso simultáneo de diferentes aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <h3>Más espacio disponible</h3>
                <p>
                    Una unidad de almacenamiento de mayor capacidad
                    permite guardar más documentos, fotografías,
                    videos y programas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejor experiencia gráfica</h3>
                <p>
                    Una tarjeta gráfica compatible puede mejorar
                    el desempeño en videojuegos, diseño y
                    aplicaciones de edición.
                </p>
            </article>

            <article class="psj-card">
                <h3>Aprovechamiento del equipo</h3>
                <p>
                    Es posible conservar componentes que todavía
                    funcionan correctamente y realizar mejoras
                    específicas según el presupuesto disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Preparación para nuevas tareas</h3>
                <p>
                    Una actualización puede ayudar a adaptar
                    la computadora a programas y actividades
                    que requieren más recursos.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         11. RECOMENDACIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CUIDA TU INVERSIÓN</span>
            <h2>Recomendaciones antes de actualizar</h2>
            <p>
                Una buena planificación ayuda a elegir componentes
                adecuados y evita gastos innecesarios.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Identifica tus necesidades</h3>
                <p>
                    Define si utilizas tu computadora para estudiar,
                    trabajar, jugar, programar, editar imágenes
                    o realizar tareas profesionales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Comprueba la compatibilidad</h3>
                <p>
                    No compres componentes únicamente por su capacidad
                    o apariencia. Revisa primero las especificaciones
                    de tu computadora.
                </p>
            </article>

            <article class="psj-card">
                <h3>Establece un presupuesto</h3>
                <p>
                    Determina cuánto deseas invertir y compara
                    alternativas que realmente aporten beneficios
                    a las actividades que realizas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respalda tus archivos</h3>
                <p>
                    Antes de realizar cambios importantes,
                    conserva una copia de seguridad de tus documentos
                    y archivos personales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita instalaciones improvisadas</h3>
                <p>
                    Una instalación incorrecta puede provocar daños
                    o problemas de funcionamiento. Es importante
                    utilizar procedimientos adecuados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Considera futuras mejoras</h3>
                <p>
                    Si planeas actualizar otros componentes después,
                    conviene considerar esas necesidades al elegir
                    la configuración actual.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         12. ERRORES QUE DEBEN EVITARSE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PRECAUCIONES IMPORTANTES</span>
            <h2>Errores comunes al actualizar hardware</h2>
            <p>
                Elegir componentes sin revisar las características
                del equipo puede ocasionar incompatibilidades,
                gastos innecesarios o problemas de funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Comprar memoria incompatible</h3>
                <p>
                    Instalar módulos de una generación o formato
                    incorrecto puede impedir que el equipo los reconozca.
                </p>
            </article>

            <article class="psj-card">
                <h3>Elegir una fuente insuficiente</h3>
                <p>
                    Una fuente que no cumple los requisitos eléctricos
                    puede ocasionar inestabilidad o impedir que
                    determinados componentes funcionen correctamente.
                </p>
            </article>

            <article class="psj-card">
                <h3>No revisar las dimensiones</h3>
                <p>
                    Una tarjeta gráfica o un disipador demasiado grande
                    puede no caber en el gabinete.
                </p>
            </article>

            <article class="psj-card">
                <h3>Ignorar la refrigeración</h3>
                <p>
                    Incorporar componentes más exigentes sin revisar
                    la temperatura puede generar problemas térmicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>No verificar la BIOS</h3>
                <p>
                    Algunas actualizaciones de procesador requieren
                    una versión de BIOS compatible para funcionar.
                </p>
            </article>

            <article class="psj-card">
                <h3>No realizar pruebas</h3>
                <p>
                    Después de instalar hardware es necesario comprobar
                    que todos los componentes sean reconocidos y
                    funcionen correctamente.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         13. PREGUNTAS FRECUENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre actualización de hardware</h2>
            <p>
                Conoce algunas respuestas a las dudas más comunes
                antes de mejorar los componentes de tu computadora.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Puedo actualizar cualquier computadora?</h3>
                <p>
                    No todas permiten las mismas mejoras. La posibilidad
                    depende del modelo, la tarjeta madre, el procesador,
                    el espacio físico y las características del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Aumentar la RAM hace más rápida mi computadora?</h3>
                <p>
                    Puede mejorar el rendimiento cuando la memoria
                    disponible es insuficiente. Sin embargo,
                    no soluciona por sí sola todos los problemas
                    de velocidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Es recomendable cambiar un HDD por un SSD?</h3>
                <p>
                    En equipos compatibles puede ser una mejora
                    importante en los tiempos de arranque y carga
                    de programas.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se pierden mis archivos al actualizar?</h3>
                <p>
                    Una actualización de componentes normalmente
                    no requiere borrar los archivos, pero cuando
                    se interviene el almacenamiento siempre es
                    recomendable realizar un respaldo previo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo instalar una tarjeta gráfica nueva?</h3>
                <p>
                    Depende de la tarjeta madre, el espacio del gabinete,
                    la fuente de poder y los requisitos del componente.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cómo sé qué componente necesito?</h3>
                <p>
                    Lo recomendable es realizar un diagnóstico
                    para identificar las limitaciones actuales
                    y elegir una mejora adecuada.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         14. COMPROMISO DE SERVICIO
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>Actualizaciones pensadas para tus necesidades</h2>

        <p>
            En PSJPROS entendemos que cada computadora tiene
            características y objetivos diferentes. Por eso,
            consideramos importante revisar el equipo antes
            de recomendar cualquier modificación.
        </p>

        <p>
            Nuestro enfoque consiste en identificar las limitaciones,
            comprobar la compatibilidad, explicar las alternativas
            y realizar las pruebas necesarias después de la instalación.
        </p>

        <p>
            Buscamos que cada actualización tenga un propósito:
            mejorar la capacidad del equipo, aprovechar los componentes
            existentes y ofrecer una solución acorde con las necesidades
            del usuario.
        </p>

    </section>


    {{-- =====================================================
         15. LLAMADA A LA ACCIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>DA EL SIGUIENTE PASO</span>
            <h2>¿Necesitas actualizar tu computadora?</h2>
            <p>
                Cuéntanos qué equipo tienes, qué actividades realizas
                y qué mejoras te gustaría conseguir. Podemos orientarte
                sobre las opciones disponibles.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Solicita orientación</h3>
                <p>
                    Comparte las características de tu computadora
                    y las mejoras que estás buscando.
                </p>
                <a class="psj-boton" href="{{ route('contacto') }}">
                    Contactar
                </a>
            </article>

            <article class="psj-card">
                <h3>Solicita un servicio</h3>
                <p>
                    Inicia una solicitud para conocer el proceso
                    de revisión y actualización de tu equipo.
                </p>
                <a class="psj-boton" href="{{ route('solicitar') }}">
                    Solicitar servicio
                </a>
            </article>

        </div>

    </section>

</div>
@endsection


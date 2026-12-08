
@extends('layouts.app')

@section('title', 'Mantenimiento preventivo')

@section('content')

<div class="psj-pagina-extra">

    {{-- =====================================================
         1. PRESENTACIÓN PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">

        <span class="psj-extra-etiqueta">
            PSJPROS · CENTRO TECNOLÓGICO
        </span>

        <h1>Mantenimiento preventivo</h1>

        <p class="psj-extra-subtitulo">
            Evita problemas antes de que afecten tu trabajo y conserva
            tu computadora en excelentes condiciones.
        </p>

        <p>
            El mantenimiento preventivo es un conjunto de actividades
            que se realizan periódicamente para conservar una computadora
            en buenas condiciones de funcionamiento. Su objetivo principal
            es reducir la posibilidad de fallas, detectar señales de desgaste
            y mantener el equipo limpio, actualizado y protegido.
        </p>

        <p>
            En PSJPROS consideramos que prevenir es una de las mejores
            maneras de cuidar los dispositivos tecnológicos. Por medio
            de revisiones, limpieza, comprobaciones y recomendaciones,
            buscamos ayudar a prolongar la vida útil de los equipos
            y mantener un rendimiento adecuado.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>

    </header>


    {{-- =====================================================
         2. DEFINICIÓN E IMPORTANCIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONOCE NUESTRO SERVICIO</span>

            <h2>¿Qué es el mantenimiento preventivo?</h2>

            <p>
                Es un procedimiento técnico que consiste en revisar,
                limpiar y comprobar periódicamente los componentes
                físicos y lógicos de una computadora para reducir
                el riesgo de problemas futuros.
            </p>

            <p>
                A diferencia del mantenimiento correctivo, que se realiza
                cuando una falla ya está presente, el preventivo busca
                identificar condiciones que podrían convertirse en
                problemas si no se atienden oportunamente.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">✧</span>

                <h3>Prevención de fallas</h3>

                <p>
                    Permite identificar señales de desgaste, acumulación
                    de polvo, temperaturas elevadas y otros factores
                    que pueden afectar el funcionamiento del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>

                <h3>Conservación de componentes</h3>

                <p>
                    Ayuda a mantener en buenas condiciones los elementos
                    internos y externos mediante limpieza, inspección
                    y comprobaciones técnicas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>

                <h3>Mejor funcionamiento</h3>

                <p>
                    Contribuye a conservar la estabilidad del sistema,
                    el rendimiento de los programas y la confiabilidad
                    de la computadora durante su utilización.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         3. LIMPIEZA FÍSICA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDADO FÍSICO</span>

            <h2>Limpieza interna y externa de la computadora</h2>

            <p>
                La acumulación de polvo y suciedad puede afectar
                la ventilación, dificultar la refrigeración y provocar
                problemas en determinados componentes.
                Por eso, la limpieza forma parte de las actividades
                importantes del mantenimiento preventivo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>

                <h3>Limpieza de ventiladores</h3>

                <p>
                    Se revisan los ventiladores para detectar polvo
                    acumulado que pueda dificultar su movimiento
                    y reducir la circulación del aire.
                </p>

                <p>
                    Una ventilación adecuada ayuda a mantener
                    temperaturas apropiadas durante el funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>

                <h3>Limpieza de disipadores</h3>

                <p>
                    Los disipadores ayudan a transferir el calor
                    generado por componentes como el procesador.
                    Su revisión permite detectar obstrucciones
                    provocadas por polvo y suciedad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>

                <h3>Limpieza de carcasa</h3>

                <p>
                    Se retira la suciedad de las superficies externas,
                    rejillas de ventilación y zonas de acceso,
                    utilizando materiales apropiados para cada superficie.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>

                <h3>Limpieza de teclado y mouse</h3>

                <p>
                    Se limpian cuidadosamente las superficies de
                    los periféricos para retirar polvo, residuos
                    y suciedad acumulada por el uso cotidiano.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>

                <h3>Revisión de entradas de aire</h3>

                <p>
                    Se comprueba que las rejillas y aberturas
                    de ventilación no estén obstruidas y permitan
                    una circulación adecuada del aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>

                <h3>Revisión de conexiones</h3>

                <p>
                    Se inspeccionan los cables y conectores externos
                    para comprobar que estén correctamente colocados
                    y no presenten daños visibles.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         4. REVISIÓN DE HARDWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>INSPECCIÓN DE COMPONENTES</span>

            <h2>Revisión del hardware</h2>

            <p>
                El hardware está compuesto por los elementos físicos
                de la computadora. Su revisión permite identificar
                señales de desgaste, conexiones incorrectas,
                temperaturas elevadas y posibles problemas
                antes de que afecten el funcionamiento.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>

                <h3>Memoria RAM</h3>

                <p>
                    Se comprueba que los módulos estén correctamente
                    instalados y que el sistema los reconozca.
                    También pueden realizarse pruebas para detectar
                    errores de memoria.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Disco duro y unidad SSD</h3>

                <p>
                    Se revisa el estado del almacenamiento para detectar
                    indicadores de desgaste, errores y posibles problemas
                    de lectura o escritura.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>

                <h3>Fuente de alimentación</h3>

                <p>
                    Se inspeccionan las conexiones y condiciones visibles
                    de la fuente para identificar posibles anomalías
                    que puedan afectar la alimentación del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>

                <h3>Sistema de refrigeración</h3>

                <p>
                    Se revisan ventiladores, disipadores y circulación
                    del aire para comprobar que el sistema de enfriamiento
                    trabaje de manera adecuada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>

                <h3>Tarjeta madre</h3>

                <p>
                    Se inspeccionan conexiones, ranuras y condiciones
                    físicas visibles para identificar posibles daños
                    o problemas de instalación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>

                <h3>Periféricos</h3>

                <p>
                    Se comprueba el funcionamiento de teclado, mouse,
                    monitor, puertos USB y otros dispositivos conectados
                    a la computadora.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         5. CONTROL DE TEMPERATURA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>REFRIGERACIÓN</span>

            <h2>Control de temperatura y ventilación</h2>

            <p>
                La temperatura es un factor importante para el funcionamiento
                de una computadora. Cuando el calor no se disipa correctamente,
                algunos componentes pueden reducir su rendimiento,
                presentar inestabilidad o apagarse como medida de protección.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Revisión de temperaturas</h3>

                <p>
                    Se pueden utilizar herramientas de monitoreo
                    para observar las temperaturas del procesador,
                    tarjeta gráfica y otros componentes compatibles
                    con la medición.
                </p>
            </article>

            <article class="psj-card">
                <h3>Comprobación de ventiladores</h3>

                <p>
                    Se verifica que los ventiladores giren correctamente
                    y que no presenten ruidos anormales o dificultades
                    de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Revisión de pasta térmica</h3>

                <p>
                    Cuando las condiciones del equipo lo justifican,
                    se puede revisar el estado de la pasta térmica
                    y evaluar si necesita reemplazo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Circulación del aire</h3>

                <p>
                    Se comprueba que las entradas y salidas de aire
                    estén despejadas y que el equipo tenga espacio
                    suficiente para ventilarse.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         6. MANTENIMIENTO DE SOFTWARE
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDADO DEL SISTEMA</span>

            <h2>Mantenimiento preventivo del software</h2>

            <p>
                El mantenimiento preventivo también incluye actividades
                relacionadas con los programas y el sistema operativo.
                Mantener el software actualizado y organizado contribuye
                a mejorar la seguridad, compatibilidad y estabilidad
                de la computadora.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⇧</span>

                <h3>Actualizaciones del sistema</h3>

                <p>
                    Se revisa la disponibilidad de actualizaciones
                    del sistema operativo y se recomienda instalar
                    aquellas que sean compatibles y necesarias.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⟳</span>

                <h3>Actualización de controladores</h3>

                <p>
                    Se comprueba si existen versiones compatibles
                    de los controladores de los componentes,
                    utilizando fuentes confiables.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌘</span>

                <h3>Revisión de programas instalados</h3>

                <p>
                    Se identifican aplicaciones innecesarias,
                    desactualizadas o que ya no se utilizan,
                    evaluando cuáles pueden desinstalarse.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>

                <h3>Liberación de espacio</h3>

                <p>
                    Se revisan archivos temporales y elementos
                    que pueden eliminarse de forma segura
                    para aprovechar mejor el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⛨</span>

                <h3>Revisión de seguridad</h3>

                <p>
                    Se comprueba el estado de las herramientas
                    de protección y se recomienda realizar
                    análisis de seguridad periódicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>

                <h3>Optimización del inicio</h3>

                <p>
                    Se revisan los programas que se ejecutan
                    automáticamente al encender la computadora
                    para evitar cargas innecesarias.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         7. REVISIÓN DEL ALMACENAMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>PROTECCIÓN DE ARCHIVOS</span>

            <h2>Revisión y cuidado del almacenamiento</h2>

            <p>
                Los discos duros y unidades SSD guardan información
                importante para el usuario. Su revisión periódica
                permite detectar indicadores de problemas y tomar
                precauciones para evitar pérdidas de datos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Comprobación del estado del disco</h3>

                <p>
                    Se pueden utilizar herramientas de diagnóstico
                    para revisar indicadores de salud, temperatura
                    y posibles errores del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Espacio disponible</h3>

                <p>
                    Se comprueba cuánto espacio está ocupado
                    y cuánto permanece disponible para el sistema,
                    los programas y los archivos personales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Organización de archivos</h3>

                <p>
                    Se recomienda mantener documentos y carpetas
                    organizados para facilitar su localización
                    y administración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Copias de seguridad</h3>

                <p>
                    Se recomienda crear respaldos periódicos
                    en unidades externas o servicios confiables
                    para reducir el riesgo de pérdida de información.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         8. SEGURIDAD INFORMÁTICA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>PROTECCIÓN DIGITAL</span>

            <h2>Seguridad informática y prevención de amenazas</h2>

            <p>
                Proteger una computadora también implica mantener
                buenas prácticas de seguridad. Los virus, programas
                maliciosos, archivos sospechosos y accesos no autorizados
                pueden comprometer el funcionamiento del equipo
                y la privacidad de sus usuarios.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Análisis antivirus</h3>

                <p>
                    Se recomienda realizar análisis periódicos
                    con herramientas de seguridad confiables
                    para detectar posibles amenazas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Actualización de seguridad</h3>

                <p>
                    Mantener actualizado el sistema operativo
                    y las aplicaciones ayuda a corregir vulnerabilidades
                    conocidas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Contraseñas seguras</h3>

                <p>
                    Utilizar contraseñas únicas y difíciles de adivinar
                    ayuda a proteger las cuentas y la información personal.
                </p>
            </article>

            <article class="psj-card">
                <h3>Descargas confiables</h3>

                <p>
                    Se recomienda descargar programas desde sus sitios
                    oficiales y evitar archivos de procedencia desconocida.
                </p>
            </article>

            <article class="psj-card">
                <h3>Protección de archivos</h3>

                <p>
                    Realizar respaldos y mantener copias separadas
                    de los documentos importantes permite reducir
                    el impacto de determinados incidentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Navegación responsable</h3>

                <p>
                    Evitar enlaces sospechosos y mensajes engañosos
                    ayuda a reducir los riesgos durante el uso
                    de internet.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         9. PROCESO DE MANTENIMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>NUESTRO PROCEDIMIENTO</span>

            <h2>¿Cómo realizamos el mantenimiento preventivo?</h2>

            <p>
                En PSJPROS consideramos importante seguir un procedimiento
                organizado para revisar el equipo, identificar sus
                necesidades y realizar las actividades de prevención
                correspondientes.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>

                <h3>Recepción del equipo</h3>

                <p>
                    Se recopila información sobre el dispositivo,
                    sus características, antigüedad y condiciones
                    generales de utilización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>

                <h3>Inspección inicial</h3>

                <p>
                    Se revisan las condiciones externas, conexiones,
                    periféricos y señales visibles de desgaste
                    o acumulación de suciedad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>

                <h3>Evaluación de componentes</h3>

                <p>
                    Se comprueban elementos como memoria RAM,
                    almacenamiento, ventilación y otros componentes
                    que puedan requerir atención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>

                <h3>Limpieza técnica</h3>

                <p>
                    Se retira polvo y suciedad de las áreas que
                    lo requieren, siguiendo las precauciones
                    necesarias para proteger los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>

                <h3>Revisión del software</h3>

                <p>
                    Se comprueban actualizaciones, programas,
                    controladores, seguridad y condiciones
                    generales del sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>

                <h3>Pruebas de funcionamiento</h3>

                <p>
                    Se comprueba que el equipo encienda correctamente,
                    reconozca sus componentes y responda de manera
                    adecuada a las pruebas realizadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>

                <h3>Registro de observaciones</h3>

                <p>
                    Se identifican condiciones que conviene vigilar
                    y se documentan las recomendaciones para
                    el cuidado del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>

                <h3>Entrega y recomendaciones</h3>

                <p>
                    Se informa sobre las actividades realizadas
                    y se orienta al usuario sobre las acciones
                    que pueden ayudar a conservar su equipo.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         10. HERRAMIENTAS UTILIZADAS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RECURSOS TÉCNICOS</span>

            <h2>Herramientas para el mantenimiento preventivo</h2>

            <p>
                Para realizar una revisión adecuada pueden utilizarse
                herramientas físicas y programas de diagnóstico
                que permitan inspeccionar los componentes
                y comprobar el funcionamiento del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Brochas antiestáticas</h3>

                <p>
                    Se utilizan para retirar cuidadosamente
                    el polvo de determinadas superficies
                    y componentes electrónicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Aire para limpieza electrónica</h3>

                <p>
                    Puede utilizarse para retirar polvo de áreas
                    difíciles de alcanzar, siguiendo las indicaciones
                    del fabricante y las medidas de seguridad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Destornilladores de precisión</h3>

                <p>
                    Permiten abrir determinadas carcasas
                    y acceder a los componentes internos
                    cuando el procedimiento lo requiere.
                </p>
            </article>

            <article class="psj-card">
                <h3>Protección antiestática</h3>

                <p>
                    Los recursos antiestáticos ayudan a reducir
                    el riesgo de descargas eléctricas que podrían
                    dañar componentes sensibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Programas de diagnóstico</h3>

                <p>
                    Permiten comprobar temperaturas, estado
                    del almacenamiento, memoria y otros indicadores
                    del funcionamiento de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <h3>Material de limpieza exterior</h3>

                <p>
                    Se utilizan paños y productos adecuados
                    para limpiar las superficies externas
                    sin provocar daños.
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

            <h2>Beneficios del mantenimiento preventivo</h2>

            <p>
                Realizar revisiones periódicas permite cuidar
                los recursos tecnológicos y detectar condiciones
                que podrían afectar el funcionamiento del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>

                <h3>Reducción de fallas</h3>

                <p>
                    Ayuda a identificar problemas potenciales
                    antes de que se conviertan en fallas
                    que interrumpan las actividades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">↗</span>

                <h3>Conservación del rendimiento</h3>

                <p>
                    Mantener el sistema organizado y revisar
                    sus componentes contribuye a conservar
                    un funcionamiento adecuado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌂</span>

                <h3>Mayor vida útil</h3>

                <p>
                    El cuidado periódico puede ayudar a prolongar
                    el tiempo de utilización de los componentes
                    y del equipo en general.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏱</span>

                <h3>Menos interrupciones</h3>

                <p>
                    Detectar condiciones anormales puede reducir
                    la probabilidad de que el equipo deje de funcionar
                    durante una actividad importante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⛨</span>

                <h3>Mayor seguridad</h3>

                <p>
                    Las revisiones de seguridad y las actualizaciones
                    ayudan a mantener el sistema mejor protegido
                    frente a amenazas conocidas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">♻</span>

                <h3>Aprovechamiento responsable</h3>

                <p>
                    Cuidar los dispositivos y sus componentes
                    ayuda a reducir el reemplazo innecesario
                    de equipos y el desperdicio electrónico.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         12. RECOMENDACIONES PARA LOS USUARIOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONSEJOS IMPORTANTES</span>

            <h2>¿Cómo cuidar tu computadora todos los días?</h2>

            <p>
                Además del mantenimiento técnico, los hábitos
                de uso influyen directamente en las condiciones
                en las que trabaja una computadora.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Coloca el equipo en un lugar adecuado</h3>

                <p>
                    Utiliza una superficie firme, estable y ventilada.
                    Evita colocar la computadora sobre superficies
                    que bloqueen las entradas de aire.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita consumir alimentos cerca</h3>

                <p>
                    Los líquidos y residuos de alimentos pueden
                    ocasionar daños en teclados, puertos
                    y componentes electrónicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Apaga correctamente el equipo</h3>

                <p>
                    Utiliza las opciones de apagado del sistema
                    operativo para evitar interrupciones
                    innecesarias durante las operaciones.
                </p>
            </article>

            <article class="psj-card">
                <h3>No instales programas desconocidos</h3>

                <p>
                    Descarga aplicaciones desde fuentes oficiales
                    y revisa los permisos que solicitan.
                </p>
            </article>

            <article class="psj-card">
                <h3>Realiza respaldos periódicos</h3>

                <p>
                    Guarda copias de documentos, fotografías
                    y archivos importantes en medios seguros.
                </p>
            </article>

            <article class="psj-card">
                <h3>Atiende los primeros síntomas</h3>

                <p>
                    Si escuchas ruidos anormales, observas
                    temperaturas elevadas o notas lentitud,
                    solicita una revisión técnica.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         13. FRECUENCIA DEL MANTENIMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>PLANIFICACIÓN</span>

            <h2>¿Cada cuánto tiempo debe realizarse?</h2>

            <p>
                La frecuencia depende del tipo de computadora,
                el ambiente donde se utiliza, la cantidad de polvo,
                las horas de funcionamiento y las recomendaciones
                del fabricante.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Revisión cotidiana</h3>

                <p>
                    El usuario puede observar si existen ruidos,
                    temperaturas inusuales, errores o cambios
                    en el funcionamiento del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Comprobaciones periódicas</h3>

                <p>
                    Se pueden revisar actualizaciones, espacio
                    de almacenamiento, copias de seguridad
                    y estado general del sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>Limpieza técnica programada</h3>

                <p>
                    Debe realizarse de acuerdo con las condiciones
                    ambientales y las recomendaciones del fabricante.
                    Los equipos expuestos a mucho polvo pueden
                    necesitar revisiones más frecuentes.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         14. DIFERENCIA ENTRE PREVENTIVO Y CORRECTIVO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>APRENDE A DIFERENCIARLOS</span>

            <h2>Mantenimiento preventivo y correctivo</h2>

            <p>
                Los dos tipos de mantenimiento son importantes
                para conservar una computadora, pero se realizan
                en situaciones diferentes.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">

                <h3>Mantenimiento preventivo</h3>

                <p>
                    Se realiza antes de que aparezca una falla
                    importante. Incluye limpieza, inspección,
                    comprobaciones, actualizaciones y acciones
                    para reducir riesgos.
                </p>

                <p>
                    Su finalidad es conservar el equipo
                    en buenas condiciones y anticiparse
                    a posibles problemas.
                </p>

            </article>

            <article class="psj-card">

                <h3>Mantenimiento correctivo</h3>

                <p>
                    Se realiza cuando la computadora ya presenta
                    una falla. Incluye diagnóstico, reparación,
                    corrección de errores y sustitución
                    de componentes cuando sea necesario.
                </p>

                <p>
                    Su finalidad es recuperar el funcionamiento
                    del equipo y solucionar el problema detectado.
                </p>

            </article>

        </div>

    </section>


    {{-- =====================================================
         15. PREGUNTAS FRECUENTES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RESOLVEMOS TUS DUDAS</span>

            <h2>Preguntas frecuentes sobre mantenimiento preventivo</h2>

            <p>
                Estas son algunas de las preguntas más comunes
                relacionadas con el cuidado y conservación
                de los equipos informáticos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Por qué es importante limpiar una computadora?</h3>

                <p>
                    Porque el polvo acumulado puede dificultar
                    la ventilación y afectar la refrigeración
                    de determinados componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿El mantenimiento preventivo mejora la velocidad?</h3>

                <p>
                    Puede ayudar a conservar un buen rendimiento
                    al detectar programas innecesarios, errores,
                    falta de espacio y problemas de funcionamiento.
                    No garantiza que todos los equipos se vuelvan más rápidos.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Es necesario abrir la computadora para limpiarla?</h3>

                <p>
                    No siempre. Algunas actividades son externas,
                    mientras que la limpieza interna debe realizarse
                    cuando sea necesaria y con las precauciones adecuadas.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿El mantenimiento preventivo evita todas las fallas?</h3>

                <p>
                    No. Ayuda a reducir riesgos y detectar problemas,
                    pero no puede impedir todos los daños provocados
                    por desgaste, accidentes o fallas inesperadas.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿También se revisan los programas?</h3>

                <p>
                    Sí. El mantenimiento preventivo puede incluir
                    actualizaciones, revisión de seguridad,
                    controladores y comprobación de aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Debo respaldar mis archivos?</h3>

                <p>
                    Sí. Es recomendable mantener copias de seguridad
                    de la información importante, incluso cuando
                    el equipo funciona correctamente.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         16. INFORMACIÓN Y SEGURIDAD
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>Cuida tu computadora y protege tu información</h2>

        <p>
            El mantenimiento preventivo no consiste únicamente
            en limpiar el equipo. También implica cuidar los archivos,
            revisar la seguridad, mantener actualizado el software
            y prestar atención a cualquier comportamiento extraño.
        </p>

        <p>
            Antes de realizar procedimientos que puedan modificar
            configuraciones o archivos, es recomendable contar
            con una copia de seguridad y conocer las acciones
            que se llevarán a cabo.
        </p>

        <p>
            En PSJPROS promovemos el cuidado responsable
            de los dispositivos y la importancia de realizar
            revisiones de acuerdo con las necesidades de cada equipo.
        </p>

    </section>


    {{-- =====================================================
         17. LLAMADO FINAL
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>¡No esperes a que tu computadora presente una falla!</h2>

        <p>
            Mantener tu equipo en buenas condiciones puede ayudarte
            a evitar interrupciones, cuidar tus componentes
            y conservar un funcionamiento confiable.
        </p>

        <p>
            Solicita información sobre nuestro servicio de mantenimiento
            preventivo y conoce cómo podemos ayudarte a cuidar
            tu computadora.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar mantenimiento preventivo
        </a>

    </section>

</div>

@endsection

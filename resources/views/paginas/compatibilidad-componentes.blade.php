
@extends('layouts.app')

@section('title', 'Compatibilidad de componentes')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Compatibilidad de componentes</h1>
        <p class="psj-extra-subtitulo">
            Elige piezas que trabajen correctamente juntas.
        </p>
        <p>
            En PSJPROS analizamos las características técnicas de los
            componentes de una computadora antes de realizar un ensamble,
            reparación o actualización. Nuestro objetivo es ayudarte a elegir
            piezas compatibles, evitar gastos innecesarios y conseguir
            un equipo estable, seguro y preparado para tus actividades.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Qué es la compatibilidad de componentes?</h2>
            <p>
                Es la revisión de las especificaciones y características
                de las piezas que forman una computadora para comprobar
                que puedan funcionar correctamente en conjunto.
                No basta con que un componente tenga buenas características:
                también debe ser compatible con la tarjeta madre,
                la fuente de poder, el gabinete y los demás elementos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Compatibilidad técnica</h3>
                <p>
                    Revisamos conectores, interfaces, formatos,
                    generaciones y especificaciones para evitar
                    problemas durante la instalación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Revisión de especificaciones</h3>
                <p>
                    Comparamos los datos técnicos de cada pieza
                    con los requisitos del equipo y las recomendaciones
                    de sus fabricantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Selección adecuada</h3>
                <p>
                    Orientamos sobre las opciones que pueden
                    cubrir las necesidades de rendimiento,
                    capacidad y presupuesto.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESADOR Y TARJETA MADRE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESAMIENTO</span>
            <h2>Compatibilidad entre procesador y tarjeta madre</h2>
            <p>
                El procesador y la tarjeta madre deben ser compatibles
                para que la computadora pueda iniciar y trabajar
                correctamente. Es necesario revisar el tipo de socket,
                el chipset y la versión del BIOS o UEFI.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Socket del procesador</h3>
                <p>
                    Comprobamos que el socket de la tarjeta madre
                    corresponda con el procesador seleccionado.
                    Cada familia puede utilizar conexiones diferentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Chipset</h3>
                <p>
                    Revisamos las características del chipset
                    para conocer qué procesadores, funciones
                    y tecnologías admite la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>BIOS o UEFI</h3>
                <p>
                    Verificamos si la versión del firmware
                    permite reconocer el procesador y si necesita
                    una actualización compatible.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Refrigeración</h3>
                <p>
                    Consideramos el consumo y la generación
                    de calor del procesador para elegir
                    un sistema de refrigeración apropiado.
                </p>
            </article>
        </div>
    </section>

    {{-- MEMORIA RAM --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>MEMORIA DEL SISTEMA</span>
            <h2>Compatibilidad de memoria RAM</h2>
            <p>
                La memoria RAM debe cumplir con las características
                admitidas por la tarjeta madre y el procesador.
                Instalar una memoria incorrecta puede impedir
                que el equipo la reconozca o funcione adecuadamente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Generación DDR</h3>
                <p>
                    Identificamos si el equipo utiliza DDR3,
                    DDR4 o DDR5. Estas generaciones tienen
                    diferencias físicas y eléctricas y no son
                    intercambiables entre sí.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Capacidad máxima</h3>
                <p>
                    Consultamos cuánta memoria puede admitir
                    la tarjeta madre y cuánta capacidad
                    reconoce el procesador.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Frecuencia de memoria</h3>
                <p>
                    Comparamos las velocidades admitidas
                    para determinar la frecuencia de funcionamiento
                    compatible con el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Formato de memoria</h3>
                <p>
                    Verificamos si el equipo requiere módulos DIMM
                    para computadoras de escritorio o SO-DIMM
                    para muchos modelos de laptops.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Dual Channel</h3>
                <p>
                    Revisamos la distribución de los módulos
                    para aprovechar las configuraciones
                    de doble canal cuando el sistema las admite.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Estabilidad</h3>
                <p>
                    Consideramos la compatibilidad entre módulos
                    y las pruebas necesarias para comprobar
                    que la memoria funcione correctamente.
                </p>
            </article>
        </div>
    </section>

    {{-- ALMACENAMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ALMACENAMIENTO</span>
            <h2>Compatibilidad de discos duros y unidades SSD</h2>
            <p>
                Revisamos las conexiones disponibles y el formato
                de las unidades para seleccionar un almacenamiento
                que pueda instalarse correctamente en el equipo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Discos SATA</h3>
                <p>
                    Comprobamos la disponibilidad de puertos SATA
                    y conexiones de alimentación para instalar
                    discos duros o unidades SSD compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Unidades M.2</h3>
                <p>
                    Revisamos el tamaño físico admitido,
                    la interfaz y los protocolos compatibles
                    con la ranura M.2 de la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>NVMe y PCIe</h3>
                <p>
                    Verificamos las generaciones y características
                    de PCIe admitidas para evitar confusiones
                    entre unidades SATA y NVMe.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📏</span>
                <h3>Dimensiones físicas</h3>
                <p>
                    Comprobamos que el tamaño de la unidad
                    y sus puntos de montaje correspondan
                    con el espacio disponible en el equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- TARJETA GRÁFICA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RENDIMIENTO GRÁFICO</span>
            <h2>Compatibilidad de tarjetas gráficas</h2>
            <p>
                Una tarjeta gráfica puede mejorar el rendimiento
                en videojuegos, diseño, edición y aplicaciones
                que necesitan procesamiento visual. Sin embargo,
                es necesario comprobar varios aspectos antes
                de instalarla.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Ranura PCI Express</h3>
                <p>
                    Revisamos que la tarjeta madre disponga
                    de una ranura adecuada y comprobamos
                    las características de conexión disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📐</span>
                <h3>Espacio del gabinete</h3>
                <p>
                    Medimos el espacio disponible para comprobar
                    que la longitud, altura y grosor de la tarjeta
                    gráfica permitan instalarla correctamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Alimentación eléctrica</h3>
                <p>
                    Verificamos los conectores de energía
                    requeridos por la tarjeta y las características
                    de la fuente de poder.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Salidas de video</h3>
                <p>
                    Revisamos las conexiones disponibles,
                    como HDMI y DisplayPort, para comprobar
                    que sean adecuadas para el monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura y ventilación</h3>
                <p>
                    Consideramos el flujo de aire del gabinete
                    y la refrigeración necesaria para mantener
                    temperaturas de funcionamiento apropiadas.
                </p>
            </article>
        </div>
    </section>

    {{-- FUENTE DE PODER --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ENERGÍA DEL SISTEMA</span>
            <h2>Compatibilidad de la fuente de poder</h2>
            <p>
                La fuente de poder proporciona energía
                a todos los componentes. Una selección incorrecta
                puede ocasionar problemas de estabilidad
                o impedir el funcionamiento adecuado del equipo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Potencia necesaria</h3>
                <p>
                    Estimamos los requisitos energéticos
                    de los componentes para elegir una fuente
                    con capacidad suficiente y margen apropiado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Conectores</h3>
                <p>
                    Comprobamos los conectores necesarios
                    para la tarjeta madre, procesador,
                    tarjeta gráfica y unidades de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Formato físico</h3>
                <p>
                    Verificamos que las dimensiones
                    de la fuente sean compatibles
                    con el gabinete.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Calidad y protecciones</h3>
                <p>
                    Consideramos la calidad de construcción,
                    eficiencia y protecciones eléctricas
                    para elegir una fuente confiable.
                </p>
            </article>
        </div>
    </section>

    {{-- GABINETE Y REFRIGERACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ESTRUCTURA DEL EQUIPO</span>
            <h2>Compatibilidad de gabinete y refrigeración</h2>
            <p>
                El gabinete debe tener espacio suficiente
                para alojar los componentes y permitir
                una circulación adecuada del aire.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Tamaño de tarjeta madre</h3>
                <p>
                    Comprobamos si el gabinete admite
                    formatos como ATX, Micro-ATX o Mini-ITX.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌬️</span>
                <h3>Flujo de aire</h3>
                <p>
                    Revisamos las entradas y salidas de aire
                    para evitar obstrucciones y favorecer
                    la ventilación de los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">❄️</span>
                <h3>Disipadores y ventiladores</h3>
                <p>
                    Verificamos dimensiones, puntos de montaje
                    y conexiones para instalar sistemas
                    de refrigeración compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📏</span>
                <h3>Espacio interno</h3>
                <p>
                    Comprobamos que exista espacio suficiente
                    para tarjetas gráficas, disipadores,
                    unidades y cableado.
                </p>
            </article>
        </div>
    </section>

    {{-- PERIFÉRICOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>DISPOSITIVOS EXTERNOS</span>
            <h2>Compatibilidad de monitores y periféricos</h2>
            <p>
                También revisamos los dispositivos externos
                que se conectan a la computadora para asegurar
                que puedan utilizarse correctamente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Monitores</h3>
                <p>
                    Comprobamos las salidas de video,
                    resolución y frecuencia admitidas
                    por el equipo y la pantalla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Teclados y mouse</h3>
                <p>
                    Revisamos la disponibilidad de puertos,
                    conexión USB o tecnologías inalámbricas
                    para los dispositivos de entrada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎧</span>
                <h3>Audio y accesorios</h3>
                <p>
                    Consideramos conexiones de audio,
                    controladores y requisitos de los accesorios
                    que se utilizarán con la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Redes y conectividad</h3>
                <p>
                    Revisamos las opciones de conexión
                    Ethernet, Wi-Fi y Bluetooth disponibles
                    en la tarjeta madre o en adaptadores adicionales.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE EQUIPOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONFIGURACIONES</span>
            <h2>Compatibilidad según el tipo de computadora</h2>
            <p>
                Las piezas adecuadas dependen del uso que tendrá
                el equipo. No todos necesitan los mismos componentes
                ni el mismo nivel de rendimiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📚</span>
                <h3>Computadora para estudio</h3>
                <p>
                    Priorizamos un procesador adecuado,
                    memoria suficiente, almacenamiento rápido
                    y componentes confiables para actividades escolares.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🏢</span>
                <h3>Computadora de oficina</h3>
                <p>
                    Consideramos estabilidad, capacidad
                    de almacenamiento, conectividad y recursos
                    adecuados para programas de trabajo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Computadora para videojuegos</h3>
                <p>
                    Analizamos la relación entre procesador,
                    tarjeta gráfica, memoria, fuente de poder
                    y refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎨</span>
                <h3>Equipo para diseño y edición</h3>
                <p>
                    Evaluamos memoria, procesador,
                    almacenamiento y capacidad gráfica
                    de acuerdo con las aplicaciones utilizadas.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESO DE REVISIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo revisamos la compatibilidad?</h2>
            <p>
                Seguimos un proceso de evaluación para conocer
                las características del equipo y comprobar
                si los componentes seleccionados pueden trabajar juntos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Identificación del equipo</h3>
                <p>
                    Registramos el modelo de la computadora,
                    tarjeta madre y componentes instalados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Revisión de especificaciones</h3>
                <p>
                    Consultamos características técnicas,
                    manuales y documentación de los fabricantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Comparación de componentes</h3>
                <p>
                    Comparamos sockets, conectores, formatos,
                    capacidades y requisitos de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Detección de limitaciones</h3>
                <p>
                    Identificamos posibles restricciones
                    de espacio, potencia, capacidad o firmware.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Selección de alternativas</h3>
                <p>
                    Presentamos opciones que se ajusten
                    a las necesidades y presupuesto del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Verificación final</h3>
                <p>
                    Comprobamos las condiciones de compatibilidad
                    antes de recomendar la instalación o actualización.
                </p>
            </article>
        </div>
    </section>

    {{-- ERRORES FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>EVITA PROBLEMAS</span>
            <h2>Errores frecuentes al elegir componentes</h2>
            <p>
                Comprar piezas sin revisar sus características
                puede ocasionar incompatibilidades, gastos adicionales
                y dificultades durante el ensamble.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Socket incorrecto</h3>
                <p>
                    Elegir un procesador que no corresponde
                    con el socket de la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Memoria incompatible</h3>
                <p>
                    Comprar una generación de RAM
                    que no es admitida por la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Fuente insuficiente</h3>
                <p>
                    Utilizar una fuente que no cumple
                    con los requisitos de alimentación del sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Gabinete pequeño</h3>
                <p>
                    Elegir un gabinete sin espacio suficiente
                    para la tarjeta gráfica o refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Unidad de almacenamiento incorrecta</h3>
                <p>
                    Confundir formatos o interfaces
                    de unidades SATA, M.2 y NVMe.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Olvidar el BIOS</h3>
                <p>
                    No comprobar si la tarjeta madre
                    necesita una versión de firmware compatible
                    con el procesador elegido.
                </p>
            </article>
        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>VENTAJAS DEL SERVICIO</span>
            <h2>Beneficios de revisar la compatibilidad antes de comprar</h2>
            <p>
                Una buena planificación permite aprovechar mejor
                el presupuesto y reducir los riesgos de una actualización
                o ensamble incorrecto.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💰</span>
                <h3>Ahorro de dinero</h3>
                <p>
                    Ayuda a evitar compras de componentes
                    que no pueden utilizarse en el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Mejor rendimiento</h3>
                <p>
                    Facilita elegir piezas equilibradas
                    de acuerdo con el uso y las aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Mayor confiabilidad</h3>
                <p>
                    Reduce los problemas relacionados
                    con conexiones, alimentación y componentes incompatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Actualizaciones planificadas</h3>
                <p>
                    Permite identificar qué piezas pueden actualizarse
                    y cuáles podrían necesitar reemplazo.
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
                Conoce algunas respuestas sobre la selección
                y compatibilidad de componentes.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Todos los procesadores funcionan en cualquier tarjeta madre?</h3>
                <p>
                    No. Deben coincidir el socket, el chipset
                    y los requisitos de BIOS o UEFI.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo mezclar memorias RAM diferentes?</h3>
                <p>
                    Depende de sus características y de lo que admita
                    la tarjeta madre. Mezclar módulos puede limitar
                    la velocidad o provocar problemas de estabilidad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Una tarjeta gráfica funciona en cualquier PC?</h3>
                <p>
                    No necesariamente. Se deben revisar la ranura,
                    el espacio físico, la fuente de poder
                    y los conectores requeridos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo instalar un SSD en una computadora antigua?</h3>
                <p>
                    En muchos casos sí, pero es necesario
                    comprobar las conexiones y el formato
                    admitidos por el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Es importante revisar la fuente de poder?</h3>
                <p>
                    Sí. Debe proporcionar la potencia necesaria
                    y contar con los conectores adecuados
                    para todos los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Pueden ayudarme antes de comprar piezas?</h3>
                <p>
                    Sí. Podemos orientarte sobre las especificaciones
                    que necesitas revisar antes de realizar
                    una actualización o ensamble.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>La compatibilidad es el primer paso para un equipo confiable</h2>
            <p>
                En PSJPROS buscamos que cada componente cumpla
                con los requisitos técnicos del equipo y las necesidades
                de quien lo utiliza. Trabajamos con revisión,
                orientación y comunicación clara para ayudarte
                a tomar mejores decisiones.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Revisión detallada</h3>
                <p>
                    Analizamos las características de las piezas
                    antes de recomendar una actualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Orientación personalizada</h3>
                <p>
                    Consideramos el uso del equipo,
                    las necesidades y el presupuesto disponible.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Decisiones informadas</h3>
                <p>
                    Explicamos las ventajas y limitaciones
                    de las alternativas disponibles.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Quieres actualizar o ensamblar una computadora?</h2>
        <p>
            Cuéntanos qué componentes tienes o cuáles deseas comprar.
            En PSJPROS podemos orientarte para revisar su compatibilidad
            y encontrar una configuración adecuada para tus necesidades.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection



@extends('layouts.app')

@section('title', 'Revisión de pantalla y video')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Revisión de pantalla y video</h1>
        <p class="psj-extra-subtitulo">
            Diagnóstico de problemas de imagen, pantalla y componentes gráficos.
        </p>
        <p>
            En PSJPROS revisamos problemas relacionados con pantallas,
            monitores, tarjetas gráficas, cables de video, conectores
            y controladores. Identificamos las posibles causas de imágenes
            distorsionadas, parpadeos, líneas, colores incorrectos
            y ausencia de señal.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SERVICIO ESPECIALIZADO</span>
            <h2>¿En qué consiste la revisión de pantalla y video?</h2>
            <p>
                Es un proceso de inspección y diagnóstico que permite
                identificar problemas que afectan la visualización
                de imágenes en una computadora de escritorio o laptop.
                Se revisan tanto los dispositivos de salida como
                los componentes encargados de procesar la imagen.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Revisión de pantalla</h3>
                <p>
                    Comprobamos el encendido, iluminación, colores,
                    resolución, estabilidad de imagen y posibles
                    daños físicos en el panel.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Evaluación gráfica</h3>
                <p>
                    Revisamos la tarjeta gráfica, gráficos integrados,
                    controladores y comportamiento del sistema
                    durante la reproducción de imágenes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Comprobación de conexiones</h3>
                <p>
                    Inspeccionamos cables, adaptadores, puertos
                    y conexiones de video para descartar fallas
                    relacionadas con la transmisión de señal.
                </p>
            </article>
        </div>
    </section>

    {{-- FALLAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>Fallas comunes de pantalla y video</h2>
            <p>
                Los problemas de imagen pueden presentarse de diferentes
                maneras. Identificar correctamente los síntomas
                permite orientar el diagnóstico.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⬛</span>
                <h3>Pantalla negra</h3>
                <p>
                    El equipo enciende, pero no aparece imagen.
                    Puede estar relacionado con el monitor, cable,
                    memoria RAM, tarjeta gráfica o tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">〰️</span>
                <h3>Líneas en la pantalla</h3>
                <p>
                    Aparecen líneas horizontales o verticales
                    que pueden indicar daños en el panel,
                    problemas de conexión o fallas gráficas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💡</span>
                <h3>Parpadeo de imagen</h3>
                <p>
                    La pantalla presenta interrupciones,
                    cambios de brillo o parpadeos durante
                    el uso de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎨</span>
                <h3>Colores incorrectos</h3>
                <p>
                    Los colores se muestran distorsionados,
                    con tonalidades extrañas o diferencias
                    respecto a la imagen original.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📺</span>
                <h3>Imagen borrosa</h3>
                <p>
                    El contenido se observa poco definido,
                    estirado o con una resolución que no
                    corresponde a las características del monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Sin señal de video</h3>
                <p>
                    El monitor muestra un mensaje de ausencia
                    de señal. Se revisan la entrada seleccionada,
                    cable, puerto y salida gráfica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌑</span>
                <h3>Brillo insuficiente</h3>
                <p>
                    La pantalla se observa demasiado oscura
                    o presenta problemas de iluminación,
                    especialmente en equipos portátiles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔲</span>
                <h3>Imagen congelada</h3>
                <p>
                    La imagen deja de actualizarse y el equipo
                    puede quedarse bloqueado por problemas
                    de hardware, controladores o software.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE PANTALLAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>TECNOLOGÍAS DE VISUALIZACIÓN</span>
            <h2>Tipos de pantallas y monitores</h2>
            <p>
                Existen diferentes tecnologías de visualización.
                Conocer sus características ayuda a realizar
                una revisión adecuada según el dispositivo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Pantallas LCD</h3>
                <p>
                    Utilizan tecnología de cristal líquido
                    para representar imágenes. Se revisan
                    iluminación, panel y conexiones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✨</span>
                <h3>Pantallas LED</h3>
                <p>
                    Son pantallas LCD que utilizan iluminación
                    LED. Se comprueban brillo, uniformidad
                    y funcionamiento general del panel.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌈</span>
                <h3>Pantallas OLED</h3>
                <p>
                    Utilizan píxeles que emiten su propia luz.
                    Se pueden revisar problemas de imagen,
                    uniformidad y posibles daños del panel.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Pantallas de laptop</h3>
                <p>
                    Revisamos el panel, bisagras, cable de video
                    interno, iluminación y comportamiento
                    de la pantalla al abrir o cerrar el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Monitores de alto rendimiento</h3>
                <p>
                    Evaluamos frecuencia de actualización,
                    resolución, sincronización y conexiones
                    utilizadas en equipos de alto rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📱</span>
                <h3>Pantallas táctiles</h3>
                <p>
                    En los dispositivos compatibles se pueden
                    comprobar la respuesta táctil, visualización
                    y funcionamiento de las funciones integradas.
                </p>
            </article>
        </div>
    </section>

    {{-- CONEXIONES DE VIDEO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONECTIVIDAD</span>
            <h2>Revisión de puertos y cables de video</h2>
            <p>
                Los cables y conectores permiten transmitir
                la señal de imagen desde la computadora
                hasta el monitor o pantalla.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>HDMI</h3>
                <p>
                    Comprobamos la conexión HDMI, selección
                    de entrada y transmisión de imagen
                    y audio cuando el dispositivo lo admite.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>DisplayPort</h3>
                <p>
                    Revisamos conexiones DisplayPort utilizadas
                    para transmitir video digital y aprovechar
                    las capacidades del monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔵</span>
                <h3>VGA</h3>
                <p>
                    Inspeccionamos conectores VGA y posibles
                    problemas de señal en equipos que utilizan
                    esta conexión analógica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔗</span>
                <h3>DVI</h3>
                <p>
                    Comprobamos el estado del conector,
                    compatibilidad y transmisión de imagen
                    en dispositivos que cuentan con DVI.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Adaptadores</h3>
                <p>
                    Revisamos adaptadores de video y posibles
                    incompatibilidades entre las salidas
                    de la computadora y las entradas del monitor.
                </p>
            </article>
        </div>
    </section>

    {{-- TARJETA GRÁFICA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESAMIENTO GRÁFICO</span>
            <h2>Diagnóstico de tarjetas gráficas</h2>
            <p>
                La tarjeta gráfica procesa la información visual
                que se muestra en el monitor. Puede ser integrada
                en el procesador o instalada como componente independiente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Tarjetas gráficas dedicadas</h3>
                <p>
                    Revisamos instalación, conexiones,
                    alimentación, ventiladores y comportamiento
                    de la tarjeta gráfica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Gráficos integrados</h3>
                <p>
                    Comprobamos las salidas de video disponibles
                    en la tarjeta madre y las funciones gráficas
                    proporcionadas por el procesador.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura de la GPU</h3>
                <p>
                    Evaluamos las temperaturas, ventilación
                    y comportamiento de la tarjeta gráfica
                    durante su funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Controladores gráficos</h3>
                <p>
                    Revisamos los controladores instalados,
                    compatibilidad, actualizaciones y posibles
                    conflictos de software.
                </p>
            </article>
        </div>
    </section>

    {{-- RESOLUCIÓN Y FRECUENCIA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CALIDAD DE IMAGEN</span>
            <h2>Resolución, frecuencia y configuración visual</h2>
            <p>
                Una configuración adecuada permite aprovechar
                las capacidades del monitor y obtener una imagen
                clara, estable y correctamente proporcionada.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📐</span>
                <h3>Resolución</h3>
                <p>
                    Revisamos configuraciones como HD, Full HD,
                    QHD y 4K, considerando la resolución nativa
                    y las capacidades del monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Frecuencia de actualización</h3>
                <p>
                    Comprobamos los hercios disponibles
                    y la configuración utilizada por el sistema
                    y el dispositivo de visualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎨</span>
                <h3>Configuración de colores</h3>
                <p>
                    Revisamos brillo, contraste, temperatura
                    de color y ajustes disponibles para mejorar
                    la visualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🪟</span>
                <h3>Escalado y orientación</h3>
                <p>
                    Comprobamos el tamaño del contenido,
                    orientación de pantalla y ajustes de escala
                    del sistema operativo.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCEDIMIENTO DE DIAGNÓSTICO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCESO TÉCNICO</span>
            <h2>¿Cómo realizamos la revisión de pantalla y video?</h2>
            <p>
                Seguimos una secuencia de comprobaciones para
                identificar el origen del problema y determinar
                las acciones recomendadas.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Registramos los síntomas reportados,
                    características del equipo y condiciones
                    en las que aparece la falla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Inspección visual</h3>
                <p>
                    Revisamos pantalla, monitor, cables,
                    conectores, puertos y posibles daños físicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Prueba de conexiones</h3>
                <p>
                    Comprobamos entradas de video,
                    conexiones y funcionamiento con
                    dispositivos compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Evaluación gráfica</h3>
                <p>
                    Revisamos la tarjeta gráfica,
                    gráficos integrados y controladores
                    relacionados con la salida de imagen.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Pruebas de visualización</h3>
                <p>
                    Comprobamos resolución, colores,
                    brillo, estabilidad y calidad
                    de la imagen mostrada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Identificación de la falla</h3>
                <p>
                    Analizamos los resultados para determinar
                    qué componente o configuración puede
                    estar relacionado con el problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Recomendación técnica</h3>
                <p>
                    Explicamos las alternativas disponibles,
                    como ajustes, reparación, sustitución
                    o actualización de componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Verificación final</h3>
                <p>
                    Realizamos pruebas para comprobar
                    la estabilidad de imagen después
                    de la intervención autorizada.
                </p>
            </article>
        </div>
    </section>

    {{-- PRUEBAS DE IMAGEN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROBACIONES</span>
            <h2>Pruebas funcionales de pantalla y video</h2>
            <p>
                Las pruebas permiten observar el comportamiento
                del sistema y verificar si los síntomas reportados
                continúan presentándose.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌈</span>
                <h3>Prueba de colores</h3>
                <p>
                    Comprobamos la representación de colores
                    básicos y posibles alteraciones visibles
                    en la pantalla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📐</span>
                <h3>Prueba de resolución</h3>
                <p>
                    Verificamos que la imagen se muestre
                    correctamente con resoluciones compatibles
                    con el dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Estabilidad de señal</h3>
                <p>
                    Comprobamos que la imagen no presente
                    interrupciones o pérdida de señal
                    durante el uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Prueba con otro monitor</h3>
                <p>
                    Cuando es posible, utilizamos otra pantalla
                    compatible para ayudar a diferenciar
                    una falla del monitor de una falla del equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDADO DEL EQUIPO</span>
            <h2>Recomendaciones para proteger tu pantalla</h2>
            <p>
                Los cuidados adecuados ayudan a conservar
                la pantalla y evitar daños relacionados
                con golpes, presión, suciedad o conexiones.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧼</span>
                <h3>Limpieza adecuada</h3>
                <p>
                    Utiliza materiales suaves y productos
                    apropiados para pantallas. Evita aplicar
                    líquidos directamente sobre el panel.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Evita golpes y presión</h3>
                <p>
                    No coloques objetos pesados sobre
                    monitores o laptops y evita presionar
                    las superficies de visualización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Cuida los cables</h3>
                <p>
                    Evita doblar excesivamente los cables,
                    tirar de los conectores o forzar
                    los puertos de video.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Evita temperaturas extremas</h3>
                <p>
                    Mantén los equipos en espacios adecuados
                    y evita la exposición directa al sol
                    o a fuentes intensas de calor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Configura correctamente</h3>
                <p>
                    Utiliza resoluciones y frecuencias
                    compatibles con las especificaciones
                    del monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Mantén los controladores actualizados</h3>
                <p>
                    Instala controladores gráficos compatibles
                    y actualizaciones confiables para mejorar
                    la estabilidad del sistema.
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
                Algunas respuestas para comprender los problemas
                más comunes relacionados con la pantalla y la imagen.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi monitor dice sin señal?</h3>
                <p>
                    Puede deberse a un cable desconectado,
                    una entrada incorrecta, una salida gráfica
                    inactiva o una falla en algún componente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué aparecen líneas en mi pantalla?</h3>
                <p>
                    Pueden estar relacionadas con daños
                    del panel, conexiones internas, cable
                    de video o tarjeta gráfica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Una pantalla negra significa que está dañada?</h3>
                <p>
                    No necesariamente. También puede existir
                    un problema de señal, memoria, tarjeta gráfica
                    o configuración del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se puede reparar una pantalla rota?</h3>
                <p>
                    Depende del dispositivo, tipo de daño
                    y disponibilidad de repuestos. En ocasiones
                    es necesario sustituir el panel completo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi imagen parpadea?</h3>
                <p>
                    Puede estar relacionado con cables,
                    frecuencia de actualización, controladores,
                    alimentación o el propio monitor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo conectar dos monitores?</h3>
                <p>
                    Sí, siempre que la computadora y la tarjeta
                    gráfica tengan salidas compatibles
                    y capacidad para admitir las pantallas.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>Diagnóstico enfocado en la calidad de imagen</h2>
            <p>
                Cada pantalla y sistema gráfico tiene características
                diferentes. Por eso, revisamos los síntomas y
                las condiciones del equipo antes de recomendar
                cualquier intervención.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Evaluación detallada</h3>
                <p>
                    Analizamos los síntomas y realizamos
                    comprobaciones para orientar el diagnóstico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Información clara</h3>
                <p>
                    Explicamos los posibles problemas
                    y las alternativas de solución disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Verificación funcional</h3>
                <p>
                    Comprobamos la imagen y las conexiones
                    relacionadas con el servicio realizado.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu computadora presenta problemas de imagen?</h2>
        <p>
            Si tu pantalla parpadea, muestra líneas, presenta
            colores extraños o no recibe señal, solicita una revisión.
            En PSJPROS podemos orientarte sobre el diagnóstico
            y las posibles soluciones para tu equipo.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection



@extends('layouts.app')

@section('title', 'Revisión de teclado y periféricos')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Revisión de teclado y periféricos</h1>
        <p class="psj-extra-subtitulo">
            Recupera el control, la precisión y la comodidad de uso de tus dispositivos.
        </p>
        <p>
            En PSJPROS revisamos teclados, mouse, impresoras,
            cámaras web, audífonos, bocinas y otros accesorios.
            Comprobamos sus conexiones, configuración, compatibilidad
            y funcionamiento para identificar problemas que afecten
            la experiencia de uso de tu computadora.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SERVICIO ESPECIALIZADO</span>
            <h2>¿Qué son los periféricos de una computadora?</h2>
            <p>
                Los periféricos son dispositivos que se conectan
                a una computadora para permitir la entrada de datos,
                mostrar información, reproducir sonido o realizar
                diferentes actividades. Su correcto funcionamiento
                facilita la comunicación entre el usuario y el equipo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Dispositivos de entrada</h3>
                <p>
                    Permiten introducir información y comandos.
                    Algunos ejemplos son teclados, mouse,
                    micrófonos, escáneres y cámaras web.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Dispositivos de salida</h3>
                <p>
                    Presentan información procesada por la computadora.
                    Entre ellos se encuentran monitores, impresoras,
                    bocinas y audífonos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Dispositivos de entrada y salida</h3>
                <p>
                    Algunos periféricos pueden enviar y recibir
                    información, como las pantallas táctiles
                    y determinados dispositivos de comunicación.
                </p>
            </article>
        </div>
    </section>

    {{-- TECLADOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>DISPOSITIVOS DE ESCRITURA</span>
            <h2>Revisión y diagnóstico de teclados</h2>
            <p>
                El teclado permite introducir texto, números
                y comandos. Revisamos su respuesta, conexión
                y configuración para detectar problemas
                que dificulten su utilización.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Teclados mecánicos</h3>
                <p>
                    Revisamos interruptores individuales,
                    respuesta de las teclas, iluminación,
                    conexiones y funcionamiento de sus controles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔠</span>
                <h3>Teclados de membrana</h3>
                <p>
                    Comprobamos la respuesta de las teclas,
                    posibles fallas de contacto, suciedad
                    y funcionamiento general del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📡</span>
                <h3>Teclados inalámbricos</h3>
                <p>
                    Revisamos baterías, receptores USB,
                    emparejamiento Bluetooth y estabilidad
                    de la conexión con la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💡</span>
                <h3>Iluminación RGB</h3>
                <p>
                    Comprobamos la iluminación, efectos disponibles,
                    controles y configuración mediante el software
                    compatible con el modelo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌎</span>
                <h3>Distribución del teclado</h3>
                <p>
                    Revisamos la configuración de idioma
                    y distribución para evitar que las teclas
                    escriban caracteres diferentes a los esperados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza del teclado</h3>
                <p>
                    Evaluamos la acumulación de polvo y suciedad
                    que pueda afectar el movimiento o la respuesta
                    de las teclas.
                </p>
            </article>
        </div>
    </section>

    {{-- MOUSE --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONTROL Y PRECISIÓN</span>
            <h2>Revisión de mouse y dispositivos apuntadores</h2>
            <p>
                El mouse permite controlar el cursor y ejecutar
                acciones en el sistema. Una falla puede afectar
                la precisión, velocidad y comodidad de trabajo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖱️</span>
                <h3>Mouse con cable</h3>
                <p>
                    Revisamos el cable, conector USB, botones,
                    rueda de desplazamiento y respuesta
                    del sensor óptico o láser.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📡</span>
                <h3>Mouse inalámbrico</h3>
                <p>
                    Comprobamos baterías, receptor inalámbrico,
                    conexión Bluetooth y posibles interrupciones
                    durante el movimiento del cursor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Mouse para videojuegos</h3>
                <p>
                    Revisamos botones adicionales, sensibilidad,
                    DPI, iluminación y configuración del software
                    del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Precisión del cursor</h3>
                <p>
                    Comprobamos movimientos irregulares,
                    saltos del cursor, retrasos y problemas
                    relacionados con la superficie de uso.
                </p>
            </article>
        </div>
    </section>

    {{-- OTROS PERIFÉRICOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ACCESORIOS Y DISPOSITIVOS</span>
            <h2>Revisión de otros periféricos</h2>
            <p>
                También comprobamos otros accesorios que amplían
                las funciones de la computadora y permiten realizar
                actividades de comunicación, impresión y entretenimiento.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🖨️</span>
                <h3>Impresoras</h3>
                <p>
                    Revisamos conexiones, reconocimiento del dispositivo,
                    controladores, configuración y comunicación
                    con la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📷</span>
                <h3>Cámaras web</h3>
                <p>
                    Comprobamos imagen, conexión USB, permisos
                    del sistema y reconocimiento por aplicaciones
                    de videollamadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎧</span>
                <h3>Audífonos</h3>
                <p>
                    Evaluamos reproducción de audio, micrófono,
                    conectores, controles y funcionamiento
                    de modelos inalámbricos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔊</span>
                <h3>Bocinas</h3>
                <p>
                    Revisamos alimentación, conexiones,
                    configuración de salida y calidad
                    de reproducción de sonido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎮</span>
                <h3>Controles de videojuegos</h3>
                <p>
                    Comprobamos botones, palancas, vibración,
                    conexión por cable o Bluetooth y reconocimiento
                    en aplicaciones compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Unidades externas</h3>
                <p>
                    Revisamos memorias USB, discos externos
                    y lectores de tarjetas para comprobar
                    su conexión y reconocimiento.
                </p>
            </article>
        </div>
    </section>

    {{-- TIPOS DE CONEXIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONECTIVIDAD</span>
            <h2>Tipos de conexiones de periféricos</h2>
            <p>
                Cada dispositivo puede utilizar una conexión
                diferente. Identificarla correctamente ayuda
                a resolver problemas de reconocimiento
                y comunicación.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>USB</h3>
                <p>
                    Revisamos conexiones USB utilizadas por teclados,
                    mouse, impresoras, cámaras, memorias y otros
                    accesorios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📶</span>
                <h3>Bluetooth</h3>
                <p>
                    Comprobamos el emparejamiento, reconocimiento
                    y estabilidad de los dispositivos inalámbricos
                    compatibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📡</span>
                <h3>Receptor inalámbrico</h3>
                <p>
                    Revisamos los pequeños receptores USB
                    utilizados por determinados teclados,
                    mouse y accesorios.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎧</span>
                <h3>Conectores de audio</h3>
                <p>
                    Evaluamos conexiones de micrófono,
                    audífonos y bocinas para identificar
                    problemas de entrada o salida de sonido.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Conexión de red</h3>
                <p>
                    Revisamos dispositivos periféricos
                    que requieren comunicación por red
                    para funcionar correctamente.
                </p>
            </article>
        </div>
    </section>

    {{-- FALLAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE FALLAS</span>
            <h2>Problemas frecuentes en teclados y periféricos</h2>
            <p>
                Algunos síntomas permiten identificar
                qué dispositivo necesita una revisión
                más detallada.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⌨️</span>
                <h3>Teclas que no responden</h3>
                <p>
                    Algunas teclas no registran pulsaciones
                    o requieren demasiada presión para funcionar.
                    Puede deberse a suciedad, desgaste o fallas internas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔠</span>
                <h3>Caracteres incorrectos</h3>
                <p>
                    El teclado escribe símbolos diferentes
                    a los esperados debido a configuraciones
                    de idioma o distribución.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖱️</span>
                <h3>Mouse que no responde</h3>
                <p>
                    El cursor no se mueve, los botones
                    no funcionan o el dispositivo pierde
                    conexión durante el uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📡</span>
                <h3>Desconexiones inalámbricas</h3>
                <p>
                    El dispositivo se desconecta repetidamente
                    por batería baja, interferencias,
                    emparejamiento o problemas del receptor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎧</span>
                <h3>Problemas de sonido</h3>
                <p>
                    Los audífonos o bocinas no reproducen
                    sonido, presentan interferencias
                    o no son reconocidos por el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖨️</span>
                <h3>Impresora no reconocida</h3>
                <p>
                    La computadora no detecta la impresora
                    o presenta errores relacionados con
                    la conexión y sus controladores.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Puertos USB defectuosos</h3>
                <p>
                    Algunos dispositivos no reciben energía
                    o no son reconocidos al conectarse
                    a determinados puertos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Reconocimiento intermitente</h3>
                <p>
                    El periférico funciona algunas veces
                    y deja de responder sin una causa
                    aparente durante su utilización.
                </p>
            </article>
        </div>
    </section>

    {{-- CONFIGURACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONFIGURACIÓN DEL SISTEMA</span>
            <h2>Configuración de teclados y dispositivos</h2>
            <p>
                La configuración adecuada permite aprovechar
                las funciones de cada periférico y adaptarlo
                a las necesidades del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌎</span>
                <h3>Idioma y distribución</h3>
                <p>
                    Configuramos la distribución del teclado,
                    idioma de escritura y opciones regionales
                    disponibles en el sistema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Velocidad del cursor</h3>
                <p>
                    Ajustamos velocidad, sensibilidad,
                    desplazamiento y opciones de precisión
                    del mouse según las preferencias del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔊</span>
                <h3>Entrada y salida de audio</h3>
                <p>
                    Seleccionamos dispositivos de reproducción
                    y grabación para utilizar correctamente
                    micrófonos, audífonos y bocinas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📷</span>
                <h3>Permisos de dispositivos</h3>
                <p>
                    Comprobamos los permisos de cámara,
                    micrófono y otros periféricos utilizados
                    por las aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Controladores</h3>
                <p>
                    Revisamos los controladores necesarios
                    para que el sistema operativo reconozca
                    y utilice correctamente los dispositivos.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPATIBILIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPATIBILIDAD TECNOLÓGICA</span>
            <h2>Compatibilidad con computadoras y sistemas operativos</h2>
            <p>
                Antes de conectar o adquirir un accesorio,
                es importante verificar que sus características
                sean compatibles con el equipo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Compatibilidad con Windows</h3>
                <p>
                    Comprobamos el reconocimiento de dispositivos,
                    disponibilidad de controladores y configuración
                    en versiones compatibles de Windows.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🐧</span>
                <h3>Compatibilidad con Linux</h3>
                <p>
                    Revisamos el soporte del dispositivo,
                    reconocimiento del sistema y disponibilidad
                    de herramientas necesarias para utilizarlo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Puertos disponibles</h3>
                <p>
                    Verificamos si la computadora cuenta
                    con las conexiones necesarias para
                    el funcionamiento del accesorio.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Requisitos del fabricante</h3>
                <p>
                    Consideramos especificaciones, software,
                    alimentación y requisitos indicados
                    para cada modelo.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESO DE REVISIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCEDIMIENTO TÉCNICO</span>
            <h2>¿Cómo realizamos la revisión de periféricos?</h2>
            <p>
                Seguimos una secuencia de comprobaciones para
                identificar la causa de los problemas
                y determinar las acciones necesarias.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del dispositivo</h3>
                <p>
                    Identificamos el modelo, tipo de conexión
                    y problema reportado por el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Inspección física</h3>
                <p>
                    Revisamos cables, conectores, botones,
                    superficies y posibles daños visibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Prueba de conexión</h3>
                <p>
                    Comprobamos el puerto, receptor inalámbrico
                    o conexión Bluetooth utilizada por el dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Prueba funcional</h3>
                <p>
                    Verificamos botones, teclas, movimiento,
                    sonido, imagen o las funciones correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Revisión de configuración</h3>
                <p>
                    Analizamos ajustes del sistema operativo,
                    permisos y controladores relacionados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Diagnóstico</h3>
                <p>
                    Identificamos las posibles causas
                    y explicamos las alternativas de solución.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Intervención autorizada</h3>
                <p>
                    Realizamos los ajustes o procedimientos
                    acordados para recuperar el funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Verificación final</h3>
                <p>
                    Comprobamos que el dispositivo responda
                    correctamente y comunicamos los resultados.
                </p>
            </article>
        </div>
    </section>

    {{-- LIMPIEZA Y MANTENIMIENTO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDADO DE LOS ACCESORIOS</span>
            <h2>Limpieza y mantenimiento de periféricos</h2>
            <p>
                El polvo, la humedad y el uso constante pueden
                afectar el funcionamiento y apariencia
                de los dispositivos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza de teclados</h3>
                <p>
                    Revisamos suciedad entre las teclas
                    y recomendamos métodos de limpieza
                    apropiados para cada tipo de teclado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖱️</span>
                <h3>Limpieza de mouse</h3>
                <p>
                    Comprobamos la superficie, botones,
                    rueda y sensor para evitar que
                    la suciedad afecte su precisión.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🎧</span>
                <h3>Cuidado de audífonos</h3>
                <p>
                    Revisamos almohadillas, conectores,
                    cables y superficies de contacto,
                    evitando productos que puedan dañarlos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Conservación de cables</h3>
                <p>
                    Recomendamos evitar dobleces excesivos,
                    tirones y tensión sobre conectores
                    y puertos de los dispositivos.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RECOMENDACIONES</span>
            <h2>Consejos para prolongar la vida útil de tus periféricos</h2>
            <p>
                Los cuidados adecuados ayudan a conservar
                los accesorios y reducir problemas
                durante su utilización cotidiana.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💧</span>
                <h3>Evita líquidos</h3>
                <p>
                    Mantén bebidas y líquidos alejados
                    de teclados, mouse y otros accesorios
                    electrónicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Revisa las baterías</h3>
                <p>
                    Comprueba periódicamente la carga
                    de los dispositivos inalámbricos
                    y utiliza baterías adecuadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧼</span>
                <h3>Mantén la limpieza</h3>
                <p>
                    Limpia los accesorios con materiales
                    apropiados y evita aplicar líquidos
                    directamente sobre sus componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Desconecta correctamente</h3>
                <p>
                    Evita tirar de los cables y desconecta
                    los dispositivos sujetando el conector
                    cuando sea necesario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Almacena adecuadamente</h3>
                <p>
                    Guarda los accesorios en lugares
                    limpios, secos y protegidos de golpes
                    cuando no estén en uso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Utiliza software confiable</h3>
                <p>
                    Instala controladores y aplicaciones
                    desde fuentes confiables y compatibles
                    con el dispositivo.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre teclados y periféricos</h2>
            <p>
                Respuestas a algunas de las dudas más habituales
                relacionadas con el uso y funcionamiento
                de los accesorios de computadora.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi teclado no escribe?</h3>
                <p>
                    Puede existir un problema de conexión,
                    configuración, controlador, suciedad
                    o daño físico en el teclado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi mouse se desconecta?</h3>
                <p>
                    Puede deberse a baterías bajas,
                    interferencias, un receptor defectuoso
                    o problemas en el puerto USB.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Todos los teclados son compatibles?</h3>
                <p>
                    Muchos utilizan conexiones estándar,
                    pero algunas funciones especiales requieren
                    software o compatibilidad específica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Se puede conectar un mouse Bluetooth?</h3>
                <p>
                    Sí, si la computadora dispone de Bluetooth
                    compatible o utiliza un adaptador apropiado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi computadora no reconoce una impresora?</h3>
                <p>
                    Puede existir un problema de conexión,
                    configuración, controlador o comunicación
                    entre los dispositivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Es posible reparar un periférico?</h3>
                <p>
                    Depende del tipo de dispositivo,
                    la naturaleza de la falla y la disponibilidad
                    de componentes de reemplazo.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>Atención enfocada en el funcionamiento de tus dispositivos</h2>
            <p>
                Cada periférico tiene características y funciones
                diferentes. Por eso, buscamos identificar
                sus necesidades antes de recomendar una solución.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Revisión detallada</h3>
                <p>
                    Comprobamos conexiones, configuración
                    y funcionamiento para orientar el diagnóstico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Orientación clara</h3>
                <p>
                    Explicamos los problemas encontrados
                    y las alternativas disponibles para solucionarlos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Pruebas funcionales</h3>
                <p>
                    Verificamos las funciones relacionadas
                    con el servicio y el comportamiento
                    del dispositivo.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu teclado o algún periférico presenta fallas?</h2>
        <p>
            Cuéntanos qué dispositivo utilizas y qué problema
            presenta. En PSJPROS podemos orientarte sobre
            la revisión, configuración o posible solución
            que necesita tu accesorio.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection


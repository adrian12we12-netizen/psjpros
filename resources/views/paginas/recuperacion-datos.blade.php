
@extends('layouts.app')

@section('title', 'Recuperación y respaldo de datos')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Recuperación y respaldo de datos</h1>
        <p class="psj-extra-subtitulo">
            Protege tus archivos importantes y encuentra soluciones
            cuando tu información se encuentra en riesgo.
        </p>
        <p>
            Evaluamos las opciones de respaldo o recuperación según
            el estado del dispositivo y la unidad de almacenamiento.
            Nuestro objetivo es ayudarte a proteger tus documentos,
            fotografías, proyectos y archivos personales.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Qué es la recuperación y el respaldo de datos?</h2>
            <p>
                Son procedimientos que permiten proteger información
                importante y evaluar las posibilidades de recuperar
                archivos que han dejado de estar disponibles.
            </p>
        </div>

        <p>
            La información digital es uno de los recursos más importantes
            de cualquier computadora. En ella almacenamos documentos,
            fotografías, videos, trabajos escolares, proyectos profesionales,
            bases de datos y archivos personales.
        </p>

        <p>
            Sin embargo, diferentes situaciones pueden provocar la pérdida
            de información: fallas en discos duros, daños en unidades SSD,
            eliminación accidental, errores del sistema, virus informáticos
            o problemas durante una actualización.
        </p>

        <p>
            En PSJPROS revisamos el estado del dispositivo y orientamos
            sobre las alternativas disponibles para respaldar o intentar
            recuperar los archivos, tomando precauciones para evitar
            daños adicionales.
        </p>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Evaluación del almacenamiento</h3>
                <p>
                    Revisamos discos duros, unidades SSD y dispositivos
                    externos para identificar posibles fallas o problemas
                    de acceso a la información.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Respaldo preventivo</h3>
                <p>
                    Ayudamos a preparar copias de seguridad de documentos,
                    fotografías y archivos importantes para reducir
                    el riesgo de pérdida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Orientación de recuperación</h3>
                <p>
                    Analizamos las condiciones del almacenamiento
                    y las posibilidades de recuperar información
                    cuando se presentan problemas.
                </p>
            </article>
        </div>
    </section>

    {{-- IMPORTANCIA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROTEGE TU INFORMACIÓN</span>
            <h2>¿Por qué es importante respaldar tus datos?</h2>
            <p>
                Una copia de seguridad puede marcar la diferencia
                cuando ocurre una falla o un incidente inesperado.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📁</span>
                <h3>Protección de documentos</h3>
                <p>
                    Conserva copias de trabajos, contratos, proyectos,
                    archivos administrativos y documentos personales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📸</span>
                <h3>Conservación de recuerdos</h3>
                <p>
                    Protege fotografías, videos y archivos familiares
                    que pueden ser difíciles o imposibles de reemplazar.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💼</span>
                <h3>Continuidad del trabajo</h3>
                <p>
                    Permite contar con copias de información importante
                    para reducir interrupciones en actividades escolares
                    y profesionales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Protección ante incidentes</h3>
                <p>
                    Ayuda a disminuir el impacto de fallas de hardware,
                    errores humanos, malware y otros problemas.
                </p>
            </article>
        </div>
    </section>

    {{-- CAUSAS DE PÉRDIDA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>Principales causas de pérdida de información</h2>
            <p>
                Conocer los riesgos permite tomar medidas para proteger
                los archivos antes de que ocurra un problema.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Fallas de almacenamiento</h3>
                <p>
                    Los discos duros y las unidades SSD pueden presentar
                    daños electrónicos, desgaste o errores que impiden
                    acceder a los archivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🗑️</span>
                <h3>Eliminación accidental</h3>
                <p>
                    Los documentos pueden eliminarse por error,
                    vaciarse de la papelera o desaparecer durante
                    una operación de limpieza.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🦠</span>
                <h3>Virus y ransomware</h3>
                <p>
                    Algunos programas maliciosos pueden dañar,
                    modificar, bloquear o cifrar archivos importantes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Interrupciones eléctricas</h3>
                <p>
                    Un apagado inesperado mientras se guardan datos
                    puede provocar errores o daños en archivos
                    y sistemas de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Errores del sistema operativo</h3>
                <p>
                    Los problemas de arranque, las fallas del sistema
                    o las configuraciones dañadas pueden impedir
                    acceder normalmente a los documentos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💧</span>
                <h3>Daños físicos</h3>
                <p>
                    Golpes, humedad, temperaturas elevadas y otros
                    accidentes pueden afectar los dispositivos
                    donde se almacena la información.
                </p>
            </article>
        </div>
    </section>

    {{-- DISPOSITIVOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>UNIDADES DE ALMACENAMIENTO</span>
            <h2>Dispositivos que podemos evaluar</h2>
            <p>
                Cada dispositivo tiene características distintas
                y requiere una revisión adecuada.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💽</span>
                <h3>Discos duros HDD</h3>
                <p>
                    Revisamos unidades mecánicas que pueden presentar
                    sectores defectuosos, problemas de lectura,
                    ruidos inusuales o fallas de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Unidades SSD</h3>
                <p>
                    Evaluamos unidades de estado sólido que pueden
                    presentar errores electrónicos, problemas
                    de reconocimiento o fallas de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Memorias USB</h3>
                <p>
                    Revisamos dispositivos portátiles que presentan
                    errores de formato, archivos inaccesibles
                    o problemas de reconocimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📷</span>
                <h3>Tarjetas de memoria</h3>
                <p>
                    Evaluamos tarjetas utilizadas en cámaras,
                    teléfonos y otros dispositivos cuando
                    los archivos dejan de estar disponibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Almacenamiento de laptops</h3>
                <p>
                    Revisamos unidades internas de computadoras
                    portátiles para identificar problemas de acceso
                    o funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">☁️</span>
                <h3>Almacenamiento en la nube</h3>
                <p>
                    Orientamos sobre la organización, sincronización
                    y recuperación de archivos disponibles en servicios
                    de almacenamiento en línea.
                </p>
            </article>
        </div>
    </section>

    {{-- RESPALDOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COPIAS DE SEGURIDAD</span>
            <h2>Tipos de respaldo de información</h2>
            <p>
                Existen diferentes formas de conservar copias
                de tus documentos y archivos importantes.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Respaldo en disco externo</h3>
                <p>
                    Consiste en copiar archivos a un disco duro externo
                    o una unidad SSD portátil para conservar una copia
                    independiente de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Respaldo en memoria USB</h3>
                <p>
                    Permite guardar documentos y archivos seleccionados
                    en un dispositivo portátil para transportarlos
                    o conservar una copia adicional.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">☁️</span>
                <h3>Respaldo en la nube</h3>
                <p>
                    Utiliza servicios en línea para almacenar archivos
                    y acceder a ellos desde diferentes dispositivos,
                    según la configuración de la cuenta.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Respaldo automático</h3>
                <p>
                    Permite programar copias periódicas para conservar
                    versiones recientes de los documentos sin depender
                    únicamente de operaciones manuales.
                </p>
            </article>
        </div>

        <div class="psj-extra-destacado">
            <h2>La regla 3-2-1 para proteger tus archivos</h2>
            <p>
                Una recomendación ampliamente utilizada consiste en conservar
                tres copias de la información, utilizar dos tipos diferentes
                de almacenamiento y mantener una copia en una ubicación distinta.
                Esto ayuda a reducir el riesgo de perder todos los respaldos
                por un mismo incidente.
            </p>
        </div>
    </section>

    {{-- TIPOS DE RESPALDO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>MÉTODOS DE RESPALDO</span>
            <h2>Formas de realizar copias de seguridad</h2>
            <p>
                El método adecuado depende de la cantidad de información,
                la frecuencia de cambios y las necesidades del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>Respaldo completo</h3>
                <p>
                    Consiste en copiar todos los archivos seleccionados
                    para contar con una copia integral de la información.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respaldo incremental</h3>
                <p>
                    Guarda los cambios realizados desde el último respaldo,
                    lo que puede reducir el espacio necesario para
                    las copias posteriores.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respaldo diferencial</h3>
                <p>
                    Conserva los cambios realizados desde el último
                    respaldo completo, facilitando la recuperación
                    de versiones recientes.
                </p>
            </article>
        </div>
    </section>

    {{-- RECUPERACIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RECUPERACIÓN DE ARCHIVOS</span>
            <h2>¿Cómo se intenta recuperar la información?</h2>
            <p>
                El procedimiento depende de la causa de pérdida
                y del estado físico y lógico del dispositivo.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Evaluación inicial</h3>
                <p>
                    Identificamos el tipo de dispositivo, los síntomas
                    y las circunstancias en las que se perdió
                    el acceso a los archivos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📂</span>
                <h3>Búsqueda de archivos</h3>
                <p>
                    Cuando las condiciones lo permiten, se utilizan
                    herramientas especializadas para localizar
                    información que todavía pueda recuperarse.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Extracción de información</h3>
                <p>
                    Los archivos recuperables se copian a otro medio
                    de almacenamiento para evitar sobrescribir
                    los datos originales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✅</span>
                <h3>Verificación de archivos</h3>
                <p>
                    Comprobamos, cuando es posible, que los documentos
                    recuperados puedan abrirse y utilizarse correctamente.
                </p>
            </article>
        </div>

        <div class="psj-extra-destacado">
            <h2>Importante si perdiste información</h2>
            <p>
                Evita guardar nuevos archivos, instalar programas
                o formatear la unidad afectada. Estas acciones pueden
                sobrescribir información que todavía podría recuperarse.
                Si el disco presenta ruidos mecánicos, golpes o daños físicos,
                apaga el equipo y solicita una evaluación especializada.
            </p>
        </div>
    </section>

    {{-- PROCESO DE SERVICIO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>NUESTRO PROCEDIMIENTO</span>
            <h2>¿Cómo trabajamos en PSJPROS?</h2>
            <p>
                Seguimos un proceso organizado para evaluar el problema
                y determinar las alternativas disponibles.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del dispositivo</h3>
                <p>
                    Recopilamos información sobre el equipo,
                    el almacenamiento y los archivos que se necesitan proteger.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Revisamos el estado del dispositivo y buscamos
                    posibles causas del problema.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Evaluación de alternativas</h3>
                <p>
                    Determinamos si conviene realizar un respaldo,
                    una recuperación lógica o solicitar atención
                    especializada para daños físicos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Autorización del procedimiento</h3>
                <p>
                    Explicamos las acciones propuestas y los riesgos
                    antes de realizar cambios en el dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Respaldo o recuperación</h3>
                <p>
                    Realizamos el procedimiento autorizado según
                    las condiciones del almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Verificación</h3>
                <p>
                    Comprobamos los archivos disponibles y revisamos
                    el resultado del procedimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Entrega de información</h3>
                <p>
                    Orientamos sobre la entrega y conservación
                    de los archivos respaldados o recuperados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Recomendaciones preventivas</h3>
                <p>
                    Proporcionamos sugerencias para mantener copias
                    de seguridad y evitar futuras pérdidas.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD Y PRIVACIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SEGURIDAD DE LA INFORMACIÓN</span>
            <h2>Privacidad y cuidado de tus archivos</h2>
            <p>
                La información personal y profesional debe manejarse
                con responsabilidad durante cualquier procedimiento técnico.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Confidencialidad</h3>
                <p>
                    Es importante limitar el acceso a los archivos
                    al personal autorizado para realizar el servicio.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔑</span>
                <h3>Acceso controlado</h3>
                <p>
                    Recomendamos proteger las copias de seguridad
                    mediante contraseñas y permisos adecuados cuando
                    el medio de almacenamiento lo permita.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Almacenamiento seguro</h3>
                <p>
                    Conserva los respaldos en lugares protegidos
                    de golpes, humedad, temperaturas extremas
                    y accesos no autorizados.
                </p>
            </article>
        </div>
    </section>

    {{-- RECOMENDACIONES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>BUENAS PRÁCTICAS</span>
            <h2>Consejos para evitar perder tus archivos</h2>
            <p>
                Adoptar hábitos de respaldo puede ayudarte a conservar
                tu información durante más tiempo.
            </p>
        </div>

        <div class="psj-card">
            <ul>
                <li>Realiza copias de seguridad de manera periódica.</li>
                <li>Conserva una copia de tus documentos en otro dispositivo.</li>
                <li>Utiliza almacenamiento en la nube cuando sea conveniente.</li>
                <li>Comprueba que los respaldos puedan abrirse correctamente.</li>
                <li>Evita desconectar memorias USB o discos externos mientras transfieres archivos.</li>
                <li>Protege tus dispositivos contra golpes, humedad y temperaturas elevadas.</li>
                <li>Mantén actualizado el sistema operativo y las herramientas de seguridad.</li>
                <li>Organiza tus documentos para identificar fácilmente los archivos importantes.</li>
                <li>No guardes todas las copias de seguridad en el mismo equipo.</li>
                <li>Revisa periódicamente el estado de tus unidades de almacenamiento.</li>
            </ul>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes</h2>
            <p>
                Conoce las respuestas a algunas dudas comunes
                sobre la recuperación y el respaldo de datos.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <h3>¿Se pueden recuperar archivos eliminados?</h3>
                <p>
                    En algunos casos sí. Las posibilidades dependen
                    del dispositivo, del tiempo transcurrido y de si
                    la información fue sobrescrita.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se puede recuperar un disco duro dañado?</h3>
                <p>
                    Depende del tipo de daño. Las fallas lógicas
                    pueden permitir ciertos procedimientos de recuperación.
                    Los daños físicos pueden requerir un laboratorio
                    especializado y no siempre son recuperables.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo recuperar archivos de una memoria USB?</h3>
                <p>
                    Es posible en determinados casos, como errores
                    de formato o eliminación accidental, siempre
                    que los datos no hayan sido sobrescritos.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tarda la recuperación?</h3>
                <p>
                    El tiempo depende de la capacidad del dispositivo,
                    el tipo de falla, la cantidad de información
                    y la complejidad del procedimiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿El respaldo ocupa mucho espacio?</h3>
                <p>
                    Depende de la cantidad y el tamaño de los archivos.
                    Se puede elegir un dispositivo o servicio con
                    capacidad adecuada a las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿La recuperación está garantizada?</h3>
                <p>
                    No. Ningún procedimiento garantiza recuperar
                    todos los archivos. Primero es necesario evaluar
                    el estado del dispositivo y las condiciones de pérdida.
                </p>
            </article>
        </div>
    </section>

    {{-- CIERRE --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¡No pongas en riesgo tu información!</h2>
        <p>
            Tus documentos, fotografías y proyectos merecen protección.
            En PSJPROS podemos orientarte para realizar respaldos
            preventivos o evaluar las posibilidades de recuperación
            de tus archivos.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
        <a class="psj-boton" href="{{ route('contacto') }}">Contactar con PSJPROS</a>
    </section>

</div>
@endsection


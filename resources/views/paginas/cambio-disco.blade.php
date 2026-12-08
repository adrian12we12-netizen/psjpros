
@extends('layouts.app')

@section('title', 'Cambio de disco duro o SSD')

@section('content')
<div class="psj-pagina-extra">

    {{-- =====================================================
         1. ENCABEZADO PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h1>Cambio de disco duro o SSD</h1>

        <p class="psj-extra-subtitulo">
            Más capacidad, mayor velocidad y mejor respuesta
            para el almacenamiento de tu computadora.
        </p>

        <p>
            Revisamos el estado de la unidad, identificamos posibles
            fallas y evaluamos las opciones de sustitución, ampliación
            o migración de información.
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
            <span>CONOCE EL SERVICIO</span>

            <h2>¿En qué consiste el cambio de disco duro o SSD?</h2>

            <p>
                Consiste en retirar una unidad de almacenamiento existente
                e instalar otra que permita mejorar la capacidad,
                solucionar problemas o adaptar la computadora
                a las necesidades actuales del usuario.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Mayor velocidad</h3>
                <p>
                    Sustituir un disco duro mecánico por una unidad SSD
                    puede reducir considerablemente los tiempos de inicio
                    del sistema operativo y la apertura de aplicaciones.
                </p>
                <p>
                    La mejora también depende del procesador,
                    la memoria RAM y las características generales
                    de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Más almacenamiento</h3>
                <p>
                    Una unidad de mayor capacidad permite guardar
                    documentos, fotografías, videos, programas,
                    proyectos y otros archivos sin depender
                    de un espacio demasiado limitado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">♻</span>
                <h3>Recuperación del funcionamiento</h3>
                <p>
                    Cuando una unidad presenta errores o daños,
                    su sustitución puede ayudar a recuperar
                    el funcionamiento normal del equipo,
                    siempre que los demás componentes estén en buenas condiciones.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         3. TIPOS DE UNIDADES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>TIPOS DE ALMACENAMIENTO</span>

            <h2>¿Qué tipos de discos existen?</h2>

            <p>
                Existen diferentes tecnologías de almacenamiento.
                Cada una tiene características particulares
                que deben considerarse antes de elegir una unidad nueva.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Disco duro HDD</h3>
                <p>
                    Utiliza platos magnéticos y componentes mecánicos
                    para almacenar información. Es una alternativa
                    que puede ofrecer grandes capacidades de almacenamiento.
                </p>
                <p>
                    Su velocidad suele ser inferior a la de las unidades SSD,
                    y sus partes móviles requieren un manejo cuidadoso.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Unidad SSD SATA</h3>
                <p>
                    Utiliza memoria flash para guardar información
                    y se conecta mediante una interfaz SATA.
                    No contiene piezas mecánicas móviles.
                </p>
                <p>
                    Es una opción frecuente para mejorar equipos
                    que anteriormente utilizaban discos duros tradicionales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🚀</span>
                <h3>Unidad SSD NVMe</h3>
                <p>
                    Utiliza el protocolo NVMe, generalmente mediante
                    una conexión PCI Express, para ofrecer velocidades
                    de transferencia elevadas.
                </p>
                <p>
                    Su instalación depende de que la tarjeta madre
                    cuente con una ranura M.2 compatible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Discos externos</h3>
                <p>
                    Son unidades que se conectan mediante USB
                    u otras interfaces para guardar información,
                    transportar archivos y realizar respaldos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Unidades de diferentes capacidades</h3>
                <p>
                    Existen unidades de distintas capacidades.
                    La elección depende de la cantidad de información
                    que se necesita almacenar y del presupuesto disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Almacenamiento para laptops</h3>
                <p>
                    Las computadoras portátiles pueden utilizar
                    unidades de 2.5 pulgadas, M.2 u otros formatos.
                    Es necesario identificar el modelo antes de comprar.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         4. SEÑALES DE FALLA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>IDENTIFICA LOS PROBLEMAS</span>

            <h2>Señales de que tu disco necesita revisión</h2>

            <p>
                Las unidades de almacenamiento pueden presentar
                diferentes síntomas cuando comienzan a fallar.
                Identificarlos a tiempo ayuda a tomar precauciones
                para proteger la información.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⏱</span>
                <h3>Computadora demasiado lenta</h3>
                <p>
                    El sistema tarda mucho en iniciar, los programas
                    demoran en abrir o las operaciones de lectura
                    y escritura presentan retrasos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠</span>
                <h3>Errores de lectura</h3>
                <p>
                    Aparecen mensajes que indican que algunos archivos
                    no pueden abrirse, guardarse o copiarse correctamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>
                <h3>Archivos desaparecidos</h3>
                <p>
                    Algunos documentos dejan de aparecer,
                    presentan errores o muestran daños inesperados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>
                <h3>Ruidos mecánicos</h3>
                <p>
                    En los discos HDD pueden aparecer sonidos
                    anormales, golpes o chasquidos. Es importante
                    dejar de utilizar la unidad y solicitar revisión.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">!</span>
                <h3>Unidad que no aparece</h3>
                <p>
                    El sistema operativo deja de reconocer
                    el almacenamiento o la unidad desaparece
                    de manera intermitente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">↻</span>
                <h3>Bloqueos y errores del sistema</h3>
                <p>
                    La computadora puede presentar bloqueos,
                    errores durante el arranque o dificultades
                    al acceder a determinados archivos.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         5. COMPATIBILIDAD
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ANTES DE INSTALAR</span>

            <h2>Compatibilidad de la nueva unidad</h2>

            <p>
                No todos los discos funcionan en cualquier computadora.
                Antes de realizar el cambio verificamos las características
                técnicas para seleccionar una unidad adecuada.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Interfaz de conexión</h3>
                <p>
                    Se comprueba si el equipo utiliza SATA,
                    M.2 SATA o M.2 NVMe, ya que estas interfaces
                    no son necesariamente intercambiables.
                </p>
            </article>

            <article class="psj-card">
                <h3>Formato físico</h3>
                <p>
                    Se identifica el tamaño de la unidad y el espacio
                    disponible dentro del gabinete o computadora portátil.
                </p>
            </article>

            <article class="psj-card">
                <h3>Ranuras disponibles</h3>
                <p>
                    Se revisa la existencia de puertos SATA,
                    conectores de alimentación y ranuras M.2
                    para determinar las opciones de instalación.
                </p>
            </article>

            <article class="psj-card">
                <h3>Capacidad admitida</h3>
                <p>
                    Se consideran las especificaciones de la tarjeta madre,
                    el sistema operativo y las necesidades de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Compatibilidad con laptops</h3>
                <p>
                    Se comprueba el formato, las dimensiones,
                    las conexiones y las limitaciones del modelo
                    específico de computadora portátil.
                </p>
            </article>

            <article class="psj-card">
                <h3>Estado del equipo</h3>
                <p>
                    También se revisa que la tarjeta madre,
                    los conectores y otros componentes se encuentren
                    en condiciones adecuadas.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         6. MIGRACIÓN Y CLONACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONSERVACIÓN DE INFORMACIÓN</span>

            <h2>Migración y clonación de discos</h2>

            <p>
                Cuando se cambia una unidad, puede existir la posibilidad
                de trasladar el sistema operativo, los programas
                y los archivos a un nuevo almacenamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Qué es la clonación?</h3>
                <p>
                    Es un procedimiento que permite copiar el contenido
                    de una unidad a otra, incluyendo particiones
                    y, según el método utilizado, el sistema operativo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Conservación del sistema</h3>
                <p>
                    Cuando la clonación es viable, se puede trasladar
                    la instalación existente para evitar configurar
                    todo desde cero.
                </p>
            </article>

            <article class="psj-card">
                <h3>Migración a SSD</h3>
                <p>
                    Es posible evaluar el traslado desde un HDD
                    hacia un SSD compatible para aprovechar
                    los beneficios de la tecnología de estado sólido.
                </p>
            </article>

            <article class="psj-card">
                <h3>Revisión de particiones</h3>
                <p>
                    Se comprueba la estructura de particiones,
                    el espacio utilizado y la capacidad de la nueva unidad
                    antes de iniciar una migración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Verificación de archivos</h3>
                <p>
                    Después del procedimiento se comprueba que
                    los archivos importantes puedan consultarse
                    y que el sistema reconozca el nuevo almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Limitaciones de clonación</h3>
                <p>
                    Si la unidad original presenta daños físicos
                    o errores graves, la clonación puede no ser posible
                    o requerir procedimientos especializados.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         7. RESPALDO DE INFORMACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROTEGE TUS ARCHIVOS</span>

            <h2>Respaldo de información antes del cambio</h2>

            <p>
                La información personal y laboral es importante.
                Antes de sustituir una unidad se recomienda
                contar con una copia de seguridad de los archivos.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Documentos personales</h3>
                <p>
                    Se pueden respaldar archivos de texto,
                    hojas de cálculo, presentaciones y documentos
                    utilizados para estudiar o trabajar.
                </p>
            </article>

            <article class="psj-card">
                <h3>Fotografías y videos</h3>
                <p>
                    Es importante conservar imágenes, grabaciones
                    y recuerdos personales en una ubicación segura.
                </p>
            </article>

            <article class="psj-card">
                <h3>Proyectos de trabajo</h3>
                <p>
                    Se consideran carpetas de proyectos,
                    archivos profesionales, diseños y otros datos
                    necesarios para las actividades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <h3>Archivos de configuración</h3>
                <p>
                    Dependiendo de las necesidades, también se pueden
                    respaldar configuraciones, perfiles y archivos
                    específicos de determinadas aplicaciones.
                </p>
            </article>

            <article class="psj-card">
                <h3>Unidades externas</h3>
                <p>
                    Los respaldos pueden almacenarse en discos externos,
                    memorias USB u otros dispositivos de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Almacenamiento en la nube</h3>
                <p>
                    También se pueden utilizar servicios de almacenamiento
                    en la nube para conservar copias adicionales
                    de los archivos importantes.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         8. PROCEDIMIENTO DE INSTALACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROCESO TÉCNICO</span>

            <h2>¿Cómo realizamos el cambio de disco?</h2>

            <p>
                Seguimos un procedimiento organizado para revisar
                la unidad original, instalar el nuevo almacenamiento
                y comprobar el funcionamiento del equipo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Conocemos el problema presentado y las necesidades
                    de capacidad o rendimiento del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Diagnóstico del almacenamiento</h3>
                <p>
                    Revisamos el estado de la unidad, los errores
                    detectados y las condiciones de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Selección del nuevo disco</h3>
                <p>
                    Determinamos qué tipo de unidad es compatible
                    con el equipo y qué capacidad puede satisfacer
                    las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Respaldo de archivos</h3>
                <p>
                    Se evalúa la posibilidad de respaldar o migrar
                    la información antes de retirar el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Retiro de la unidad anterior</h3>
                <p>
                    Se desconecta y retira el almacenamiento
                    siguiendo las precauciones correspondientes
                    para el tipo de computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Instalación de la nueva unidad</h3>
                <p>
                    Se coloca el nuevo disco y se verifican
                    sus conexiones físicas y su fijación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Configuración del sistema</h3>
                <p>
                    Se realiza la configuración necesaria,
                    que puede incluir instalación del sistema
                    o migración de la información.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas de funcionamiento</h3>
                <p>
                    Se comprueba el reconocimiento de la unidad,
                    el inicio del sistema y el acceso a los archivos.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         9. INSTALACIÓN DEL SISTEMA OPERATIVO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONFIGURACIÓN DEL EQUIPO</span>

            <h2>Instalación del sistema operativo en una nueva unidad</h2>

            <p>
                Cuando se instala un almacenamiento nuevo,
                puede ser necesario preparar el disco e instalar
                un sistema operativo para permitir que la computadora
                vuelva a funcionar.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Preparación del disco</h3>
                <p>
                    Se verifica que la unidad sea reconocida
                    y se prepara su estructura de particiones
                    de acuerdo con el procedimiento elegido.
                </p>
            </article>

            <article class="psj-card">
                <h3>Instalación de Windows</h3>
                <p>
                    Se puede realizar una instalación limpia
                    de Windows cuando el hardware cumple
                    con los requisitos correspondientes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Instalación de Linux</h3>
                <p>
                    También se pueden evaluar distribuciones Linux
                    compatibles con las características y necesidades
                    del usuario.
                </p>
            </article>

            <article class="psj-card">
                <h3>Controladores</h3>
                <p>
                    Después de instalar el sistema se revisan
                    los controladores necesarios para que
                    los componentes funcionen correctamente.
                </p>
            </article>

            <article class="psj-card">
                <h3>Actualizaciones</h3>
                <p>
                    Se comprueba la disponibilidad de actualizaciones
                    del sistema operativo y de los programas instalados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Configuración inicial</h3>
                <p>
                    Se revisan las opciones básicas del sistema,
                    la conectividad, los usuarios y las herramientas
                    necesarias para comenzar a trabajar.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         10. PRUEBAS Y VERIFICACIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONTROL DE CALIDAD</span>

            <h2>Pruebas después de instalar el nuevo disco</h2>

            <p>
                Una vez realizado el cambio se comprueba que
                la nueva unidad y el sistema funcionen de manera
                adecuada.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Reconocimiento del almacenamiento</h3>
                <p>
                    Se comprueba que la BIOS o UEFI y el sistema operativo
                    detecten correctamente la nueva unidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Estado de la unidad</h3>
                <p>
                    Se pueden utilizar herramientas de diagnóstico
                    para consultar información de salud y detectar
                    posibles alertas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Velocidad de transferencia</h3>
                <p>
                    Se pueden realizar pruebas de lectura y escritura
                    para conocer el comportamiento del almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Arranque del sistema</h3>
                <p>
                    Se verifica que la computadora pueda iniciar
                    correctamente desde la unidad instalada.
                </p>
            </article>

            <article class="psj-card">
                <h3>Acceso a los archivos</h3>
                <p>
                    Se revisa que los documentos y carpetas migrados
                    puedan consultarse cuando el procedimiento
                    de conservación de información haya sido posible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Estabilidad general</h3>
                <p>
                    Se comprueba que el equipo no presente errores
                    relacionados con la instalación o configuración
                    del nuevo almacenamiento.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         11. BENEFICIOS DEL CAMBIO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VENTAJAS DEL SERVICIO</span>

            <h2>Beneficios de cambiar tu disco duro por un SSD</h2>

            <p>
                La sustitución de una unidad puede representar
                una mejora importante cuando el almacenamiento anterior
                limita el funcionamiento de la computadora.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Arranque más rápido</h3>
                <p>
                    Un SSD puede reducir el tiempo necesario
                    para iniciar el sistema operativo en comparación
                    con un disco duro mecánico.
                </p>
            </article>

            <article class="psj-card">
                <h3>Aplicaciones más ágiles</h3>
                <p>
                    Los programas pueden abrir y cargar información
                    con mayor rapidez gracias a los menores tiempos
                    de acceso de las unidades SSD.
                </p>
            </article>

            <article class="psj-card">
                <h3>Funcionamiento silencioso</h3>
                <p>
                    Al no utilizar platos giratorios ni cabezales
                    mecánicos, las unidades SSD no producen
                    el ruido característico de los HDD.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mayor resistencia a movimientos</h3>
                <p>
                    Al no contener piezas mecánicas móviles,
                    los SSD suelen tolerar mejor las vibraciones
                    y movimientos cotidianos que los discos HDD.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejor aprovechamiento del equipo</h3>
                <p>
                    La actualización permite mejorar el almacenamiento
                    sin necesidad de sustituir toda la computadora,
                    cuando los demás componentes siguen siendo adecuados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Más espacio para tus proyectos</h3>
                <p>
                    Una unidad con mayor capacidad facilita
                    conservar archivos, aplicaciones y materiales
                    de trabajo en un mismo equipo.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         12. CUIDADOS DEL ALMACENAMIENTO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROTEGE TU INFORMACIÓN</span>

            <h2>Recomendaciones para cuidar tu nuevo disco</h2>

            <p>
                Mantener buenas prácticas de almacenamiento ayuda
                a reducir riesgos y conservar la información
                durante el uso cotidiano.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Realiza respaldos periódicos</h3>
                <p>
                    Conserva copias de tus documentos importantes
                    en otro dispositivo o servicio de almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita golpes y vibraciones</h3>
                <p>
                    Manipula con cuidado las computadoras portátiles
                    y evita movimientos bruscos mientras trabajan,
                    especialmente si utilizan discos mecánicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Apaga correctamente el equipo</h3>
                <p>
                    Utiliza las opciones de apagado del sistema
                    operativo para reducir el riesgo de interrupciones
                    durante las operaciones de escritura.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mantén espacio disponible</h3>
                <p>
                    Evita llenar completamente la unidad y organiza
                    los archivos para administrar mejor el almacenamiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Monitorea el estado del disco</h3>
                <p>
                    Consulta periódicamente las alertas de salud
                    de la unidad y presta atención a errores
                    o comportamientos anormales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mantén el sistema actualizado</h3>
                <p>
                    Instala actualizaciones apropiadas del sistema
                    operativo y utiliza herramientas de seguridad
                    para proteger tus archivos.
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

            <h2>Preguntas frecuentes sobre el cambio de disco</h2>

            <p>
                Estas son algunas de las preguntas más comunes
                sobre la sustitución y actualización del almacenamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Puedo cambiar mi HDD por un SSD?</h3>
                <p>
                    En muchos equipos es posible, siempre que exista
                    compatibilidad con la interfaz, el formato físico
                    y las conexiones de la unidad.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se borran mis archivos al cambiar el disco?</h3>
                <p>
                    Los archivos permanecen en la unidad original,
                    pero no se trasladan automáticamente al nuevo disco.
                    Se puede evaluar un respaldo o una migración
                    para conservarlos.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Necesito instalar Windows nuevamente?</h3>
                <p>
                    Depende del procedimiento. Se puede realizar
                    una instalación limpia o evaluar la clonación
                    del sistema anterior.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Un SSD mejora cualquier computadora?</h3>
                <p>
                    Puede mejorar notablemente los tiempos de acceso
                    al almacenamiento, aunque el resultado general
                    también depende de los demás componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo aumentar la capacidad de mi laptop?</h3>
                <p>
                    Depende del modelo, el formato admitido,
                    la capacidad máxima y las posibilidades
                    de sustitución o expansión.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Qué sucede si mi disco ya está dañado?</h3>
                <p>
                    Se debe evaluar su condición antes de intentar
                    repararlo o recuperar información. Si presenta
                    ruidos mecánicos o fallas graves, es recomendable
                    dejar de utilizarlo para evitar daños adicionales.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         14. COMPROMISO DE SERVICIO
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>Tu información y tu equipo merecen atención</h2>

        <p>
            En PSJPROS sabemos que una computadora puede contener
            documentos personales, proyectos escolares, información
            laboral y archivos importantes.
        </p>

        <p>
            Por eso consideramos fundamental revisar el estado
            del almacenamiento, comprobar la compatibilidad
            de la nueva unidad y explicar las alternativas disponibles
            antes de realizar cualquier intervención.
        </p>

        <p>
            Nuestro objetivo es ofrecer un procedimiento ordenado,
            con atención a la instalación, configuración y pruebas
            posteriores para comprobar el funcionamiento del equipo.
        </p>

    </section>


    {{-- =====================================================
         15. LLAMADA A LA ACCIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>MEJORA TU ALMACENAMIENTO</span>

            <h2>¿Necesitas cambiar tu disco duro o instalar un SSD?</h2>

            <p>
                Cuéntanos qué computadora utilizas, qué problemas
                presenta y qué capacidad de almacenamiento necesitas.
                Podemos orientarte sobre las alternativas compatibles.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Solicita información</h3>
                <p>
                    Recibe orientación sobre tipos de discos,
                    capacidades y opciones de actualización.
                </p>

                <a class="psj-boton" href="{{ route('contacto') }}">
                    Contactar
                </a>
            </article>

            <article class="psj-card">
                <h3>Solicita tu servicio</h3>
                <p>
                    Inicia una solicitud para revisar tu computadora
                    y conocer las opciones de sustitución disponibles.
                </p>

                <a class="psj-boton" href="{{ route('solicitar') }}">
                    Solicitar servicio
                </a>
            </article>

        </div>
    </section>

</div>
@endsection



@extends('layouts.app')

@section('title', 'Ampliación de memoria RAM')

@section('content')
<div class="psj-pagina-extra">

    {{-- =====================================================
         1. ENCABEZADO PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h1>Ampliación de memoria RAM</h1>

        <p class="psj-extra-subtitulo">
            Más capacidad para trabajar con varias aplicaciones
            y mejorar la experiencia de uso de tu computadora.
        </p>

        <p>
            Comprobamos el tipo de memoria, la frecuencia, la capacidad
            máxima y las características admitidas antes de recomendar
            una ampliación adecuada para tu equipo.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>
    </header>


    {{-- =====================================================
         2. ¿QUÉ ES LA MEMORIA RAM?
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONOCE EL COMPONENTE</span>
            <h2>¿Qué es la memoria RAM y para qué sirve?</h2>
            <p>
                La memoria RAM es un componente fundamental de la computadora.
                Almacena temporalmente los datos que necesitan el sistema
                operativo y las aplicaciones mientras están en funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Acceso rápido a los datos</h3>
                <p>
                    Permite que el procesador acceda rápidamente
                    a la información que necesita para ejecutar
                    programas y realizar diferentes operaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▦</span>
                <h3>Multitarea</h3>
                <p>
                    Facilita mantener varias aplicaciones abiertas
                    al mismo tiempo, como navegadores, documentos,
                    reproductores y programas de trabajo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">◈</span>
                <h3>Funcionamiento del sistema</h3>
                <p>
                    El sistema operativo utiliza la RAM para administrar
                    procesos, mantener información temporal y responder
                    a las acciones del usuario.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         3. SEÑALES DE QUE FALTA MEMORIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>IDENTIFICA LAS LIMITACIONES</span>
            <h2>Señales de que tu computadora necesita más RAM</h2>
            <p>
                Cuando la memoria disponible es insuficiente para
                las actividades realizadas, el equipo puede presentar
                dificultades al ejecutar varias aplicaciones.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⏱</span>
                <h3>Equipo lento</h3>
                <p>
                    La computadora puede responder lentamente
                    cuando se abren varios programas o se realizan
                    tareas que consumen muchos recursos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▧</span>
                <h3>Aplicaciones que se bloquean</h3>
                <p>
                    Algunos programas pueden dejar de responder
                    cuando los recursos disponibles no son suficientes
                    para completar las operaciones solicitadas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">↔</span>
                <h3>Dificultad con la multitarea</h3>
                <p>
                    Cambiar entre varias ventanas puede provocar
                    retrasos cuando la memoria se encuentra
                    constantemente ocupada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Uso elevado de memoria</h3>
                <p>
                    El administrador de tareas puede mostrar
                    un porcentaje elevado de utilización de RAM
                    durante actividades habituales.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">!</span>
                <h3>Problemas con programas exigentes</h3>
                <p>
                    Aplicaciones de edición, diseño, programación
                    y análisis pueden necesitar más memoria
                    para funcionar adecuadamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌘</span>
                <h3>Demoras al cambiar de aplicación</h3>
                <p>
                    El sistema puede necesitar liberar o trasladar
                    información entre la RAM y el almacenamiento,
                    lo que puede producir pausas y retrasos.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         4. TIPOS DE MEMORIA RAM
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>TECNOLOGÍAS DE MEMORIA</span>
            <h2>Tipos y generaciones de memoria RAM</h2>
            <p>
                Existen diferentes generaciones y formatos de memoria.
                Cada computadora requiere módulos compatibles con
                su tarjeta madre y plataforma.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>DDR3</h3>
                <p>
                    Es una generación anterior de memoria utilizada
                    en numerosas computadoras de generaciones pasadas.
                    Su instalación depende de que la tarjeta madre
                    sea compatible con este estándar.
                </p>
            </article>

            <article class="psj-card">
                <h3>DDR4</h3>
                <p>
                    Es una generación ampliamente utilizada en
                    computadoras de escritorio y portátiles.
                    Ofrece diferentes capacidades y velocidades
                    según el módulo y la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>DDR5</h3>
                <p>
                    Es una generación más reciente que ofrece
                    mayores velocidades y características
                    de funcionamiento distintas a DDR4.
                    Requiere una plataforma compatible.
                </p>
            </article>

            <article class="psj-card">
                <h3>DIMM</h3>
                <p>
                    Es el formato de módulo utilizado habitualmente
                    en computadoras de escritorio. Su tamaño y
                    características deben coincidir con la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <h3>SO-DIMM</h3>
                <p>
                    Es un formato compacto utilizado comúnmente
                    en laptops y equipos de dimensiones reducidas.
                    No es físicamente intercambiable con DIMM.
                </p>
            </article>

            <article class="psj-card">
                <h3>Memoria integrada</h3>
                <p>
                    Algunos equipos portátiles incorporan memoria
                    soldada directamente a la tarjeta madre.
                    En estos modelos las posibilidades de ampliación
                    pueden ser limitadas o inexistentes.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         5. CAPACIDAD DE MEMORIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CAPACIDAD Y NECESIDADES</span>
            <h2>¿Cuánta memoria RAM necesita tu computadora?</h2>
            <p>
                La cantidad adecuada depende del sistema operativo,
                los programas utilizados y el tipo de actividades
                que se realizan en el equipo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>4 GB de RAM</h3>
                <p>
                    Es una capacidad limitada para muchos usos actuales.
                    Puede ser suficiente para tareas muy básicas
                    en determinados equipos, pero dificulta
                    la multitarea y el uso de programas exigentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>8 GB de RAM</h3>
                <p>
                    Puede ser adecuada para navegación, documentos,
                    actividades escolares y aplicaciones cotidianas,
                    dependiendo de los requisitos del sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>16 GB de RAM</h3>
                <p>
                    Ofrece mayor margen para realizar varias tareas,
                    trabajar con diferentes aplicaciones y utilizar
                    programas de exigencia moderada.
                </p>
            </article>

            <article class="psj-card">
                <h3>32 GB de RAM</h3>
                <p>
                    Puede resultar conveniente para edición,
                    programación, diseño, máquinas virtuales
                    y otras actividades que utilizan más memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>64 GB o más</h3>
                <p>
                    Se utiliza en determinadas estaciones de trabajo
                    y actividades profesionales que requieren
                    grandes cantidades de memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>Elección según el usuario</h3>
                <p>
                    No siempre es necesario instalar la mayor
                    cantidad posible. La recomendación debe considerar
                    el uso real y los límites del equipo.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         6. COMPATIBILIDAD
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>REVISIÓN TÉCNICA</span>
            <h2>¿Cómo comprobamos la compatibilidad de la RAM?</h2>
            <p>
                Antes de instalar nuevos módulos es necesario conocer
                las especificaciones de la computadora para evitar
                incompatibilidades y problemas de funcionamiento.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Generación DDR</h3>
                <p>
                    Se identifica si el equipo utiliza DDR3, DDR4
                    o DDR5. Cada generación tiene características
                    físicas y eléctricas diferentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Capacidad máxima</h3>
                <p>
                    Se revisa cuánta memoria admite la tarjeta madre
                    o el fabricante de la computadora portátil.
                </p>
            </article>

            <article class="psj-card">
                <h3>Frecuencia</h3>
                <p>
                    Se comprueba la velocidad admitida por el procesador
                    y la tarjeta madre para seleccionar módulos
                    apropiados para la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>Número de ranuras</h3>
                <p>
                    Se verifica cuántas ranuras existen,
                    cuáles están ocupadas y cuántos módulos
                    adicionales pueden instalarse.
                </p>
            </article>

            <article class="psj-card">
                <h3>Formato físico</h3>
                <p>
                    Se determina si se necesita memoria DIMM
                    para escritorio o SO-DIMM para laptop.
                </p>
            </article>

            <article class="psj-card">
                <h3>Características del procesador</h3>
                <p>
                    Se comprueban las especificaciones del procesador,
                    ya que también establece límites relacionados
                    con la memoria compatible.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         7. FRECUENCIA Y LATENCIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>RENDIMIENTO DE MEMORIA</span>
            <h2>Frecuencia, velocidad y latencia</h2>
            <p>
                Además de la capacidad, existen otras características
                que influyen en el funcionamiento de la memoria RAM.
                Es importante conocerlas antes de elegir un módulo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Frecuencia de memoria</h3>
                <p>
                    Indica la velocidad de transferencia asociada
                    al funcionamiento de la memoria. Se expresa
                    comúnmente mediante valores en MT/s.
                </p>
            </article>

            <article class="psj-card">
                <h3>Latencia CAS</h3>
                <p>
                    Representa uno de los tiempos de respuesta
                    de la memoria. Se identifica mediante valores
                    como CL16, CL18 o CL36, según el módulo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Perfiles de memoria</h3>
                <p>
                    Algunos módulos incluyen perfiles como XMP
                    o EXPO para configurar velocidades y parámetros
                    compatibles cuando la plataforma los admite.
                </p>
            </article>

            <article class="psj-card">
                <h3>Funcionamiento estable</h3>
                <p>
                    Una configuración debe mantener la estabilidad
                    del sistema. No se recomienda seleccionar
                    una velocidad sin comprobar las capacidades
                    de la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>Módulos diferentes</h3>
                <p>
                    Al combinar memorias con distintas velocidades
                    o características, el sistema puede utilizar
                    parámetros comunes compatibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Rendimiento equilibrado</h3>
                <p>
                    Una buena configuración considera capacidad,
                    velocidad, latencia y compatibilidad en conjunto,
                    en lugar de enfocarse únicamente en una característica.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         8. DOBLE CANAL
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONFIGURACIÓN DE MEMORIA</span>
            <h2>Memoria de doble canal (Dual Channel)</h2>
            <p>
                Algunas plataformas permiten utilizar dos módulos
                de memoria para incrementar el ancho de banda disponible
                entre la RAM y el controlador de memoria.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Qué es el doble canal?</h3>
                <p>
                    Es una modalidad de funcionamiento que permite
                    utilizar dos canales de memoria cuando
                    la plataforma y la configuración lo admiten.
                </p>
            </article>

            <article class="psj-card">
                <h3>Instalación de dos módulos</h3>
                <p>
                    Se pueden instalar dos módulos compatibles
                    en las ranuras recomendadas por el fabricante
                    de la tarjeta madre.
                </p>
            </article>

            <article class="psj-card">
                <h3>Distribución de la memoria</h3>
                <p>
                    La colocación correcta de los módulos permite
                    aprovechar la configuración de canales disponible
                    en la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>Beneficios potenciales</h3>
                <p>
                    El mayor ancho de banda puede favorecer
                    determinadas aplicaciones y tareas,
                    especialmente cuando dependen del rendimiento
                    de la memoria.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         9. INSTALACIÓN SEGURA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROCEDIMIENTO TÉCNICO</span>
            <h2>¿Cómo realizamos la instalación de memoria RAM?</h2>
            <p>
                La instalación requiere precauciones para proteger
                los componentes electrónicos y asegurar que los módulos
                queden correctamente colocados.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Identificamos el modelo de computadora
                    y conocemos las necesidades del usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Diagnóstico inicial</h3>
                <p>
                    Revisamos la memoria instalada, su capacidad,
                    el uso de recursos y las posibles limitaciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Comprobación de compatibilidad</h3>
                <p>
                    Verificamos generación, formato, frecuencia,
                    ranuras y capacidad máxima admitida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Selección de módulos</h3>
                <p>
                    Se determina qué memoria puede instalarse
                    de acuerdo con las características del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Preparación del equipo</h3>
                <p>
                    Se apaga la computadora, se desconecta
                    la alimentación y se aplican precauciones
                    contra descargas electrostáticas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Instalación de la memoria</h3>
                <p>
                    Se colocan los módulos en las ranuras
                    correspondientes, respetando su orientación
                    y las recomendaciones del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Reconocimiento del hardware</h3>
                <p>
                    Se inicia el equipo y se comprueba que
                    la memoria instalada sea reconocida correctamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas finales</h3>
                <p>
                    Se realizan comprobaciones para verificar
                    el funcionamiento y detectar posibles errores.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         10. PRUEBAS DE MEMORIA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VERIFICACIÓN DEL SISTEMA</span>
            <h2>Pruebas después de ampliar la memoria</h2>
            <p>
                Después de instalar los módulos se realizan
                comprobaciones para verificar que el sistema
                pueda utilizar la memoria sin presentar errores.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Capacidad reconocida</h3>
                <p>
                    Se comprueba que el sistema operativo muestre
                    la cantidad de memoria instalada y disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Reconocimiento en BIOS o UEFI</h3>
                <p>
                    Se revisa que el firmware identifique
                    correctamente los módulos instalados.
                </p>
            </article>

            <article class="psj-card">
                <h3>Pruebas de estabilidad</h3>
                <p>
                    Se pueden utilizar herramientas de diagnóstico
                    para comprobar que la memoria funcione
                    sin errores durante las pruebas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Funcionamiento de aplicaciones</h3>
                <p>
                    Se comprueba el comportamiento del equipo
                    al ejecutar programas y realizar actividades
                    habituales.
                </p>
            </article>

            <article class="psj-card">
                <h3>Frecuencia configurada</h3>
                <p>
                    Se verifica la velocidad de funcionamiento
                    y que los parámetros utilizados sean compatibles
                    con la plataforma.
                </p>
            </article>

            <article class="psj-card">
                <h3>Estabilidad general</h3>
                <p>
                    Se observa que no aparezcan bloqueos,
                    reinicios o errores relacionados con
                    la instalación de memoria.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         11. BENEFICIOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VENTAJAS DE LA AMPLIACIÓN</span>
            <h2>Beneficios de aumentar la memoria RAM</h2>
            <p>
                Una capacidad adecuada puede mejorar la experiencia
                de uso cuando el equipo necesita más recursos
                para ejecutar las actividades habituales.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Mejor multitarea</h3>
                <p>
                    Permite mantener más aplicaciones y ventanas
                    abiertas sin depender constantemente
                    del almacenamiento como memoria virtual.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mayor comodidad de trabajo</h3>
                <p>
                    Facilita alternar entre documentos, navegadores,
                    herramientas de comunicación y aplicaciones
                    de productividad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejor manejo de proyectos</h3>
                <p>
                    Puede ayudar a trabajar con archivos grandes,
                    proyectos de diseño y aplicaciones que
                    necesitan mayor cantidad de memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>Menos limitaciones por memoria</h3>
                <p>
                    Cuando la capacidad anterior era insuficiente,
                    una ampliación puede reducir las pausas
                    ocasionadas por la falta de memoria disponible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Aprovechamiento del equipo</h3>
                <p>
                    Permite mejorar una computadora existente
                    sin necesidad de sustituirla completamente,
                    si el resto de la plataforma sigue siendo adecuada.
                </p>
            </article>

            <article class="psj-card">
                <h3>Preparación para nuevas tareas</h3>
                <p>
                    Una configuración con mayor capacidad puede
                    facilitar el uso de aplicaciones que requieren
                    más recursos de memoria.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         12. PRECAUCIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROTECCIÓN DE COMPONENTES</span>
            <h2>Precauciones durante la ampliación de RAM</h2>
            <p>
                Los módulos de memoria son componentes electrónicos
                sensibles. Su manipulación debe realizarse
                con cuidado y siguiendo medidas de seguridad.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Desconectar la alimentación</h3>
                <p>
                    Antes de abrir el equipo se debe apagar
                    y desconectar de la corriente eléctrica.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evitar descargas electrostáticas</h3>
                <p>
                    Se utilizan medidas antiestáticas para reducir
                    el riesgo de dañar los circuitos electrónicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>No tocar los contactos</h3>
                <p>
                    Los módulos deben manipularse por sus bordes,
                    evitando tocar directamente sus contactos eléctricos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Respetar la orientación</h3>
                <p>
                    La muesca del módulo debe coincidir con
                    la ranura correspondiente. Nunca debe forzarse
                    una memoria incompatible.
                </p>
            </article>

            <article class="psj-card">
                <h3>Utilizar módulos adecuados</h3>
                <p>
                    Se debe comprobar el formato, la generación
                    y las especificaciones antes de realizar
                    la instalación.
                </p>
            </article>

            <article class="psj-card">
                <h3>Realizar pruebas</h3>
                <p>
                    Después de la instalación es importante
                    verificar que el equipo reconozca la memoria
                    y funcione de manera estable.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         13. RECOMENDACIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONSEJOS PARA EL USUARIO</span>
            <h2>Recomendaciones antes de comprar memoria RAM</h2>
            <p>
                Elegir correctamente los módulos ayuda a evitar
                incompatibilidades y gastos innecesarios.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Identifica el modelo de tu equipo</h3>
                <p>
                    Consulta el modelo de la computadora o tarjeta madre
                    para conocer las especificaciones de memoria admitidas.
                </p>
            </article>

            <article class="psj-card">
                <h3>Revisa la memoria instalada</h3>
                <p>
                    Comprueba la capacidad actual, la generación,
                    el número de módulos y las ranuras disponibles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Define el uso de la computadora</h3>
                <p>
                    Considera si la utilizas para estudiar,
                    trabajar, editar contenido, programar
                    o ejecutar aplicaciones exigentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>No elijas solamente por la frecuencia</h3>
                <p>
                    La capacidad, compatibilidad y estabilidad
                    también son factores importantes al seleccionar
                    una memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>Consulta las especificaciones oficiales</h3>
                <p>
                    Revisa la información del fabricante de la tarjeta
                    madre o laptop para conocer los límites admitidos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Considera futuras ampliaciones</h3>
                <p>
                    Si planeas instalar más memoria en el futuro,
                    conviene tener en cuenta las ranuras disponibles
                    y la capacidad máxima de la plataforma.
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
            <h2>Preguntas frecuentes sobre memoria RAM</h2>
            <p>
                Conoce algunas respuestas a las dudas más comunes
                antes de ampliar la memoria de tu computadora.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Puedo instalar cualquier memoria RAM?</h3>
                <p>
                    No. La memoria debe ser compatible con la tarjeta madre,
                    el procesador y el formato del equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Más RAM siempre significa más velocidad?</h3>
                <p>
                    No necesariamente. La ampliación ayuda cuando
                    la memoria es insuficiente, pero no reemplaza
                    un procesador adecuado ni soluciona todos
                    los problemas de rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo combinar dos memorias diferentes?</h3>
                <p>
                    En algunos casos es posible, pero pueden existir
                    limitaciones de velocidad y compatibilidad.
                    Lo recomendable es utilizar módulos adecuados
                    y preferentemente equivalentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Todas las laptops permiten ampliar RAM?</h3>
                <p>
                    No. Algunos modelos tienen memoria soldada
                    o no cuentan con ranuras adicionales.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cómo sé cuánta memoria tengo?</h3>
                <p>
                    En Windows puedes consultar la información
                    desde el Administrador de tareas, en la sección
                    Rendimiento y posteriormente Memoria.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿La ampliación borra mis archivos?</h3>
                <p>
                    La sustitución o instalación de módulos RAM
                    normalmente no elimina los documentos
                    almacenados en el disco de la computadora.
                </p>
            </article>

        </div>
    </section>


    {{-- =====================================================
         15. COMPROMISO DE SERVICIO
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>Una ampliación adecuada para cada computadora</h2>

        <p>
            En PSJPROS consideramos que mejorar una computadora
            comienza con conocer sus características y las necesidades
            reales de la persona que la utiliza.
        </p>

        <p>
            Por eso revisamos la compatibilidad de los módulos,
            la capacidad admitida y las condiciones del equipo
            antes de recomendar una ampliación.
        </p>

        <p>
            Nuestro objetivo es ofrecer una instalación ordenada,
            comprobar el reconocimiento de la memoria y realizar
            pruebas para verificar el funcionamiento del sistema.
        </p>

    </section>


    {{-- =====================================================
         16. LLAMADA A LA ACCIÓN
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>MEJORA TU COMPUTADORA</span>
            <h2>¿Necesitas ampliar la memoria RAM?</h2>
            <p>
                Cuéntanos qué computadora utilizas, cuánta memoria tiene
                actualmente y qué actividades realizas.
                Podemos orientarte sobre las opciones disponibles.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Solicita información</h3>
                <p>
                    Conoce las opciones de memoria compatibles
                    con las características de tu computadora.
                </p>
                <a class="psj-boton" href="{{ route('contacto') }}">
                    Contactar
                </a>
            </article>

            <article class="psj-card">
                <h3>Solicita una ampliación</h3>
                <p>
                    Inicia una solicitud para revisar tu equipo
                    y conocer las posibilidades de instalación.
                </p>
                <a class="psj-boton" href="{{ route('solicitar') }}">
                    Solicitar servicio
                </a>
            </article>

        </div>
    </section>

</div>
@endsection

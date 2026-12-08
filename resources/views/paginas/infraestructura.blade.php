
@extends('layouts.app')

@section('title', 'Infraestructura')

@section('content')
<div class="psj-pagina-extra">

    {{-- ENCABEZADO PRINCIPAL --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h1>Infraestructura</h1>

        <p class="psj-extra-subtitulo">
            Espacios, recursos y herramientas preparados para trabajar con precisión.
        </p>

        <p>
            La infraestructura tecnológica representa el conjunto de espacios,
            herramientas, equipos y recursos necesarios para realizar actividades
            de diagnóstico, mantenimiento, reparación y revisión de computadoras.
            Una organización adecuada permite trabajar de manera ordenada,
            proteger los dispositivos y desarrollar procedimientos técnicos.
        </p>

        <p>
            En PSJPROS consideramos que disponer de un entorno de trabajo
            organizado es fundamental para ofrecer una atención responsable,
            mantener el control de los equipos y realizar cada procedimiento
            con cuidado y precisión.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRA ORGANIZACIÓN</span>
            <h2>¿Qué importancia tiene la infraestructura tecnológica?</h2>

            <p>
                La infraestructura permite disponer de las condiciones
                necesarias para atender diferentes necesidades informáticas.
                No se limita únicamente a contar con herramientas, sino que
                también incluye la organización del espacio, la seguridad,
                el almacenamiento y los procedimientos de trabajo.
            </p>

            <p>
                Un entorno correctamente organizado facilita la identificación
                de componentes, reduce el riesgo de extravío de piezas,
                mejora la administración de los dispositivos y permite
                realizar revisiones de manera más eficiente.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🏢</span>
                <h3>Espacios organizados</h3>
                <p>
                    La distribución adecuada de las áreas de trabajo ayuda
                    a separar los equipos pendientes de revisión, los que
                    se encuentran en proceso y aquellos que están listos
                    para su entrega.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛠️</span>
                <h3>Recursos técnicos</h3>
                <p>
                    Las herramientas y los instrumentos de diagnóstico
                    permiten realizar comprobaciones, desmontajes,
                    instalaciones y revisiones de los componentes
                    de una computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Procedimientos definidos</h3>
                <p>
                    La aplicación de procesos organizados permite mantener
                    un control de las actividades, registrar observaciones
                    y dar seguimiento a las necesidades de cada equipo.
                </p>
            </article>

        </div>
    </section>

    {{-- ÁREAS DE TRABAJO --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ESPACIOS DE TRABAJO</span>
            <h2>Áreas que forman parte de la infraestructura</h2>

            <p>
                Cada área cumple una función dentro de la atención tecnológica.
                Su organización permite desarrollar las actividades con mayor
                claridad y mantener un flujo de trabajo adecuado.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Área de diagnóstico</h3>
                <p>
                    Espacio destinado a la revisión inicial de computadoras.
                    Aquí se identifican síntomas, se realizan pruebas básicas
                    y se recopila información sobre el estado del dispositivo.
                </p>
                <p>
                    El diagnóstico ayuda a determinar qué componentes,
                    conexiones o programas necesitan una evaluación más
                    detallada.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Área de mantenimiento</h3>
                <p>
                    Lugar destinado a realizar actividades de limpieza,
                    revisión de ventiladores, inspección de conexiones
                    y conservación de los componentes físicos.
                </p>
                <p>
                    Su organización facilita trabajar con herramientas
                    apropiadas y mantener los componentes protegidos
                    durante los procedimientos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Área de reparación</h3>
                <p>
                    Espacio para realizar intervenciones técnicas,
                    sustituciones de componentes, correcciones de conexiones
                    y trabajos relacionados con las fallas detectadas.
                </p>
                <p>
                    Es importante mantener las piezas y herramientas
                    ordenadas para reducir errores durante la reparación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Área de software</h3>
                <p>
                    Dedicada a la instalación, configuración y revisión
                    de sistemas operativos, controladores, aplicaciones
                    y herramientas informáticas.
                </p>
                <p>
                    También permite realizar pruebas de funcionamiento
                    y comprobar que los programas necesarios se ejecuten
                    correctamente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Área de almacenamiento</h3>
                <p>
                    Espacio para organizar componentes, accesorios,
                    cables, herramientas y materiales utilizados
                    durante los trabajos técnicos.
                </p>
                <p>
                    Una clasificación adecuada facilita localizar
                    los recursos y conservarlos en buenas condiciones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Área de recepción y control</h3>
                <p>
                    Permite registrar los equipos recibidos, identificar
                    sus características, describir los problemas reportados
                    y dar seguimiento a cada solicitud.
                </p>
                <p>
                    El registro ayuda a mantener una comunicación clara
                    y una mejor organización de las actividades.
                </p>
            </article>

        </div>
    </section>

    {{-- HERRAMIENTAS --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>EQUIPAMIENTO TÉCNICO</span>
            <h2>Herramientas utilizadas en el trabajo informático</h2>

            <p>
                Las herramientas permiten realizar diferentes procedimientos
                sobre los equipos de cómputo. Cada una tiene una función
                específica y debe utilizarse de acuerdo con las características
                del componente que se va a revisar.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🪛</span>
                <h3>Destornilladores de precisión</h3>
                <p>
                    Se utilizan para retirar y colocar tornillos en gabinetes,
                    laptops, unidades de almacenamiento y otros componentes.
                    Es importante seleccionar la punta y el tamaño adecuados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Pinzas y herramientas manuales</h3>
                <p>
                    Facilitan la manipulación cuidadosa de conectores,
                    tornillos pequeños y piezas que requieren precisión
                    durante el montaje o desmontaje.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Material de limpieza</h3>
                <p>
                    Incluye brochas adecuadas, paños de microfibra y
                    productos compatibles con equipos electrónicos
                    para retirar polvo y suciedad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Multímetro</h3>
                <p>
                    Instrumento utilizado para medir diferentes magnitudes
                    eléctricas, como voltaje, resistencia y continuidad,
                    cuando se necesita comprobar determinados circuitos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Cables y adaptadores</h3>
                <p>
                    Permiten conectar componentes, dispositivos de prueba,
                    unidades de almacenamiento y periféricos para realizar
                    comprobaciones de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧤</span>
                <h3>Protección antiestática</h3>
                <p>
                    Los recursos de protección electrostática ayudan
                    a reducir el riesgo de descargas que pueden dañar
                    componentes electrónicos sensibles.
                </p>
            </article>

        </div>
    </section>

    {{-- EQUIPOS DE DIAGNÓSTICO --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>TECNOLOGÍA DE REVISIÓN</span>
            <h2>Equipos y recursos de diagnóstico</h2>

            <p>
                Para evaluar el estado de una computadora pueden utilizarse
                diferentes herramientas físicas y digitales. Su selección
                depende del tipo de falla y de las características del equipo.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Software de monitoreo</h3>
                <p>
                    Permite consultar información sobre temperaturas,
                    uso del procesador, consumo de memoria y actividad
                    de determinados componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💾</span>
                <h3>Herramientas para almacenamiento</h3>
                <p>
                    Ayudan a revisar el estado de discos duros y unidades
                    SSD, detectar posibles errores y comprobar información
                    relacionada con las unidades.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧠</span>
                <h3>Pruebas de memoria</h3>
                <p>
                    Permiten comprobar el comportamiento de la memoria RAM
                    e investigar posibles errores que ocasionen bloqueos,
                    reinicios o inestabilidad.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌐</span>
                <h3>Herramientas de red</h3>
                <p>
                    Facilitan comprobar la conectividad, revisar parámetros
                    de red y detectar problemas relacionados con la conexión
                    a internet o la comunicación entre dispositivos.
                </p>
            </article>

        </div>
    </section>

    {{-- INFRAESTRUCTURA DE HARDWARE --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>COMPONENTES INFORMÁTICOS</span>
            <h2>Infraestructura de hardware</h2>

            <p>
                El hardware constituye la parte física de los sistemas
                informáticos. Su correcta organización, instalación y
                conservación permite mantener los equipos disponibles
                para realizar diferentes actividades.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Computadoras de escritorio</h3>
                <p>
                    Equipos utilizados para actividades administrativas,
                    educativas, profesionales y técnicas. Permiten realizar
                    pruebas, configuraciones y trabajos de mantenimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>Laptops</h3>
                <p>
                    Dispositivos portátiles que requieren herramientas
                    y procedimientos adecuados para revisar baterías,
                    pantallas, teclados, conectores y componentes internos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖨️</span>
                <h3>Periféricos</h3>
                <p>
                    Incluyen monitores, teclados, mouse, impresoras,
                    cámaras y otros accesorios que permiten ampliar
                    las funciones de una computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💽</span>
                <h3>Unidades de almacenamiento</h3>
                <p>
                    Discos duros, unidades SSD, memorias USB y otros
                    dispositivos utilizados para guardar, transferir
                    y respaldar información.
                </p>
            </article>

        </div>
    </section>

    {{-- ORGANIZACIÓN Y CONTROL --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ADMINISTRACIÓN DE RECURSOS</span>
            <h2>Organización y control de equipos</h2>

            <p>
                El control de los dispositivos permite conocer su estado,
                registrar los trabajos pendientes y mantener un seguimiento
                organizado durante las diferentes etapas de atención.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">📝</span>
                <h3>Registro de recepción</h3>
                <p>
                    Se recopilan datos generales del dispositivo, como tipo
                    de equipo, características, accesorios entregados y
                    descripción del problema reportado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📂</span>
                <h3>Historial de intervenciones</h3>
                <p>
                    Mantener un registro de las revisiones y reparaciones
                    ayuda a consultar los trabajos anteriores y conocer
                    las observaciones realizadas sobre cada dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🏷️</span>
                <h3>Identificación de equipos</h3>
                <p>
                    La identificación permite distinguir los dispositivos
                    y relacionarlos con sus solicitudes, evitando confusiones
                    durante los procesos de atención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📦</span>
                <h3>Control de componentes</h3>
                <p>
                    Clasificar las piezas y accesorios facilita conocer
                    qué materiales están disponibles y dónde se encuentran
                    almacenados.
                </p>
            </article>

        </div>
    </section>

    {{-- SEGURIDAD DEL ÁREA --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>PROTECCIÓN Y PREVENCIÓN</span>
            <h2>Seguridad dentro del entorno tecnológico</h2>

            <p>
                La seguridad es un aspecto fundamental al trabajar con
                computadoras y componentes electrónicos. Las medidas
                adecuadas ayudan a proteger tanto los dispositivos
                como a las personas que realizan los procedimientos.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Seguridad eléctrica</h3>
                <p>
                    Es importante revisar las conexiones, evitar cables
                    dañados y desconectar la alimentación antes de manipular
                    componentes internos cuando corresponda.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧤</span>
                <h3>Protección de componentes</h3>
                <p>
                    Los circuitos y piezas electrónicas deben manipularse
                    cuidadosamente y con medidas de protección contra
                    electricidad estática.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔥</span>
                <h3>Ventilación y temperatura</h3>
                <p>
                    Los equipos deben mantenerse en espacios con circulación
                    de aire adecuada, evitando obstrucciones y acumulaciones
                    de calor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔐</span>
                <h3>Protección de información</h3>
                <p>
                    Los datos almacenados en los dispositivos deben
                    manejarse con privacidad. Solo debe accederse a
                    la información necesaria para el trabajo autorizado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧯</span>
                <h3>Prevención de accidentes</h3>
                <p>
                    Mantener ordenadas las herramientas, evitar líquidos
                    cerca de los componentes y seguir procedimientos
                    de seguridad reduce riesgos durante el trabajo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza del entorno</h3>
                <p>
                    Un espacio limpio y organizado ayuda a reducir
                    la acumulación de polvo y evita que tornillos,
                    cables u objetos pequeños se mezclen con los equipos.
                </p>
            </article>

        </div>
    </section>

    {{-- MANTENIMIENTO DE LA INFRAESTRUCTURA --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>CONSERVACIÓN DE RECURSOS</span>
            <h2>¿Cómo se mantiene una infraestructura tecnológica?</h2>

            <p>
                La infraestructura también necesita revisiones periódicas
                para conservar sus herramientas, equipos y espacios
                en condiciones adecuadas.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Limpieza periódica</h3>
                <p>
                    Se deben conservar limpios los espacios de trabajo,
                    retirar polvo y mantener las herramientas en condiciones
                    apropiadas para su utilización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔎</span>
                <h3>Revisión de herramientas</h3>
                <p>
                    Es conveniente comprobar el estado de los instrumentos,
                    cables y accesorios para detectar daños o desgaste
                    que puedan afectar su funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Inventario de materiales</h3>
                <p>
                    Llevar un registro de las herramientas y componentes
                    disponibles permite organizar los recursos y conocer
                    las necesidades de reposición.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Actualización tecnológica</h3>
                <p>
                    Revisar los equipos y programas utilizados permite
                    identificar oportunidades para mejorar las capacidades
                    y mantener los recursos actualizados.
                </p>
            </article>

        </div>
    </section>

    {{-- PROCESO DE TRABAJO --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>ORGANIZACIÓN DEL SERVICIO</span>
            <h2>¿Cómo se utiliza la infraestructura en una atención técnica?</h2>

            <p>
                Los espacios y recursos se integran en un proceso que
                permite atender los dispositivos de forma organizada.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción</h3>
                <p>
                    Se registra el equipo y se recopila la información
                    proporcionada por el usuario.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Clasificación</h3>
                <p>
                    Se identifica el tipo de dispositivo y se determina
                    el área de trabajo que corresponde.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Diagnóstico</h3>
                <p>
                    Se utilizan herramientas y recursos técnicos para
                    evaluar el estado del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Intervención</h3>
                <p>
                    Se realizan las actividades autorizadas de mantenimiento,
                    reparación o configuración.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Comprobación</h3>
                <p>
                    Se verifica el funcionamiento y se revisa que el
                    procedimiento haya producido el resultado esperado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Entrega</h3>
                <p>
                    Se registra el resultado del trabajo y se proporcionan
                    las recomendaciones correspondientes.
                </p>
            </article>

        </div>
    </section>

    {{-- BENEFICIOS --}}
    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">
            <span>VENTAJAS DE UNA BUENA INFRAESTRUCTURA</span>
            <h2>Beneficios para el trabajo tecnológico</h2>

            <p>
                Contar con espacios, herramientas y procesos organizados
                aporta ventajas importantes en las actividades informáticas.
            </p>
        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">🎯</span>
                <h3>Mayor organización</h3>
                <p>
                    Permite mantener las herramientas, dispositivos
                    y materiales en lugares definidos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Mejor diagnóstico</h3>
                <p>
                    Facilita disponer de recursos para investigar
                    diferentes tipos de fallas informáticas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛡️</span>
                <h3>Mayor seguridad</h3>
                <p>
                    Ayuda a establecer condiciones de trabajo que protejan
                    los componentes y reduzcan los riesgos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏱️</span>
                <h3>Mejor administración del tiempo</h3>
                <p>
                    La organización de los recursos facilita localizar
                    herramientas y dar seguimiento a las actividades.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Control de actividades</h3>
                <p>
                    Permite registrar los procedimientos realizados
                    y conocer el estado de cada equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Atención ordenada</h3>
                <p>
                    Favorece una comunicación clara y un seguimiento
                    más organizado de las solicitudes.
                </p>
            </article>

        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section psj-extra-destacado">

        <h2>Nuestro compromiso con la infraestructura tecnológica</h2>

        <p>
            En PSJPROS reconocemos que los recursos físicos y tecnológicos
            son una parte importante de cualquier actividad informática.
            Por eso damos importancia a la organización, el cuidado de
            las herramientas y la aplicación de procedimientos responsables.
        </p>

        <p>
            Una infraestructura adecuada facilita el diagnóstico,
            mantenimiento y reparación de los equipos, además de contribuir
            a la protección de los dispositivos y la información de los usuarios.
        </p>

        <p>
            Nuestro objetivo es mantener una forma de trabajo ordenada,
            comprensible y enfocada en la calidad de cada actividad tecnológica.
        </p>

    </section>

    {{-- LLAMADO A LA ACCIÓN --}}
    <section class="psj-extra-section psj-extra-destacado">

        <h2>¿Necesitas ayuda con tu equipo?</h2>

        <p>
            Si tu computadora necesita mantenimiento, diagnóstico,
            reparación o una revisión general, puedes comunicarte con
            PSJPROS. Cuéntanos qué sucede y te orientaremos sobre el
            siguiente paso para atender tu dispositivo.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar servicio
        </a>

    </section>

</div>
@endsection


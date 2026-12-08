
@extends('layouts.app')

@section('title', 'Limpieza interna y externa')

@section('content')

<div class="psj-pagina-extra">

    {{-- =====================================================
         1. PRESENTACIÓN PRINCIPAL
    ====================================================== --}}

    <header class="psj-extra-hero">

        <span class="psj-extra-etiqueta">
            PSJPROS · CENTRO TECNOLÓGICO
        </span>

        <h1>Limpieza interna y externa</h1>

        <p class="psj-extra-subtitulo">
            Elimina polvo y suciedad que pueden afectar el rendimiento.
        </p>

        <p>
            La limpieza de una computadora es una actividad importante
            para conservar sus componentes en buenas condiciones.
            La acumulación de polvo puede obstruir la ventilación,
            elevar las temperaturas y afectar el funcionamiento del equipo.
        </p>

        <p>
            En PSJPROS ofrecemos orientación sobre el cuidado físico
            de computadoras de escritorio y portátiles, considerando
            las características de cada dispositivo y las precauciones
            necesarias durante su limpieza.
        </p>

        <a class="psj-boton" href="{{ route('contacto') }}">
            Solicitar información
        </a>

    </header>


    {{-- =====================================================
         2. ¿QUÉ ES LA LIMPIEZA?
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONOCE EL SERVICIO</span>

            <h2>¿Qué es la limpieza interna y externa?</h2>

            <p>
                Es un procedimiento de mantenimiento que consiste
                en retirar polvo, residuos y suciedad acumulados
                en las superficies y componentes de una computadora.
                Su finalidad es favorecer la ventilación, conservar
                la higiene y reducir problemas relacionados
                con la acumulación de suciedad.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Limpieza interna</h3>
                <p>
                    Consiste en retirar cuidadosamente el polvo
                    acumulado en ventiladores, disipadores, rejillas
                    y otras zonas internas del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Limpieza externa</h3>
                <p>
                    Se enfoca en mantener limpias las superficies
                    exteriores, la carcasa, el teclado, la pantalla
                    y las áreas de contacto.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Revisión general</h3>
                <p>
                    Durante el procedimiento también pueden observarse
                    las condiciones visibles del equipo y detectar
                    señales de desgaste o posibles problemas físicos.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         3. IMPORTANCIA DE LA LIMPIEZA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>IMPORTANCIA DEL MANTENIMIENTO</span>

            <h2>¿Por qué es importante limpiar tu computadora?</h2>

            <p>
                Una computadora acumula polvo con el paso del tiempo.
                Si no se retira adecuadamente, la suciedad puede afectar
                la ventilación y dificultar el funcionamiento
                de determinados componentes.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Mejora la circulación del aire</h3>
                <p>
                    Retirar el polvo de las rejillas y ventiladores
                    ayuda a mantener libres las zonas destinadas
                    a la entrada y salida de aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Ayuda a controlar la temperatura</h3>
                <p>
                    La limpieza de los sistemas de refrigeración
                    favorece la disipación del calor generado
                    por los componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Reduce la acumulación de suciedad</h3>
                <p>
                    Mantener limpias las superficies y zonas internas
                    evita que el polvo se acumule en áreas sensibles.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Conserva una buena presentación</h3>
                <p>
                    Una computadora limpia ofrece una apariencia
                    más ordenada y facilita el cuidado de sus
                    superficies exteriores.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Facilita las revisiones</h3>
                <p>
                    Retirar la suciedad permite observar mejor
                    las condiciones visibles de determinados
                    componentes y conexiones.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Favorece el cuidado del equipo</h3>
                <p>
                    La limpieza periódica forma parte de los hábitos
                    de mantenimiento que ayudan a conservar
                    la computadora en buenas condiciones.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         4. LIMPIEZA DE VENTILADORES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>SISTEMA DE REFRIGERACIÓN</span>

            <h2>Limpieza de ventiladores</h2>

            <p>
                Los ventiladores permiten mover el aire dentro
                de la computadora para ayudar a controlar
                la temperatura de sus componentes.
                El polvo acumulado puede dificultar su funcionamiento.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">◉</span>
                <h3>Ventiladores del gabinete</h3>
                <p>
                    Se revisan las aspas y las zonas de ventilación
                    para retirar polvo que pueda dificultar
                    la circulación del aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙</span>
                <h3>Ventilador del procesador</h3>
                <p>
                    Se inspecciona el ventilador encargado
                    de mover el aire a través del disipador
                    del procesador.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Ventiladores de tarjeta gráfica</h3>
                <p>
                    Se revisa la acumulación de polvo en los ventiladores
                    de la tarjeta gráfica, cuando el diseño del equipo
                    permite realizar esta limpieza.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⇧</span>
                <h3>Entradas y salidas de aire</h3>
                <p>
                    Se retiran obstrucciones de las rejillas
                    para favorecer el movimiento del aire
                    dentro del gabinete.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         5. LIMPIEZA DE DISIPADORES Y PROCESADOR
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CONTROL TÉRMICO</span>

            <h2>Limpieza de disipadores y revisión térmica</h2>

            <p>
                Los disipadores ayudan a transferir el calor
                de los componentes hacia el aire que circula
                por el sistema de refrigeración.
                Mantenerlos libres de polvo favorece su funcionamiento.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Disipador del procesador</h3>
                <p>
                    Se retira cuidadosamente el polvo acumulado
                    entre sus aletas para facilitar el paso del aire
                    y la transferencia de calor.
                </p>
            </article>

            <article class="psj-card">
                <h3>Revisión de pasta térmica</h3>
                <p>
                    Se puede evaluar el estado de la pasta térmica
                    cuando existen indicios de temperaturas elevadas
                    o cuando el procedimiento de desmontaje lo requiere.
                </p>
            </article>

            <article class="psj-card">
                <h3>Inspección de superficies</h3>
                <p>
                    Se revisan las superficies de contacto
                    y las condiciones visibles del sistema
                    de refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Comprobación de temperatura</h3>
                <p>
                    Después de la limpieza se puede observar
                    el comportamiento térmico del equipo
                    para comprobar su funcionamiento.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         6. LIMPIEZA EXTERNA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDADO EXTERIOR</span>

            <h2>Limpieza de superficies externas</h2>

            <p>
                Las superficies exteriores están en contacto
                frecuente con las manos, el ambiente y diferentes
                partículas de suciedad. Su limpieza ayuda a conservar
                la apariencia y la higiene del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">▣</span>
                <h3>Carcasa del gabinete</h3>
                <p>
                    Se limpian las superficies exteriores
                    para retirar polvo, huellas y suciedad
                    acumulada durante el uso cotidiano.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌨</span>
                <h3>Teclado</h3>
                <p>
                    Se retiran residuos y polvo de las teclas
                    y sus espacios, utilizando métodos adecuados
                    para evitar daños.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▤</span>
                <h3>Pantalla y monitor</h3>
                <p>
                    Se limpia cuidadosamente la superficie
                    de la pantalla con materiales apropiados
                    para evitar rayones o daños en el recubrimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⌖</span>
                <h3>Mouse</h3>
                <p>
                    Se limpian las superficies de contacto,
                    botones y zonas donde puede acumularse
                    suciedad durante su utilización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⇄</span>
                <h3>Puertos y conexiones</h3>
                <p>
                    Se revisan visualmente los puertos USB,
                    conectores de audio y otras entradas
                    para identificar acumulaciones de polvo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">▱</span>
                <h3>Computadoras portátiles</h3>
                <p>
                    Se presta atención a la carcasa, teclado,
                    pantalla, rejillas de ventilación y zonas
                    de contacto de las laptops.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         7. LIMPIEZA DE LAPTOPS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>EQUIPOS PORTÁTILES</span>

            <h2>Limpieza especializada de laptops</h2>

            <p>
                Las computadoras portátiles tienen una estructura
                compacta que requiere cuidados particulares.
                Su limpieza debe considerar las dimensiones,
                los materiales y la distribución interna
                de cada modelo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Rejillas de ventilación</h3>
                <p>
                    Se revisan las entradas y salidas de aire
                    para retirar polvo que pueda obstruir
                    el sistema de refrigeración.
                </p>
            </article>

            <article class="psj-card">
                <h3>Teclado de laptop</h3>
                <p>
                    Se retiran residuos de las teclas
                    y se limpian cuidadosamente las superficies
                    sin introducir líquidos en el equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Panel táctil</h3>
                <p>
                    Se limpia la superficie del touchpad
                    para retirar huellas y suciedad que
                    se acumulan durante su uso.
                </p>
            </article>

            <article class="psj-card">
                <h3>Pantalla portátil</h3>
                <p>
                    Se utilizan materiales adecuados para limpiar
                    la pantalla sin ejercer presión excesiva
                    ni afectar su recubrimiento.
                </p>
            </article>

            <article class="psj-card">
                <h3>Carcasa y bisagras</h3>
                <p>
                    Se limpian las superficies exteriores
                    y se inspeccionan visualmente las zonas
                    de apertura y cierre.
                </p>
            </article>

            <article class="psj-card">
                <h3>Sistema interno</h3>
                <p>
                    Cuando el diseño lo permite, se revisan
                    ventiladores y disipadores mediante
                    un procedimiento de desmontaje adecuado.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         8. SEÑALES DE ACUMULACIÓN DE POLVO
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>IDENTIFICA LAS SEÑALES</span>

            <h2>¿Cómo saber si tu computadora necesita limpieza?</h2>

            <p>
                Existen diferentes señales que pueden indicar
                acumulación de suciedad o problemas de ventilación.
                Identificarlas permite considerar una revisión
                antes de que afecten el funcionamiento del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Ventiladores ruidosos</h3>
                <p>
                    Los ventiladores pueden aumentar su velocidad
                    y generar más ruido cuando el equipo necesita
                    disipar una cantidad elevada de calor.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Temperaturas elevadas</h3>
                <p>
                    El equipo puede calentarse más de lo habitual,
                    especialmente durante actividades que requieren
                    mayor capacidad de procesamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Rejillas obstruidas</h3>
                <p>
                    Se puede observar polvo acumulado en las entradas
                    y salidas de aire, reduciendo el espacio disponible
                    para la ventilación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Apagados inesperados</h3>
                <p>
                    En algunos casos, las temperaturas excesivas
                    pueden provocar que el equipo reduzca su rendimiento
                    o se apague para proteger sus componentes.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Polvo visible</h3>
                <p>
                    La presencia de polvo en la carcasa,
                    rejillas, teclado y otras superficies
                    indica la necesidad de una limpieza.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Uso prolongado sin mantenimiento</h3>
                <p>
                    Si el equipo lleva mucho tiempo sin una revisión,
                    puede ser conveniente comprobar el estado
                    de sus sistemas de ventilación.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         9. HERRAMIENTAS DE LIMPIEZA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>RECURSOS DE MANTENIMIENTO</span>

            <h2>Herramientas utilizadas para la limpieza</h2>

            <p>
                Para realizar una limpieza adecuada es importante
                utilizar materiales diseñados para el cuidado
                de equipos electrónicos y evitar productos
                que puedan dañar sus superficies o componentes.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Aire comprimido</h3>
                <p>
                    Puede utilizarse para retirar polvo de determinadas
                    zonas, siguiendo las instrucciones del producto
                    y las precauciones necesarias.
                </p>
            </article>

            <article class="psj-card">
                <h3>Brochas antiestáticas</h3>
                <p>
                    Ayudan a retirar partículas de polvo
                    de superficies y zonas donde se requiere
                    una limpieza delicada.
                </p>
            </article>

            <article class="psj-card">
                <h3>Paños de microfibra</h3>
                <p>
                    Se utilizan para limpiar superficies exteriores,
                    pantallas y otras zonas que requieren
                    materiales suaves.
                </p>
            </article>

            <article class="psj-card">
                <h3>Alcohol isopropílico</h3>
                <p>
                    Puede emplearse en determinadas tareas
                    de limpieza electrónica, utilizando
                    el producto apropiado y dejando secar
                    completamente antes de conectar el equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Herramientas de precisión</h3>
                <p>
                    Permiten desmontar determinadas partes
                    del equipo cuando es necesario acceder
                    a sus componentes internos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Protección antiestática</h3>
                <p>
                    Se utilizan medidas de protección para reducir
                    el riesgo de descargas electrostáticas
                    durante la manipulación de componentes.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         10. PROCESO DE LIMPIEZA
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>PROCEDIMIENTO DE TRABAJO</span>

            <h2>¿Cómo realizamos la limpieza de tu computadora?</h2>

            <p>
                El procedimiento se organiza en diferentes etapas
                para cuidar los componentes y comprobar las condiciones
                del equipo antes y después de la intervención.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Se identifican las características de la computadora
                    y se consulta al usuario sobre las condiciones
                    de funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Inspección inicial</h3>
                <p>
                    Se observa el estado exterior, las rejillas
                    de ventilación y las condiciones visibles
                    del dispositivo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Desconexión y preparación</h3>
                <p>
                    Se apaga y desconecta el equipo de la alimentación
                    eléctrica antes de realizar trabajos de limpieza.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Limpieza exterior</h3>
                <p>
                    Se limpian las superficies, el teclado,
                    la pantalla y otras zonas externas
                    utilizando materiales apropiados.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Limpieza interna</h3>
                <p>
                    Cuando corresponde, se accede al interior
                    del equipo para retirar cuidadosamente
                    el polvo acumulado.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Revisión de componentes</h3>
                <p>
                    Se observan ventiladores, disipadores,
                    conexiones y otras partes visibles
                    para identificar posibles anomalías.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Montaje y comprobación</h3>
                <p>
                    Se verifica que las piezas intervenidas
                    estén correctamente colocadas y que
                    no existan herramientas dentro del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Pruebas finales</h3>
                <p>
                    Se enciende el equipo y se comprueba
                    su funcionamiento general después
                    de completar la limpieza.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         11. PRECAUCIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>SEGURIDAD Y CUIDADO</span>

            <h2>Precauciones durante la limpieza</h2>

            <p>
                Los componentes electrónicos requieren cuidados
                especiales. Una limpieza incorrecta puede ocasionar
                daños, por lo que deben utilizarse procedimientos
                y materiales adecuados.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Desconectar la alimentación</h3>
                <p>
                    Antes de realizar una limpieza interna,
                    el equipo debe estar apagado y desconectado
                    de la corriente eléctrica.
                </p>
            </article>

            <article class="psj-card">
                <h3>No aplicar líquidos directamente</h3>
                <p>
                    No se deben rociar líquidos sobre pantallas,
                    teclados, puertos o componentes electrónicos.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evitar herramientas inadecuadas</h3>
                <p>
                    No deben utilizarse objetos que puedan rayar,
                    romper o dañar las superficies y componentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>Controlar la electricidad estática</h3>
                <p>
                    Se deben tomar precauciones para reducir
                    el riesgo de descargas electrostáticas
                    durante el trabajo interno.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evitar la humedad</h3>
                <p>
                    Los componentes deben permanecer completamente
                    secos antes de volver a conectar y encender
                    el equipo.
                </p>
            </article>

            <article class="psj-card">
                <h3>Manipular con cuidado</h3>
                <p>
                    Las piezas, conectores y ventiladores
                    deben manejarse sin ejercer presión
                    innecesaria.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         12. BENEFICIOS
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>VENTAJAS DEL SERVICIO</span>

            <h2>Beneficios de mantener limpia tu computadora</h2>

            <p>
                La limpieza periódica forma parte del mantenimiento
                preventivo y contribuye al cuidado de los componentes
                y las superficies del equipo.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Mejor ventilación</h3>
                <p>
                    Ayuda a mantener libres las zonas de entrada
                    y salida de aire del sistema.
                </p>
            </article>

            <article class="psj-card">
                <h3>Cuidado de componentes</h3>
                <p>
                    Permite retirar suciedad acumulada
                    en zonas que requieren ventilación y limpieza.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mayor higiene</h3>
                <p>
                    Mantiene más limpias las superficies
                    que se utilizan diariamente.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mejor presentación</h3>
                <p>
                    Ayuda a conservar una apariencia ordenada
                    en computadoras de escritorio y portátiles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Detección de anomalías</h3>
                <p>
                    Durante la revisión pueden observarse
                    conexiones flojas, piezas deterioradas
                    o señales de desgaste.
                </p>
            </article>

            <article class="psj-card">
                <h3>Mantenimiento preventivo</h3>
                <p>
                    La limpieza puede formar parte de un plan
                    de cuidado periódico para reducir problemas
                    relacionados con la suciedad.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         13. RECOMENDACIONES
    ====================================================== --}}

    <section class="psj-extra-section">

        <div class="psj-extra-encabezado">

            <span>CUIDA TU EQUIPO</span>

            <h2>Recomendaciones para mantener tu computadora limpia</h2>

            <p>
                Además de realizar una limpieza técnica,
                puedes adoptar algunos hábitos para evitar
                la acumulación excesiva de polvo y suciedad.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>Coloca el equipo en un lugar adecuado</h3>
                <p>
                    Evita superficies con mucho polvo
                    y procura que exista espacio suficiente
                    para la circulación del aire.
                </p>
            </article>

            <article class="psj-card">
                <h3>No bloquees las ventilaciones</h3>
                <p>
                    Mantén libres las entradas y salidas
                    de aire, especialmente en computadoras portátiles.
                </p>
            </article>

            <article class="psj-card">
                <h3>Evita comer sobre el teclado</h3>
                <p>
                    Los residuos de alimentos pueden introducirse
                    entre las teclas y acumular suciedad.
                </p>
            </article>

            <article class="psj-card">
                <h3>Limpia las superficies regularmente</h3>
                <p>
                    Utiliza paños apropiados para retirar polvo
                    de la carcasa, monitor, teclado y mouse.
                </p>
            </article>

            <article class="psj-card">
                <h3>Observa los ventiladores</h3>
                <p>
                    Si detectas ruidos anormales o temperaturas
                    elevadas, considera solicitar una revisión.
                </p>
            </article>

            <article class="psj-card">
                <h3>Programa limpiezas periódicas</h3>
                <p>
                    La frecuencia depende del ambiente,
                    el uso del equipo y la cantidad de polvo
                    que se acumule.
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

            <h2>Preguntas frecuentes sobre la limpieza de computadoras</h2>

            <p>
                Conoce algunas respuestas sobre el cuidado
                y mantenimiento físico de tus dispositivos.
            </p>

        </div>

        <div class="psj-extra-grid">

            <article class="psj-card">
                <h3>¿Cada cuánto debo limpiar mi computadora?</h3>
                <p>
                    Depende del ambiente, el uso y la cantidad
                    de polvo que acumule. Los equipos ubicados
                    en lugares polvorientos pueden necesitar
                    revisiones más frecuentes.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿La limpieza mejora el rendimiento?</h3>
                <p>
                    Puede ayudar cuando el polvo afecta
                    la ventilación y provoca temperaturas elevadas.
                    No soluciona por sí sola problemas de software
                    o componentes dañados.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Se pueden limpiar las laptops?</h3>
                <p>
                    Sí. Las computadoras portátiles pueden recibir
                    limpieza exterior e interna, siempre que
                    se utilicen procedimientos adecuados
                    para cada modelo.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Puedo utilizar cualquier líquido?</h3>
                <p>
                    No. Algunos productos pueden dañar pantallas,
                    recubrimientos y componentes. Es importante
                    utilizar materiales adecuados para cada superficie.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿La limpieza incluye reparación?</h3>
                <p>
                    No necesariamente. La limpieza es un servicio
                    de mantenimiento. Si se detecta una falla,
                    puede ser necesaria una evaluación adicional.
                </p>
            </article>

            <article class="psj-card">
                <h3>¿Cuánto tiempo tarda la limpieza?</h3>
                <p>
                    Depende del tipo de computadora, su diseño,
                    la cantidad de suciedad y el procedimiento
                    que sea necesario realizar.
                </p>
            </article>

        </div>

    </section>


    {{-- =====================================================
         15. COMPROMISO DE ATENCIÓN
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>En PSJPROS cuidamos cada detalle de tu computadora</h2>

        <p>
            Consideramos que el mantenimiento físico es una parte
            importante del cuidado de los equipos tecnológicos.
            Por eso, una limpieza debe realizarse con atención,
            materiales apropiados y precauciones para proteger
            los componentes.
        </p>

        <p>
            Nuestro objetivo es orientar a cada usuario sobre
            las condiciones de su computadora y la importancia
            de conservar limpias las zonas de ventilación,
            las superficies y los elementos de uso cotidiano.
        </p>

    </section>


    {{-- =====================================================
         16. LLAMADO FINAL
    ====================================================== --}}

    <section class="psj-extra-section psj-extra-destacado">

        <h2>¿Tu computadora necesita una limpieza?</h2>

        <p>
            No permitas que el polvo y la suciedad se acumulen
            durante demasiado tiempo. Mantener tu equipo limpio
            es una parte importante de su cuidado.
        </p>

        <p>
            En PSJPROS puedes solicitar información
            y comunicar las características de tu computadora
            para recibir orientación sobre el servicio.
        </p>

        <a class="psj-boton" href="{{ route('solicitar') }}">
            Solicitar limpieza de computadora
        </a>

    </section>

</div>

@endsection


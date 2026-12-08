
@extends('layouts.app')

@section('title', 'Revisión de batería y energía')

@section('content')
<div class="psj-pagina-extra">

    {{-- PORTADA --}}
    <header class="psj-extra-hero">
        <span class="psj-extra-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>
        <h1>Revisión de batería y energía</h1>
        <p class="psj-extra-subtitulo">
            Evalúa la autonomía, carga y alimentación eléctrica de tu laptop.
        </p>
        <p>
            En PSJPROS revisamos el estado de la batería, adaptadores
            de corriente, conectores y sistemas de alimentación.
            Identificamos síntomas de carga irregular, apagados inesperados,
            pérdida de autonomía y otros problemas relacionados con la energía.
        </p>
        <a class="psj-boton" href="{{ route('contacto') }}">Solicitar información</a>
    </header>

    {{-- INTRODUCCIÓN --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CONOCE NUESTRO SERVICIO</span>
            <h2>¿Por qué es importante revisar la batería y la alimentación?</h2>
            <p>
                La batería permite utilizar una laptop sin permanecer
                conectada a una toma de corriente. El sistema de alimentación
                también protege y distribuye la energía necesaria para
                el funcionamiento de sus componentes.
                Cuando alguno de estos elementos presenta fallas,
                el equipo puede perder autonomía, dejar de cargar
                o apagarse inesperadamente.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Batería</h3>
                <p>
                    Almacena energía para permitir que la computadora
                    funcione sin estar conectada directamente
                    al adaptador de corriente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Adaptador de corriente</h3>
                <p>
                    Proporciona la energía eléctrica que necesita
                    la laptop y permite recargar la batería
                    cuando el equipo lo admite.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Sistema de alimentación</h3>
                <p>
                    Incluye conectores y circuitos internos
                    encargados de gestionar la entrada y distribución
                    de energía dentro del equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- ESTADO DE BATERÍA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>DIAGNÓSTICO DE BATERÍA</span>
            <h2>Evaluación del estado de la batería</h2>
            <p>
                Analizamos el comportamiento de la batería para conocer
                su condición general, capacidad disponible y posibles
                señales de desgaste.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Capacidad de carga</h3>
                <p>
                    Comparamos la capacidad de diseño con la capacidad
                    máxima actual para identificar una posible reducción
                    de autonomía por desgaste.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Ciclos de carga</h3>
                <p>
                    Revisamos la información disponible sobre los ciclos
                    de carga y descarga para conocer el historial
                    de utilización de la batería.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⏱️</span>
                <h3>Duración de la batería</h3>
                <p>
                    Evaluamos cuánto tiempo puede funcionar el equipo
                    sin conexión eléctrica y si la autonomía corresponde
                    con su estado y características.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura</h3>
                <p>
                    Consideramos las condiciones de temperatura
                    del equipo, ya que el calor excesivo puede afectar
                    el rendimiento y la vida útil de la batería.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Reconocimiento del sistema</h3>
                <p>
                    Comprobamos si el sistema operativo detecta
                    correctamente la batería y muestra información
                    sobre su estado y nivel de carga.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>Señales de desgaste</h3>
                <p>
                    Identificamos comportamientos como descargas rápidas,
                    porcentajes inestables, carga irregular
                    o apagados inesperados.
                </p>
            </article>
        </div>
    </section>

    {{-- ADAPTADOR --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>ALIMENTACIÓN ELÉCTRICA</span>
            <h2>Revisión del adaptador de corriente</h2>
            <p>
                El adaptador es fundamental para proporcionar
                energía a la computadora. Una falla en este componente
                puede provocar que la batería no cargue
                o que el equipo no encienda.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Cable de alimentación</h3>
                <p>
                    Inspeccionamos el cable para detectar cortes,
                    dobleces excesivos, desgaste del aislamiento
                    y conexiones flojas.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>Voltaje y potencia</h3>
                <p>
                    Verificamos que las especificaciones eléctricas
                    del adaptador sean apropiadas para el modelo
                    de laptop y los requisitos del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Capacidad de alimentación</h3>
                <p>
                    Comprobamos que el adaptador proporcione
                    la alimentación necesaria durante el uso
                    y la recarga del equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔧</span>
                <h3>Conector de corriente</h3>
                <p>
                    Revisamos el estado físico del conector,
                    su ajuste y posibles señales de daño
                    o falsos contactos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Temperatura del adaptador</h3>
                <p>
                    Observamos si presenta calentamiento anormal,
                    daños visibles o comportamientos que puedan
                    indicar un problema de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Prueba con adaptador compatible</h3>
                <p>
                    Cuando es posible, realizamos pruebas
                    con una fuente de alimentación compatible
                    para ayudar a identificar el origen de la falla.
                </p>
            </article>
        </div>
    </section>

    {{-- CONECTOR Y CIRCUITOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPONENTES INTERNOS</span>
            <h2>Revisión del conector y circuito de carga</h2>
            <p>
                Cuando la batería y el adaptador parecen funcionar
                correctamente, es importante revisar los elementos
                internos responsables de recibir y administrar
                la energía.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Puerto de carga</h3>
                <p>
                    Revisamos el conector de entrada para detectar
                    holguras, daños físicos, suciedad
                    o problemas de contacto.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Circuito de alimentación</h3>
                <p>
                    Evaluamos posibles fallas en los componentes
                    encargados de administrar la energía
                    que recibe la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Conexiones internas</h3>
                <p>
                    Cuando el diseño del equipo lo permite,
                    comprobamos conexiones relacionadas
                    con la batería y el sistema de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🖥️</span>
                <h3>Reconocimiento en BIOS o UEFI</h3>
                <p>
                    Revisamos la información disponible
                    en el firmware para identificar si la batería
                    y los componentes relacionados son detectados.
                </p>
            </article>
        </div>
    </section>

    {{-- SÍNTOMAS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>IDENTIFICACIÓN DE PROBLEMAS</span>
            <h2>Señales de que tu laptop necesita una revisión</h2>
            <p>
                Algunos síntomas pueden indicar desgaste de batería,
                fallas en el adaptador o problemas en el sistema
                interno de alimentación.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>La batería dura muy poco</h3>
                <p>
                    El equipo pierde carga rápidamente
                    incluso cuando se utiliza para actividades
                    de bajo consumo energético.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>No carga la batería</h3>
                <p>
                    La computadora permanece conectada
                    al adaptador, pero el porcentaje
                    no aumenta.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Solo funciona conectada</h3>
                <p>
                    El equipo se apaga al desconectar
                    el adaptador, lo que puede indicar
                    una batería deteriorada o no reconocida.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔄</span>
                <h3>Porcentaje inestable</h3>
                <p>
                    El nivel de carga cambia bruscamente
                    o muestra valores que no corresponden
                    con el tiempo de utilización.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚡</span>
                <h3>El adaptador se desconecta</h3>
                <p>
                    La carga se interrumpe al mover
                    ligeramente el cable o el conector
                    de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Calentamiento anormal</h3>
                <p>
                    La batería, el adaptador o la zona
                    del conector presentan temperaturas
                    inusuales durante el funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💻</span>
                <h3>La laptop no enciende</h3>
                <p>
                    El equipo no responde al botón
                    de encendido y puede presentar
                    una falla en su alimentación eléctrica.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📢</span>
                <h3>Advertencias del sistema</h3>
                <p>
                    El sistema operativo muestra mensajes
                    sobre batería, alimentación o necesidad
                    de revisión del componente.
                </p>
            </article>
        </div>
    </section>

    {{-- PROCESO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>PROCEDIMIENTO TÉCNICO</span>
            <h2>¿Cómo realizamos la revisión de batería y energía?</h2>
            <p>
                Seguimos un proceso ordenado para identificar
                el origen del problema y determinar
                las alternativas de solución.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">01</span>
                <h3>Recepción del equipo</h3>
                <p>
                    Registramos el modelo de la laptop
                    y los síntomas relacionados con
                    la batería o la alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">02</span>
                <h3>Inspección visual</h3>
                <p>
                    Revisamos el adaptador, cable,
                    conector de carga y condiciones
                    físicas de la computadora.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">03</span>
                <h3>Evaluación de batería</h3>
                <p>
                    Consultamos la información disponible
                    sobre capacidad, carga, desgaste
                    y reconocimiento del componente.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">04</span>
                <h3>Prueba del adaptador</h3>
                <p>
                    Comprobamos las especificaciones
                    y el funcionamiento de la fuente
                    de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">05</span>
                <h3>Revisión de conexiones</h3>
                <p>
                    Evaluamos el puerto de carga
                    y las conexiones relacionadas
                    con el suministro de energía.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">06</span>
                <h3>Diagnóstico técnico</h3>
                <p>
                    Analizamos los resultados para determinar
                    si el problema se relaciona con la batería,
                    el adaptador o algún componente interno.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">07</span>
                <h3>Propuesta de solución</h3>
                <p>
                    Explicamos las opciones disponibles,
                    los componentes que podrían requerir
                    atención y las recomendaciones necesarias.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">08</span>
                <h3>Verificación final</h3>
                <p>
                    Después de la intervención autorizada,
                    comprobamos el encendido, la carga
                    y el funcionamiento general del equipo.
                </p>
            </article>
        </div>
    </section>

    {{-- REEMPLAZO DE BATERÍA --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RENOVACIÓN DE COMPONENTES</span>
            <h2>Evaluación para reemplazo de batería</h2>
            <p>
                Cuando una batería presenta desgaste avanzado
                o daños, puede ser necesario evaluar
                su reemplazo por un componente compatible.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔎</span>
                <h3>Identificación del modelo</h3>
                <p>
                    Verificamos el modelo de laptop
                    y la referencia de la batería
                    que utiliza el fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📋</span>
                <h3>Compatibilidad</h3>
                <p>
                    Revisamos voltaje, capacidad,
                    dimensiones, conexión y especificaciones
                    del componente de reemplazo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛠️</span>
                <h3>Instalación adecuada</h3>
                <p>
                    Consideramos el procedimiento de instalación
                    correspondiente al diseño del equipo
                    y las indicaciones del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Pruebas posteriores</h3>
                <p>
                    Comprobamos el reconocimiento de la batería,
                    la carga y el comportamiento general
                    después de su instalación.
                </p>
            </article>
        </div>
    </section>

    {{-- CUIDADOS --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>CUIDADO Y PREVENCIÓN</span>
            <h2>Recomendaciones para cuidar la batería de tu laptop</h2>
            <p>
                Los hábitos de uso y las condiciones ambientales
                pueden influir en el desgaste de la batería.
                Estas recomendaciones ayudan a conservarla.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🌡️</span>
                <h3>Evita el calor excesivo</h3>
                <p>
                    Utiliza la laptop sobre superficies
                    que permitan una ventilación adecuada
                    y evita bloquear sus salidas de aire.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Utiliza cargadores compatibles</h3>
                <p>
                    Emplea adaptadores que cumplan
                    con las especificaciones eléctricas
                    recomendadas para tu equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">⚙️</span>
                <h3>Configura el ahorro de energía</h3>
                <p>
                    Ajusta el brillo, suspensión y opciones
                    de energía para reducir el consumo
                    cuando no necesitas el máximo rendimiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔋</span>
                <h3>Evita descargas frecuentes al límite</h3>
                <p>
                    Procura mantener hábitos de carga
                    adecuados y sigue las recomendaciones
                    específicas del fabricante.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🧹</span>
                <h3>Mantén ventilado el equipo</h3>
                <p>
                    Conserva limpias las entradas y salidas
                    de aire para reducir el calentamiento
                    durante el funcionamiento.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">📊</span>
                <h3>Revisa periódicamente su estado</h3>
                <p>
                    Consulta la información de batería
                    disponible en el sistema para detectar
                    cambios importantes en su capacidad.
                </p>
            </article>
        </div>
    </section>

    {{-- SEGURIDAD --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>SEGURIDAD ELÉCTRICA</span>
            <h2>Precauciones importantes durante la revisión</h2>
            <p>
                Las baterías y los componentes eléctricos
                requieren manipulación cuidadosa para evitar
                daños al equipo y riesgos para las personas.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">⚠️</span>
                <h3>No utilices baterías hinchadas</h3>
                <p>
                    Si la batería está inflada, deja de utilizar
                    el equipo y solicita una revisión técnica.
                    No la presiones, perfores ni intentes abrirla.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🔌</span>
                <h3>Evita adaptadores dañados</h3>
                <p>
                    No utilices cargadores con cables expuestos,
                    conectores quemados o señales de daño eléctrico.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">💧</span>
                <h3>Protege el equipo de líquidos</h3>
                <p>
                    La humedad puede provocar cortocircuitos
                    y daños en los circuitos de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🛠️</span>
                <h3>Evita desmontajes improvisados</h3>
                <p>
                    Algunos equipos utilizan baterías internas
                    y conexiones delicadas que requieren
                    procedimientos adecuados.
                </p>
            </article>
        </div>
    </section>

    {{-- PREGUNTAS FRECUENTES --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>RESOLVEMOS TUS DUDAS</span>
            <h2>Preguntas frecuentes sobre batería y energía</h2>
            <p>
                Conoce las respuestas a algunas de las dudas
                más habituales sobre carga, autonomía
                y alimentación de laptops.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué mi laptop no carga?</h3>
                <p>
                    Puede deberse a un adaptador defectuoso,
                    un conector dañado, una batería desgastada
                    o una falla en el circuito de alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Por qué la batería dura tan poco?</h3>
                <p>
                    Puede existir desgaste por uso,
                    consumo elevado de energía, temperatura
                    excesiva o aplicaciones que utilizan
                    muchos recursos.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Puedo utilizar la laptop conectada?</h3>
                <p>
                    Muchos modelos permiten utilizarse
                    conectados al adaptador, pero es importante
                    seguir las recomendaciones del fabricante
                    y mantener una buena ventilación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Cuándo debo cambiar la batería?</h3>
                <p>
                    Cuando presenta desgaste importante,
                    autonomía insuficiente, fallas persistentes
                    o daños físicos que impiden utilizarla
                    de forma segura.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Cualquier cargador sirve para mi laptop?</h3>
                <p>
                    No. Debe cumplir con las especificaciones
                    de voltaje, potencia, conexión y compatibilidad
                    indicadas para el equipo.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">?</span>
                <h3>¿Qué hago si la batería está inflada?</h3>
                <p>
                    Suspende el uso y la carga del equipo.
                    No manipules ni perfores la batería;
                    solicita atención técnica especializada.
                </p>
            </article>
        </div>
    </section>

    {{-- COMPROMISO --}}
    <section class="psj-extra-section">
        <div class="psj-extra-encabezado">
            <span>COMPROMISO PSJPROS</span>
            <h2>Cuidamos la energía y el funcionamiento de tu equipo</h2>
            <p>
                Nuestro objetivo es ayudarte a identificar
                problemas de batería y alimentación mediante
                una revisión ordenada, recomendaciones claras
                y pruebas relacionadas con el servicio solicitado.
            </p>
        </div>

        <div class="psj-extra-grid">
            <article class="psj-card">
                <span class="psj-card-icono">🔍</span>
                <h3>Diagnóstico detallado</h3>
                <p>
                    Analizamos los síntomas y revisamos
                    los elementos relacionados con la alimentación.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">🤝</span>
                <h3>Comunicación clara</h3>
                <p>
                    Explicamos los resultados y las opciones
                    disponibles antes de realizar una intervención.
                </p>
            </article>

            <article class="psj-card">
                <span class="psj-card-icono">✓</span>
                <h3>Verificación funcional</h3>
                <p>
                    Comprobamos el comportamiento del equipo
                    después de los procedimientos autorizados.
                </p>
            </article>
        </div>
    </section>

    {{-- LLAMADO FINAL --}}
    <section class="psj-extra-section psj-extra-destacado">
        <h2>¿Tu laptop tiene problemas de batería o carga?</h2>
        <p>
            Cuéntanos si tu equipo no carga, se descarga rápidamente,
            se apaga inesperadamente o presenta problemas
            con el adaptador de corriente.
            En PSJPROS te orientaremos sobre el siguiente paso.
        </p>
        <a class="psj-boton" href="{{ route('solicitar') }}">Solicitar servicio</a>
    </section>

</div>
@endsection


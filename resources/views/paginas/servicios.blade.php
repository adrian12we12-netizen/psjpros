
@extends('layouts.app')

@section('title', 'Servicios')

@section('content')

<section class="seccion-pagina">

    {{-- INTRODUCCIÓN PRINCIPAL --}}
    <div class="seccion-introduccion">
        <span class="bienvenida-etiqueta">PSJPROS | SOLUCIONES TECNOLÓGICAS</span>

        <h2>
            Servicios profesionales para
            <span>tus equipos de cómputo.</span>
        </h2>

        <p>
            En PSJPROS encontrarás información, orientación y soluciones
            tecnológicas para mantener tus dispositivos en excelentes
            condiciones. Contamos con diferentes áreas enfocadas en el
            mantenimiento, diagnóstico, reparación, seguridad y optimización
            de equipos informáticos.
        </p>

        <p>
            Nuestro propósito es ayudarte a comprender el funcionamiento
            de tus dispositivos, identificar posibles fallas y conocer
            alternativas para mejorar su rendimiento y prolongar su vida útil.
        </p>

        <a href="{{ route('solicitar') }}" class="boton-explorar">
            Solicitar asistencia
            <span>→</span>
        </a>
    </div>

    {{-- PRESENTACIÓN --}}
    <div class="servicios-presentacion">
        <div class="servicios-presentacion-texto">
            <span class="bienvenida-etiqueta">TECNOLOGÍA A TU ALCANCE</span>

            <h2>La solución adecuada comienza con el cuidado de tus equipos.</h2>

            <p>
                Una computadora necesita mantenimiento, seguridad y atención
                para funcionar correctamente. El uso diario, el polvo, las
                temperaturas elevadas, los programas innecesarios y las
                actualizaciones pendientes pueden afectar su funcionamiento.
            </p>

            <p>
                Por eso reunimos diferentes áreas tecnológicas que te ayudarán
                a conocer, prevenir e identificar problemas en tus dispositivos.
                Cada servicio está pensado para explicar sus características,
                beneficios y aspectos importantes.
            </p>

            <p>
                En PSJPROS buscamos que la tecnología sea más sencilla de
                comprender. Queremos que conozcas las opciones disponibles
                antes de tomar decisiones sobre el mantenimiento o reparación
                de tu computadora.
            </p>

            <a href="{{ route('contacto') }}" class="boton-explorar">
                Conoce cómo contactarnos →
            </a>
        </div>

        <div class="servicios-presentacion-panel">
            <div class="panel-icono">💻</div>
            <h3>PSJPROS</h3>
            <p>Soluciones inteligentes para un mejor rendimiento tecnológico.</p>

            <div class="panel-indicador">
                <span>✓</span> Orientación tecnológica
            </div>

            <div class="panel-indicador">
                <span>✓</span> Información especializada
            </div>

            <div class="panel-indicador">
                <span>✓</span> Cuidado de dispositivos
            </div>

            <div class="panel-indicador">
                <span>✓</span> Diagnóstico y prevención
            </div>

            <div class="panel-indicador">
                <span>✓</span> Soluciones informáticas
            </div>
        </div>
    </div>

    {{-- ÁREAS DE SERVICIO --}}
    <div class="servicios-titulo-seccion">
        <span class="bienvenida-etiqueta">NUESTRAS ESPECIALIDADES</span>
        <h2>Explora nuestras áreas de servicio</h2>
        <p>
            Conoce las diferentes categorías que forman parte de nuestras
            soluciones tecnológicas y descubre cómo pueden ayudarte.
        </p>
    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">⚙</div>
            <h3>Mantenimiento preventivo</h3>
            <p>
                El mantenimiento preventivo permite conservar los equipos
                en buenas condiciones mediante revisiones periódicas,
                limpieza de componentes y acciones para reducir el riesgo
                de fallas.
            </p>
            <ul>
                <li>Limpieza física del equipo.</li>
                <li>Revisión de ventiladores y ventilación.</li>
                <li>Prevención de sobrecalentamiento.</li>
                <li>Comprobación de conexiones.</li>
                <li>Revisión de almacenamiento.</li>
                <li>Recomendaciones de conservación.</li>
            </ul>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">⌘</div>
            <h3>Software y sistemas</h3>
            <p>
                El software es fundamental para el funcionamiento de una
                computadora. Su correcta instalación, configuración y
                actualización ayuda a mantener un entorno estable y seguro.
            </p>
            <ul>
                <li>Instalación de programas.</li>
                <li>Actualizaciones del sistema operativo.</li>
                <li>Instalación y actualización de controladores.</li>
                <li>Administración de aplicaciones.</li>
                <li>Solución de errores de software.</li>
                <li>Configuración de herramientas de trabajo.</li>
            </ul>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">▣</div>
            <h3>Hardware y componentes</h3>
            <p>
                El hardware reúne las piezas físicas de una computadora.
                Conocer sus características permite identificar componentes,
                comprobar compatibilidades y realizar mejoras.
            </p>
            <ul>
                <li>Memoria RAM.</li>
                <li>Discos duros y unidades SSD.</li>
                <li>Procesadores y tarjetas madre.</li>
                <li>Tarjetas gráficas.</li>
                <li>Fuentes de alimentación.</li>
                <li>Compatibilidad entre componentes.</li>
            </ul>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">🔒</div>
            <h3>Seguridad informática</h3>
            <p>
                La seguridad informática ayuda a proteger los dispositivos
                y la información frente a amenazas digitales, accesos no
                autorizados y programas maliciosos.
            </p>
            <ul>
                <li>Protección contra virus y malware.</li>
                <li>Uso responsable de contraseñas.</li>
                <li>Copias de seguridad.</li>
                <li>Navegación segura.</li>
                <li>Actualizaciones de seguridad.</li>
                <li>Protección de archivos personales.</li>
            </ul>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">↗</div>
            <h3>Optimización de equipos</h3>
            <p>
                La optimización busca mejorar la respuesta de una computadora
                mediante la revisión de sus recursos, la administración
                de aplicaciones y la organización del sistema.
            </p>
            <ul>
                <li>Administración de almacenamiento.</li>
                <li>Control de programas de inicio.</li>
                <li>Limpieza de archivos temporales.</li>
                <li>Revisión del uso de memoria RAM.</li>
                <li>Identificación de procesos innecesarios.</li>
                <li>Mejora de la estabilidad del sistema.</li>
            </ul>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">＋</div>
            <h3>Orientación técnica</h3>
            <p>
                La orientación técnica permite conocer posibles causas
                de problemas informáticos y entender qué alternativas
                existen para atender cada situación.
            </p>
            <ul>
                <li>Identificación de fallas.</li>
                <li>Diagnóstico inicial.</li>
                <li>Recomendaciones técnicas.</li>
                <li>Orientación sobre soluciones.</li>
                <li>Revisión de necesidades del usuario.</li>
                <li>Información sobre mantenimiento.</li>
            </ul>
        </article>

    </div>

    {{-- SERVICIOS COMPLEMENTARIOS --}}
    <div class="servicios-titulo-seccion">
        <span class="bienvenida-etiqueta">ATENCIÓN TECNOLÓGICA</span>
        <h2>¿Qué podemos ayudarte a conocer?</h2>
        <p>
            También puedes explorar temas específicos relacionados con
            el funcionamiento, reparación, seguridad y cuidado de tus dispositivos.
        </p>
    </div>

    <div class="servicios-lista">

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🖥️</div>
            <div>
                <h3>Computadoras de escritorio</h3>
                <p>
                    Información sobre mantenimiento, componentes, rendimiento
                    y funcionamiento de equipos de escritorio. Puedes conocer
                    las características de sus piezas, identificar fallas
                    frecuentes y explorar opciones de actualización.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">💻</div>
            <div>
                <h3>Equipos portátiles</h3>
                <p>
                    Recomendaciones para cuidar laptops, conservar su batería,
                    mantener una temperatura adecuada y revisar componentes
                    como pantalla, teclado, memoria y almacenamiento.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🌐</div>
            <div>
                <h3>Conectividad y redes</h3>
                <p>
                    Conoce conceptos básicos sobre conexiones inalámbricas,
                    redes locales, adaptadores de red, configuración de
                    internet y solución de problemas frecuentes de conexión.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">💾</div>
            <div>
                <h3>Respaldo de información</h3>
                <p>
                    Aprende a conservar tus archivos importantes mediante
                    copias de seguridad, almacenamiento externo y servicios
                    en la nube. Conoce cómo organizar tus respaldos para
                    reducir el riesgo de perder información.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🦠</div>
            <div>
                <h3>Detección de virus y amenazas</h3>
                <p>
                    Identifica señales de posibles infecciones, conoce
                    los tipos de malware y descubre medidas para proteger
                    tus archivos, programas y datos personales.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🔧</div>
            <div>
                <h3>Reparación y diagnóstico</h3>
                <p>
                    Conoce cómo se revisan los componentes físicos y el
                    sistema operativo para identificar fallas, determinar
                    posibles causas y evaluar alternativas de reparación.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">📀</div>
            <div>
                <h3>Instalación de sistemas operativos</h3>
                <p>
                    Aprende sobre la instalación y configuración de sistemas
                    operativos, controladores, actualizaciones y herramientas
                    necesarias para comenzar a utilizar un equipo.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🚀</div>
            <div>
                <h3>Actualización de componentes</h3>
                <p>
                    Explora las posibilidades de ampliar memoria RAM,
                    instalar unidades SSD, cambiar componentes y mejorar
                    las capacidades de una computadora.
                </p>
            </div>
        </div>

    </div>

    {{-- PROCESO DE ATENCIÓN --}}
    <div class="servicios-titulo-seccion">
        <span class="bienvenida-etiqueta">NUESTRO MÉTODO</span>
        <h2>¿Cómo comienza la atención de un equipo?</h2>
        <p>
            Una revisión organizada permite comprender mejor el problema
            y elegir los siguientes pasos de manera informada.
        </p>
    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">01</div>
            <h3>Recepción de la solicitud</h3>
            <p>
                El usuario describe el equipo, sus características y los
                síntomas que presenta. Esta información ayuda a conocer
                el problema desde el principio.
            </p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">02</div>
            <h3>Revisión inicial</h3>
            <p>
                Se recopilan datos sobre el funcionamiento del dispositivo,
                sus componentes, sistema operativo y condiciones generales.
            </p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">03</div>
            <h3>Identificación del problema</h3>
            <p>
                Se analizan los síntomas y se realizan comprobaciones
                para determinar las posibles causas de la falla.
            </p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">04</div>
            <h3>Propuesta de solución</h3>
            <p>
                Se explican las alternativas disponibles, los componentes
                que podrían requerir atención y las recomendaciones pertinentes.
            </p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">05</div>
            <h3>Atención y comprobación</h3>
            <p>
                Cuando se autoriza el trabajo, se realiza la intervención
                correspondiente y se comprueba el funcionamiento del equipo.
            </p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">06</div>
            <h3>Recomendaciones finales</h3>
            <p>
                Se proporcionan indicaciones para conservar el dispositivo,
                prevenir problemas y aprovechar mejor sus recursos.
            </p>
        </article>

    </div>

    {{-- BENEFICIOS --}}
    <div class="servicios-beneficios">
        <div class="servicios-titulo-seccion">
            <span class="bienvenida-etiqueta">¿POR QUÉ PSJPROS?</span>
            <h2>Una experiencia tecnológica más sencilla</h2>
            <p>
                Queremos que encuentres información útil y comprensible
                para cuidar tus dispositivos y conocer mejor las soluciones
                informáticas disponibles.
            </p>
        </div>

        <div class="beneficios-grid">

            <div class="beneficio-item">
                <span>🎯</span>
                <h3>Información clara</h3>
                <p>
                    Contenido organizado para comprender mejor cada tema
                    y conocer los aspectos importantes de la tecnología.
                </p>
            </div>

            <div class="beneficio-item">
                <span>🛠️</span>
                <h3>Enfoque práctico</h3>
                <p>
                    Recomendaciones útiles para el cuidado, mantenimiento
                    y aprovechamiento de tus equipos.
                </p>
            </div>

            <div class="beneficio-item">
                <span>🔍</span>
                <h3>Fácil exploración</h3>
                <p>
                    Diferentes categorías para encontrar información
                    relacionada con tus necesidades tecnológicas.
                </p>
            </div>

            <div class="beneficio-item">
                <span>🤝</span>
                <h3>Orientación</h3>
                <p>
                    Un espacio para comunicar tus dudas y solicitar
                    información sobre los problemas de tus dispositivos.
                </p>
            </div>

        </div>
    </div>

    {{-- RECOMENDACIONES PARA CUIDAR TU EQUIPO --}}
    <div class="servicios-titulo-seccion">
        <span class="bienvenida-etiqueta">CUIDA TU TECNOLOGÍA</span>
        <h2>Consejos para conservar tu computadora</h2>
        <p>
            Los buenos hábitos de uso ayudan a reducir problemas y
            mantener los dispositivos en mejores condiciones.
        </p>
    </div>

    <div class="servicios-lista">

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🌡️</div>
            <div>
                <h3>Evita las temperaturas elevadas</h3>
                <p>
                    Mantén libres las salidas de aire, utiliza las laptops
                    sobre superficies firmes y evita cubrir sus ventilaciones.
                    El calor excesivo puede afectar el rendimiento y la vida
                    útil de algunos componentes.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🔌</div>
            <div>
                <h3>Utiliza accesorios adecuados</h3>
                <p>
                    Comprueba que los cargadores, cables y dispositivos
                    externos sean compatibles con tu equipo. Evita utilizar
                    conexiones dañadas o adaptadores de características
                    desconocidas.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">🔄</div>
            <div>
                <h3>Mantén el sistema actualizado</h3>
                <p>
                    Revisa periódicamente las actualizaciones del sistema
                    operativo y de tus aplicaciones. Las actualizaciones
                    pueden incluir correcciones, mejoras y medidas de seguridad.
                </p>
            </div>
        </div>

        <div class="servicio-lista-item">
            <div class="servicio-lista-icono">📁</div>
            <div>
                <h3>Realiza copias de seguridad</h3>
                <p>
                    Conserva una copia de tus documentos, fotografías y
                    archivos importantes en un dispositivo externo o en
                    un servicio de almacenamiento confiable.
                </p>
            </div>
        </div>

    </div>

    {{-- LLAMADO A LA ACCIÓN --}}
    <div class="servicios-llamada">
        <span class="bienvenida-etiqueta">ESTAMOS PARA AYUDARTE</span>

        <h2>¿Tu equipo presenta algún problema?</h2>

        <p>
            Cuéntanos qué sucede con tu computadora. Puedes describir
            las fallas, indicar el tipo de dispositivo y compartir
            información que nos permita comprender mejor tu situación.
            Completa nuestro formulario para registrar tu solicitud
            y conocer cómo podemos orientarte.
        </p>

        <div class="servicios-llamada-botones">
            <a href="{{ route('solicitar') }}" class="boton-explorar">
                Solicitar servicio →
            </a>

            <a href="{{ route('contacto') }}" class="boton-secundario">
                Contactar con PSJPROS
            </a>
        </div>
    </div>

</section>

@endsection

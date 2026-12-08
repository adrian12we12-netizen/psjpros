
@extends('layouts.app')

@section('title', 'Mantenimiento correctivo')

@section('content')
<section class="psj-extra-section">

    <div class="psj-extra-encabezado">
        <span>IDENTIFICA LOS SÍNTOMAS</span>
        <h2>Señales de que tu computadora necesita reparación</h2>
        <p>
            Algunas fallas comienzan con pequeños cambios en el comportamiento
            del equipo. Reconocerlos permite solicitar una revisión antes
            de que el problema afecte otras funciones.
        </p>
    </div>

    <div class="psj-extra-grid">

        <article class="psj-card">
            <span class="psj-card-icono">⏱</span>
            <h3>Inicio demasiado lento</h3>
            <p>
                La computadora tarda demasiado en encender, permanece
                mucho tiempo cargando o presenta dificultades para
                llegar al escritorio.
            </p>
            <p>
                Puede estar relacionado con el almacenamiento,
                el sistema operativo, los programas de inicio
                o algún componente defectuoso.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">⚠</span>
            <h3>Pantallas azules y errores</h3>
            <p>
                Aparecen mensajes de error, pantallas azules,
                reinicios inesperados o bloqueos durante el uso.
            </p>
            <p>
                Es necesario revisar la memoria, los controladores,
                el almacenamiento y la estabilidad del sistema.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">ϟ</span>
            <h3>Apagados repentinos</h3>
            <p>
                El equipo se apaga sin previo aviso o deja de funcionar
                mientras se ejecutan programas.
            </p>
            <p>
                Puede existir un problema de alimentación eléctrica,
                temperatura o funcionamiento de algún componente.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">◉</span>
            <h3>Ruidos fuera de lo normal</h3>
            <p>
                Se escuchan sonidos extraños provenientes de ventiladores
                o unidades mecánicas de almacenamiento.
            </p>
            <p>
                Estos sonidos deben revisarse para identificar
                su origen y evitar posibles daños adicionales.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">▧</span>
            <h3>Problemas de imagen</h3>
            <p>
                La pantalla permanece negra, muestra líneas,
                parpadea o presenta colores incorrectos.
            </p>
            <p>
                Se revisan las conexiones, la pantalla,
                la memoria gráfica y los componentes relacionados.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">⌘</span>
            <h3>Aplicaciones que se cierran</h3>
            <p>
                Los programas dejan de responder, se cierran
                inesperadamente o muestran mensajes de error.
            </p>
            <p>
                Se comprueba la compatibilidad, los archivos
                del sistema y los recursos disponibles.
            </p>
        </article>

    </div>
</section>


{{-- =====================================================
     14. TIPOS DE INTERVENCIÓN TÉCNICA
====================================================== --}}

<section class="psj-extra-section">

    <div class="psj-extra-encabezado">
        <span>SOLUCIONES TÉCNICAS</span>
        <h2>Tipos de reparación que pueden realizarse</h2>
        <p>
            Cada computadora presenta condiciones diferentes.
            Por ello, el tipo de intervención se determina después
            de revisar el equipo y conocer el origen de la falla.
        </p>
    </div>

    <div class="psj-extra-grid">

        <article class="psj-card">
            <span class="psj-card-icono">01</span>
            <h3>Reparación de componentes</h3>
            <p>
                Consiste en revisar conexiones, módulos, ventiladores,
                unidades de almacenamiento y otros elementos físicos.
            </p>
            <p>
                Cuando una pieza no puede repararse de forma adecuada,
                se evalúa la posibilidad de sustituirla por una compatible.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">02</span>
            <h3>Corrección del sistema operativo</h3>
            <p>
                Se revisan errores de inicio, archivos dañados,
                configuraciones incorrectas y problemas que afectan
                la estabilidad del sistema.
            </p>
            <p>
                Según el diagnóstico, pueden realizarse reparaciones
                del sistema o procedimientos de recuperación.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">03</span>
            <h3>Reinstalación de programas</h3>
            <p>
                Se revisan las aplicaciones que presentan errores
                y se determina si necesitan reparación, actualización
                o una instalación nueva.
            </p>
            <p>
                Se considera la compatibilidad con el sistema operativo
                y los recursos disponibles.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">04</span>
            <h3>Revisión de conectividad</h3>
            <p>
                Se investigan problemas relacionados con conexiones
                de red, adaptadores, puertos y dispositivos externos.
            </p>
            <p>
                Se realizan pruebas para determinar si la falla
                corresponde al equipo o a la configuración de red.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">05</span>
            <h3>Eliminación de software malicioso</h3>
            <p>
                Se analiza la presencia de programas sospechosos,
                archivos maliciosos y configuraciones que puedan
                comprometer el funcionamiento del equipo.
            </p>
            <p>
                Se aplican herramientas de seguridad apropiadas
                para atender el problema detectado.
            </p>
        </article>

        <article class="psj-card">
            <span class="psj-card-icono">06</span>
            <h3>Recuperación de información</h3>
            <p>
                Cuando existe un problema de almacenamiento,
                se evalúan las posibilidades de recuperar documentos,
                fotografías y otros archivos.
            </p>
            <p>
                El resultado depende del estado de la unidad
                y del tipo de daño que presente.
            </p>
        </article>

    </div>
</section>


{{-- =====================================================
     15. DIAGNÓSTICO Y EVALUACIÓN
====================================================== --}}

<section class="psj-extra-section">

    <div class="psj-extra-encabezado">
        <span>ANÁLISIS DEL EQUIPO</span>
        <h2>¿Qué revisamos durante el diagnóstico?</h2>
        <p>
            Antes de realizar una reparación es importante conocer
            las condiciones generales de la computadora y comprobar
            cuáles son los elementos que pueden estar ocasionando
            el problema.
        </p>
    </div>

    <div class="psj-extra-grid">

        <article class="psj-card">
            <h3>Estado físico</h3>
            <p>
                Se inspeccionan la carcasa, los puertos, las conexiones,
                los ventiladores y las condiciones visibles de los
                componentes internos.
            </p>
        </article>

        <article class="psj-card">
            <h3>Temperaturas</h3>
            <p>
                Se comprueba el comportamiento térmico del procesador
                y otros componentes para detectar posibles problemas
                de refrigeración.
            </p>
        </article>

        <article class="psj-card">
            <h3>Memoria y almacenamiento</h3>
            <p>
                Se realizan comprobaciones para identificar errores
                en la memoria RAM y posibles problemas en discos duros
                o unidades de estado sólido.
            </p>
        </article>

        <article class="psj-card">
            <h3>Rendimiento general</h3>
            <p>
                Se observa el uso de recursos, la respuesta del sistema,
                los procesos activos y el comportamiento de las aplicaciones.
            </p>
        </article>

        <article class="psj-card">
            <h3>Seguridad del sistema</h3>
            <p>
                Se revisan alertas de seguridad, programas sospechosos
                y posibles amenazas que puedan afectar la información.
            </p>
        </article>

        <article class="psj-card">
            <h3>Compatibilidad</h3>
            <p>
                Se comprueba que los componentes, controladores
                y programas sean compatibles con la configuración
                de la computadora.
            </p>
        </article>

    </div>
</section>


{{-- =====================================================
     16. CUIDADO DE LOS COMPONENTES
====================================================== --}}

<section class="psj-extra-section">

    <div class="psj-extra-encabezado">
        <span>PROTECCIÓN DEL HARDWARE</span>
        <h2>Precauciones durante una reparación</h2>
        <p>
            Los componentes electrónicos requieren un manejo cuidadoso.
            Una intervención técnica debe realizarse con procedimientos
            apropiados para reducir riesgos durante la revisión.
        </p>
    </div>

    <div class="psj-extra-grid">

        <article class="psj-card">
            <h3>Desconexión eléctrica</h3>
            <p>
                Antes de manipular componentes internos se desconecta
                la alimentación eléctrica y se siguen las medidas
                de seguridad correspondientes.
            </p>
        </article>

        <article class="psj-card">
            <h3>Protección contra electricidad estática</h3>
            <p>
                Se utilizan precauciones antiestáticas para reducir
                el riesgo de descargas que puedan afectar circuitos
                electrónicos sensibles.
            </p>
        </article>

        <article class="psj-card">
            <h3>Manipulación cuidadosa</h3>
            <p>
                Los componentes se manipulan de manera adecuada,
                evitando ejercer presión innecesaria sobre conectores,
                tarjetas y circuitos.
            </p>
        </article>

        <article class="psj-card">
            <h3>Organización de piezas</h3>
            <p>
                Durante el desmontaje se mantiene un orden de trabajo
                para facilitar el montaje correcto y evitar extravíos.
            </p>
        </article>

        <article class="psj-card">
            <h3>Revisión de conexiones</h3>
            <p>
                Después de intervenir el equipo se comprueba que
                los conectores y componentes se encuentren colocados
                correctamente.
            </p>
        </article>

        <article class="psj-card">
            <h3>Pruebas posteriores</h3>
            <p>
                Se verifica el funcionamiento de las partes intervenidas
                antes de considerar terminado el procedimiento.
            </p>
        </article>

    </div>
</section>


{{-- =====================================================
     17. COMPROMISO DE ATENCIÓN
====================================================== --}}

<section class="psj-extra-section psj-extra-destacado">

    <h2>Nuestro compromiso con cada reparación</h2>

    <p>
        En PSJPROS consideramos que una reparación no consiste
        únicamente en cambiar una pieza o corregir un error.
        También implica comprender las necesidades del usuario,
        explicar el problema y trabajar con responsabilidad.
    </p>

    <p>
        Buscamos que cada servicio tenga un proceso ordenado:
        revisión inicial, diagnóstico, explicación de alternativas,
        autorización del trabajo y comprobación final.
    </p>

    <p>
        La comunicación clara permite que el usuario conozca
        qué sucede con su computadora, qué procedimiento se propone
        y cuáles son las limitaciones que pueden existir.
    </p>

</section>

@endsection
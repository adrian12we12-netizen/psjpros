
@extends('layouts.app')

@section('title', 'Consejos')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">
        <span class="bienvenida-etiqueta">RECOMENDACIONES PSJ FIX</span>

        <h2>
            Cuida tu tecnología
            <span>todos los días.</span>
        </h2>

        <p>
            Pequeños hábitos pueden ayudarte a mejorar
            el funcionamiento y la vida útil de tus equipos.
        </p>
    </div>

    <div class="tarjetas-contenedor">

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">✓</div>
            <h3>Mantén limpio tu equipo</h3>
            <p>Limpia regularmente el teclado, pantalla y superficies externas con productos adecuados.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">✓</div>
            <h3>Actualiza tus programas</h3>
            <p>Instala actualizaciones confiables para mejorar seguridad y funcionamiento.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">✓</div>
            <h3>Protege tus archivos</h3>
            <p>Realiza copias de seguridad de tus documentos importantes.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-azul">✓</div>
            <h3>Evita el sobrecalentamiento</h3>
            <p>Utiliza tu computadora en superficies firmes y con buena ventilación.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-cyan">✓</div>
            <h3>Usa contraseñas seguras</h3>
            <p>Combina caracteres y evita compartir tus contraseñas con otras personas.</p>
        </article>

        <article class="tarjeta">
            <div class="inicio-tarjeta-icono icono-morado">✓</div>
            <h3>Descarga con cuidado</h3>
            <p>Utiliza sitios oficiales y evita archivos de origen desconocido.</p>
        </article>

    </div>

</section>

@endsection

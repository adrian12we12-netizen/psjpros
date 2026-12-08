@extends('layouts.app')

@section('title', 'Resultados de búsqueda')

@section('content')

<div class="busqueda-contenedor">

    <div class="busqueda-hero">
        <span class="busqueda-etiqueta">PSJPROS · CENTRO TECNOLÓGICO</span>

        <h2>Resultados de búsqueda</h2>

        @if($q !== '')
            <p>Estos son los resultados para: <strong>{{ $q }}</strong></p>
        @else
            <p>Escribe algo en el buscador para encontrar información.</p>
        @endif
    </div>

    @if($q !== '')

        @if($resultados->count() > 0)

            <div class="busqueda-resumen">
                Se encontraron {{ $resultados->count() }}
                {{ $resultados->count() === 1 ? 'resultado' : 'resultados' }}.
            </div>

            <div class="busqueda-lista">

                @foreach($resultados as $resultado)

                    <a href="{{ route($resultado['ruta']) }}" class="busqueda-resultado">

                        <div class="busqueda-icono">⌕</div>

                        <div class="busqueda-informacion">
                            <h3>{{ $resultado['titulo'] }}</h3>
                            <p>{{ $resultado['descripcion'] }}</p>
                            <span>Ver contenido →</span>
                        </div>

                        <div class="busqueda-flecha">›</div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="busqueda-vacia">
                <div class="busqueda-vacia-icono">🔎</div>
                <h3>No encontramos resultados</h3>
                <p>Intenta buscar con otras palabras, por ejemplo: reparación, laptop, virus o tutoriales.</p>
                <a href="{{ route('home') }}">Volver al inicio</a>
            </div>

        @endif

    @endif

</div>

@endsection
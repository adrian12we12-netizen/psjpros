<header class="encabezado">

    <div class="encabezado-izquierda">

        <button class="boton-menu" type="button">
            ☰
        </button>

        <div class="encabezado-titulo">
            <span class="encabezado-etiqueta">
                PSJ FIX / CENTRO TECNOLÓGICO
            </span>

            <h1>@yield('title', 'Inicio')</h1>
        </div>

    </div>

    <div class="encabezado-derecha">

        <form action="{{ route('buscar') }}" method="GET" class="buscador-psj">
            <input
                type="search"
                name="q"
                placeholder="Buscar servicios, páginas..."
                value="{{ request('q') }}"
                aria-label="Buscar en PSJPROS"
                required
            >

            <button type="submit" aria-label="Buscar">
                🔍
            </button>
        </form>

        <div class="estado-sistema">
            <span class="estado-indicador"></span>
            <span>Sistema activo</span>
        </div>

        <div class="usuario-icono">
            P
        </div>

    </div>

</header>
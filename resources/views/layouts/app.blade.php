<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080b11">
    <title>@yield('title', 'Inicio') | PSJPROS</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="estructura-web">
        <!-- MENÚ LATERAL -->
        @include('includes.navegacion')

        <!-- CONTENIDO DE LA PÁGINA -->
        <div class="contenido-web">
            <!-- ENCABEZADO -->
            @include('includes.encabezado')

            <!-- CONTENIDO PRINCIPAL -->
            <main class="contenido-principal">
                @yield('content')
            </main>

            <!-- PIE DE PÁGINA -->
            @include('includes.pie')
        </div>
    </div>
</body>
</html>

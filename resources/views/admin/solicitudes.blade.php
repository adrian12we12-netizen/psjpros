
@extends('layouts.app')

@section('title', 'Administración de solicitudes')

@section('content')

<section class="seccion-pagina">

    <div class="seccion-introduccion">

        <span class="etiqueta-seccion">
            PANEL ADMINISTRATIVO
        </span>

        <h2>Solicitudes de servicio</h2>

        <p>
            Consulta y revisa las solicitudes de mantenimiento
            y reparación registradas en PSJ FIX.
        </p>

    </div>

    <div class="estadisticas-solicitudes">

        <div class="estadistica-card">
            <div class="estadistica-icono">📋</div>

            <div>
                <span>Total de solicitudes</span>

                <strong>{{ $solicitudes->count() }}</strong>
            </div>
        </div>

        <div class="estadistica-card">
            <div class="estadistica-icono">🔧</div>

            <div>
                <span>Servicios registrados</span>

                <strong>{{ $solicitudes->count() }}</strong>
            </div>
        </div>

    </div>

    <div class="tabla-solicitudes">

        <div class="tabla-solicitudes-encabezado">

            <div>
                <h3>Registro de solicitudes</h3>

                <p>
                    Información recibida de los clientes
                </p>
            </div>

        </div>

        @if($solicitudes->isEmpty())

            <div class="solicitudes-vacias">

                <div class="solicitudes-vacias-icono">
                    📭
                </div>

                <h3>No hay solicitudes registradas</h3>

                <p>
                    Cuando un cliente envíe una solicitud,
                    aparecerá aquí.
                </p>

            </div>

        @else

            <div class="tabla-scroll">

                <table class="tabla-admin">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Correo</th>
                            <th>Equipo</th>
                            <th>Servicio</th>
                            <th>Descripción</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($solicitudes as $solicitud)

                            <tr>

                                <td>
                                    #{{ $solicitud->id }}
                                </td>

                                <td>
                                    {{ $solicitud->nombre }}
                                </td>

                                <td>
                                    {{ $solicitud->correo }}
                                </td>

                                <td>
                                    {{ $solicitud->equipo }}
                                </td>

                                <td>
                                    <span class="etiqueta-servicio">
                                        {{ $solicitud->servicio }}
                                    </span>
                                </td>

                                <td class="descripcion-tabla">
                                    {{ $solicitud->descripcion }}
                                </td>

                                <td>
                                    {{ $solicitud->created_at?->format('d/m/Y') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</section>

@endsection

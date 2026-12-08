
@extends('layouts.app')

@section('title', 'Panel de administración')

@section('content')

<div class="admin-panel">

    <header class="admin-hero">
        <div>
            <span class="admin-etiqueta">PSJPROS · CONTROL ADMINISTRATIVO</span>
            <h1>Panel de administración</h1>
            <p>Bienvenida, {{ auth()->user()->name }}. Administra tu centro tecnológico desde aquí.</p>
        </div>
        <div class="admin-icono">⚙</div>
    </header>

    <section class="admin-estadisticas">

        <article class="admin-card">
            <div class="admin-card-icono">👥</div>
            <div>
                <span>Usuarios registrados</span>
                <strong>{{ $totalUsuarios }}</strong>
                <small>Cuentas en PSJPROS</small>
            </div>
        </article>

        <article class="admin-card">
            <div class="admin-card-icono">✉</div>
            <div>
                <span>Mensajes recibidos</span>
                <strong>{{ $totalMensajes }}</strong>
                <small>Solicitudes y contactos</small>
            </div>
        </article>

    </section>

    <section class="admin-accesos">
        <h2>Administración del sistema</h2>

        <div class="admin-accesos-grid">

            <a href="{{ route('admin.solicitudes') }}" class="admin-acceso">
                <span>📩</span>
                <div>
                    <h3>Administrar mensajes</h3>
                    <p>Consultar las solicitudes y mensajes recibidos.</p>
                </div>
                <b>→</b>
            </a>

            <a href="{{ route('admin.usuarios') }}" class="admin-acceso">
                <span>👤</span>
                <div>
                    <h3>Administrar cuentas</h3>
                    <p>Ver, editar y eliminar cuentas de usuarios.</p>
                </div>
                <b>→</b>
            </a>

        </div>
    </section>

    <section class="admin-tabla">
        <div class="admin-tabla-titulo">
            <h2>Últimos mensajes recibidos</h2>
            <a href="{{ route('admin.solicitudes') }}">Ver todos →</a>
        </div>

        <div class="admin-tabla-contenido">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimosMensajes as $mensaje)
                        <tr>
                            <td>{{ $mensaje->nombre }}</td>
                            <td>{{ $mensaje->correo }}</td>
                            <td>{{ $mensaje->servicio ?? 'Contacto general' }}</td>
                            <td>{{ $mensaje->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Todavía no hay mensajes recibidos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-tabla">
        <div class="admin-tabla-titulo">
            <h2>Últimas cuentas registradas</h2>
        </div>

        <div class="admin-tabla-contenido">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Tipo de cuenta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimosUsuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                {{ $usuario->role === 'admin' ? 'Administrador' : 'Usuario' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">No hay cuentas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<style>
.admin-panel {
    padding: 30px;
    color: #eaf2ff;
    max-width: 1500px;
    margin: auto;
}

.admin-hero {
    background: linear-gradient(120deg,#07152e,#102d55,#123d72);
    border: 1px solid #24558c;
    border-radius: 22px;
    padding: 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 15px 40px #00152b55;
    margin-bottom: 30px;
}

.admin-etiqueta {
    color: #38d9ff;
    letter-spacing: 3px;
    font-size: 11px;
    font-weight: bold;
}

.admin-hero h1 {
    font-size: clamp(25px,4vw,38px);
    margin: 13px 0;
    color: white;
}

.admin-hero p {
    color: #b9cee8;
    margin: 0;
}

.admin-icono {
    font-size: 65px;
    color: #38d9ff;
    text-shadow: 0 0 25px #38d9ff;
}

.admin-estadisticas {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 22px;
    margin-bottom: 32px;
}

.admin-card {
    background: #0c1d35;
    border: 1px solid #24466d;
    border-radius: 18px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: .3s;
}

.admin-card:hover,
.admin-acceso:hover {
    transform: translateY(-5px);
    border-color: #38d9ff;
    box-shadow: 0 10px 30px #008cff22;
}

.admin-card-icono {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    background: #123d65;
    border-radius: 16px;
    font-size: 29px;
}

.admin-card span,
.admin-card small {
    display: block;
    color: #a9bfd9;
}

.admin-card strong {
    display: block;
    font-size: 35px;
    color: #38d9ff;
    margin: 5px 0;
}

.admin-accesos h2,
.admin-tabla h2 {
    color: white;
    font-size: 21px;
    margin-bottom: 18px;
}

.admin-accesos-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.admin-acceso {
    background: #0c1d35;
    border: 1px solid #24466d;
    border-radius: 17px;
    padding: 23px;
    display: flex;
    align-items: center;
    gap: 17px;
    text-decoration: none;
    color: white;
    transition: .3s;
}

.admin-acceso > span {
    font-size: 35px;
}

.admin-acceso h3 {
    margin: 0 0 7px;
    color: #38d9ff;
    font-size: 17px;
}

.admin-acceso p {
    margin: 0;
    color: #a9bfd9;
    font-size: 13px;
}

.admin-acceso b {
    margin-left: auto;
    font-size: 25px;
    color: #38d9ff;
}

.admin-tabla {
    background: #0c1d35;
    border: 1px solid #24466d;
    border-radius: 18px;
    padding: 23px;
    margin-bottom: 28px;
    overflow: hidden;
}

.admin-tabla-titulo {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.admin-tabla-titulo a {
    color: #38d9ff;
    text-decoration: none;
}

.admin-tabla-contenido {
    overflow-x: auto;
}

.admin-tabla table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

.admin-tabla th,
.admin-tabla td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #203954;
}

.admin-tabla th {
    color: #38d9ff;
    font-size: 13px;
}

.admin-tabla td {
    color: #d4e3f5;
    font-size: 14px;
}

@media(max-width:750px) {
    .admin-panel { padding: 15px; }
    .admin-estadisticas,
    .admin-accesos-grid { grid-template-columns: 1fr; }
    .admin-hero { padding: 24px; }
    .admin-icono { font-size: 38px; }
}
</style>

@endsection

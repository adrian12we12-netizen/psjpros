
@extends('layouts.app')

@section('title', 'Administrar cuentas')

@section('content')

<div class="admin-panel">
    <header class="admin-hero">
        <div>
            <span class="admin-etiqueta">PSJPROS · USUARIOS</span>
            <h1>Administrar cuentas</h1>
            <p>Consulta y administra las cuentas registradas en el sistema.</p>
        </div>
        <div class="admin-icono">👥</div>
    </header>

    <div class="admin-tabla">
        <h2>Cuentas registradas: {{ $usuarios->count() }}</h2>

        @if(session('success'))
            <p style="color:#38d9ff">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p style="color:#ff8585">{{ session('error') }}</p>
        @endif

        <div class="admin-tabla-contenido">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Tipo de cuenta</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                {{ $usuario->role === 'admin' ? 'Administrador' : 'Usuario' }}
                            </td>
                            <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                            <td>
                                @if($usuario->role !== 'admin')
                                    <a href="{{ route('admin.usuarios.edit', $usuario->id) }}"
                                       style="color:#38d9ff">Editar</a>

                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                          method="POST"
                                          style="display:inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta cuenta?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="background:#a9233c;color:white;border:0;padding:7px 10px;border-radius:7px;cursor:pointer">
                                            Eliminar
                                        </button>
                                    </form>
                                @else
                                    <span style="color:#38d9ff">Cuenta protegida</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No hay cuentas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p style="margin-top:20px">
            <a href="{{ route('admin.inicio') }}" style="color:#38d9ff">
                ← Volver al panel principal
            </a>
        </p>
    </div>
</div>

@endsection

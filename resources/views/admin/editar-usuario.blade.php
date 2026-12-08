
@extends('layouts.app')

@section('title', 'Editar cuenta')

@section('content')

<div class="admin-panel">
    <header class="admin-hero">
        <div>
            <span class="admin-etiqueta">PSJPROS · USUARIOS</span>
            <h1>Editar cuenta</h1>
            <p>Actualiza la información de esta cuenta.</p>
        </div>
        <div class="admin-icono">✏️</div>
    </header>

    <div class="admin-tabla" style="max-width:750px;margin:auto">

        @if($errors->any())
            <div style="color:#ff8585;margin-bottom:20px">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nombre completo</label>
            <input type="text" name="name"
                   value="{{ old('name', $usuario->name) }}"
                   required maxlength="255"
                   style="display:block;width:100%;padding:13px;margin:10px 0 20px;border-radius:9px">

            <label>Correo electrónico</label>
            <input type="email" name="email"
                   value="{{ old('email', $usuario->email) }}"
                   required maxlength="255"
                   style="display:block;width:100%;padding:13px;margin:10px 0 20px;border-radius:9px">

            <label>Nueva contraseña (opcional)</label>
            <input type="password" name="password"
                   minlength="8" autocomplete="new-password"
                   style="display:block;width:100%;padding:13px;margin:10px 0 20px;border-radius:9px">

            <label>Confirmar nueva contraseña</label>
            <input type="password" name="password_confirmation"
                   minlength="8" autocomplete="new-password"
                   style="display:block;width:100%;padding:13px;margin:10px 0 25px;border-radius:9px">

            <button type="submit"
                    style="background:#087fbd;color:white;padding:13px 24px;border:0;border-radius:9px;cursor:pointer">
                Guardar cambios
            </button>

            <a href="{{ route('admin.usuarios') }}"
               style="color:#38d9ff;margin-left:15px">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection

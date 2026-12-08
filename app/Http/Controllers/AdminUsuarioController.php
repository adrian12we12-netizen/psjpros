<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUsuarioController extends Controller
{
    // Mostrar todas las cuentas
    public function index()
    {
        $usuarios = User::latest()->get();

        return view('admin.usuarios', compact('usuarios'));
    }

    // Mostrar formulario para editar una cuenta
    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->role === 'admin') {
            abort(403, 'No puedes modificar una cuenta administradora.');
        }

        return view('admin.editar-usuario', compact('usuario'));
    }

    // Guardar los cambios
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->role === 'admin') {
            abort(403, 'No puedes modificar una cuenta administradora.');
        }

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $usuario->name = $datos['name'];
        $usuario->email = $datos['email'];

        if (!empty($datos['password'])) {
            $usuario->password = Hash::make($datos['password']);
        }

        $usuario->save();

        return redirect()->route('admin.usuarios')
            ->with('success', 'La cuenta se actualizó correctamente.');
    }

    // Eliminar una cuenta
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->role === 'admin') {
            return redirect()->route('admin.usuarios')
                ->with('error', 'No se pueden eliminar cuentas administradoras.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios')
            ->with('success', 'La cuenta fue eliminada correctamente.');
    }
}

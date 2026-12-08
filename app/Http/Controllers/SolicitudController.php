<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;

class SolicitudController extends Controller
{
    // Formulario de solicitudes de servicio
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'equipo' => 'required|string|max:255',
            'servicio' => 'required|string|max:255',
            'descripcion' => 'required|string|max:2000',
        ]);

        Solicitud::create($datos);

        return redirect()
            ->route('solicitar')
            ->with('success', '¡Tu solicitud de servicio fue registrada correctamente!');
    }

    // Formulario de contacto
    public function guardarContacto(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'mensaje' => 'required|string|max:2000',
        ]);

        Solicitud::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'equipo' => null,
            'servicio' => null,
            'descripcion' => $datos['mensaje'],
        ]);

        return redirect()
            ->route('contacto')
            ->with('success', '¡Tu mensaje fue enviado y guardado correctamente!');
    }
}

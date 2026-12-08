<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;

class AdminSolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = Solicitud::latest()->get();

        return view('admin.solicitudes', compact('solicitudes'));
    }
}

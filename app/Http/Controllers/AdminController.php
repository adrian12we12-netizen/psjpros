<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Solicitud;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsuarios = User::count();

        $totalMensajes = Solicitud::count();

        $ultimosMensajes = Solicitud::latest()->take(5)->get();

        $ultimosUsuarios = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalMensajes',
            'ultimosMensajes',
            'ultimosUsuarios'
        ));
    }
}
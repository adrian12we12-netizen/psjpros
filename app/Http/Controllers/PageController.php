<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Página principal
    public function home()
    {
        return view('home');
    }

    // Nosotros
    public function nosotros()
    {
        return view('nosotros');
    }

    // Misión
    public function mision()
    {
        return view('mision');
    }

    // Visión
    public function vision()
    {
        return view('vision');
    }

    // Servicios
    public function servicios()
    {
        return view('servicios');
    }

    // Tutoriales
    public function tutoriales()
    {
        return view('tutoriales');
    }

    // Consejos
    public function consejos()
    {
        return view('consejos');
    }

    // Solicitar servicio
    public function solicitar()
    {
        return view('solicitar');
    }

    // Contacto
    public function contacto()
    {
        return view('contacto');
    }
}

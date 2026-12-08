
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\AdminSolicitudController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUsuarioController;    
/*
|--------------------------------------------------------------------------
| ACCESO PRINCIPAL
|--------------------------------------------------------------------------
*/

// SIEMPRE mostrar inicio de sesión al abrir el sitio
Route::get('/', function (Request $request) {

    // Cerrar la sesión anterior, si existe
    Auth::logout();

    // Renovar la sesión y el token de seguridad
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Mostrar pantalla de inicio de sesión
    return view('auth.login');

})->name('login');


/*
|--------------------------------------------------------------------------
| REGISTRO DE USUARIOS
|--------------------------------------------------------------------------
*/

// Mostrar formulario de registro
Route::get('/registro', function () {
    return view('auth.register');
})->name('register');

// Procesar registro e inicio de sesión
Route::middleware('guest')->group(function () {

    Route::post('/registro', [AuthController::class, 'register'])
        ->name('register.store');

    Route::post('/iniciar-sesion', [AuthController::class, 'login'])
        ->name('login.store');

});


/*
|--------------------------------------------------------------------------
| CERRAR SESIÓN
|--------------------------------------------------------------------------
*/

Route::post('/cerrar-sesion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PÁGINAS PRIVADAS DE PSJPROS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
// Buscador de PSJPROS
Route::get('/buscar', [BusquedaController::class, 'buscar'])
    ->name('buscar');
    // Página principal
    Route::view('/inicio', 'paginas.home')->name('home');

    // Nosotros y empresa
    Route::view('/nosotros', 'paginas.nosotros')->name('nosotros');
    Route::view('/mision', 'paginas.mision')->name('mision');
    Route::view('/vision', 'paginas.vision')->name('vision');
    Route::view('/equipo', 'paginas.equipo')->name('equipo');
    Route::view('/historia', 'paginas.historia')->name('historia');
    Route::view('/valores', 'paginas.valores')->name('valores');
    Route::view('/objetivos', 'paginas.objetivos')->name('objetivos');
    Route::view('/politica-calidad', 'paginas.politica-calidad')->name('politica-calidad');
    Route::view('/infraestructura', 'paginas.infraestructura')->name('infraestructura');

    // Servicios
    Route::view('/servicios', 'paginas.servicios')->name('servicios');
    Route::view('/areas-especialidad', 'paginas.areas-especialidad')->name('areas-especialidad');
    Route::view('/mantenimiento', 'paginas.mantenimiento')
    ->name('mantenimiento');

Route::view('/mantenimiento-preventivo', 'paginas.mantenimiento-preventivo')
    ->name('mantenimiento-preventivo');

Route::view('/mantenimiento-correctivo', 'paginas.mantenimiento-correctivo')
    ->name('mantenimiento-correctivo');
    
    Route::view('/reparacion', 'paginas.reparacion')->name('reparacion');
    Route::view('/diagnostico', 'paginas.diagnostico')->name('diagnostico');
    Route::view('/limpieza-equipos', 'paginas.limpieza-equipos')->name('limpieza-equipos');
    Route::view('/instalacion-sistemas', 'paginas.instalacion-sistemas')->name('instalacion-sistemas');
    Route::view('/actualizacion-software', 'paginas.actualizacion-software')->name('actualizacion-software');
    Route::view('/eliminacion-virus', 'paginas.eliminacion-virus')->name('eliminacion-virus');
    Route::view('/recuperacion-datos', 'paginas.recuperacion-datos')->name('recuperacion-datos');
    Route::view('/optimizar-pc', 'paginas.optimizar-pc')->name('optimizar-pc');
    Route::view('/instalacion-programas', 'paginas.instalacion-programas')->name('instalacion-programas');

    // Hardware y equipos
    Route::view('/ensamble-pc', 'paginas.ensamble-pc')->name('ensamble-pc');
    Route::view('/actualizacion-hardware', 'paginas.actualizacion-hardware')->name('actualizacion-hardware');
    Route::view('/cambio-disco', 'paginas.cambio-disco')->name('cambio-disco');
    Route::view('/memoria-ram', 'paginas.memoria-ram')->name('memoria-ram');
    Route::view('/reparacion-laptop', 'paginas.reparacion-laptop')->name('reparacion-laptop');
    Route::view('/reparacion-pc', 'paginas.reparacion-pc')->name('reparacion-pc');
    Route::view('/pantalla', 'paginas.pantalla')->name('pantalla');
    Route::view('/teclado', 'paginas.teclado')->name('teclado');
    Route::view('/bateria', 'paginas.bateria')->name('bateria');

    // Redes y seguridad
    Route::view('/redes', 'paginas.redes')->name('redes');
    Route::view('/seguridad-informatica', 'paginas.seguridad-informatica')->name('seguridad-informatica');
    Route::view('/respaldo-informacion', 'paginas.respaldo-informacion')->name('respaldo-informacion');
    Route::view('/compatibilidad-componentes', 'paginas.compatibilidad-componentes')->name('compatibilidad-componentes');

    // Información y atención
    Route::view('/preguntas-frecuentes', 'paginas.preguntas-frecuentes')->name('preguntas-frecuentes');
    Route::view('/proceso-servicio', 'paginas.proceso-servicio')->name('proceso-servicio');
    Route::view('/garantia-servicio', 'paginas.garantia-servicio')->name('garantia-servicio');
    Route::view('/galeria', 'paginas.galeria')->name('galeria');
    Route::view('/testimonios', 'paginas.testimonios')->name('testimonios');
    Route::view('/ubicacion', 'paginas.ubicacion')->name('ubicacion');
    Route::view('/politica-privacidad', 'paginas.politica-privacidad')->name('politica-privacidad');
    Route::view('/terminos', 'paginas.terminos')->name('terminos');
    Route::view('/blog', 'paginas.blog')->name('blog');
    Route::view('/panel-informativo', 'paginas.panel-informativo')->name('panel-informativo');

    // Tutoriales, consejos y contacto
    Route::view('/tutoriales', 'paginas.tutoriales')->name('tutoriales');
    Route::view('/consejos', 'paginas.consejos')->name('consejos');
    Route::view('/contacto', 'paginas.contacto')->name('contacto');

Route::post('/contacto', [SolicitudController::class, 'guardarContacto'])
    ->name('contacto.guardar');

    // Solicitudes
    Route::get('/solicitar', function () {
        return view('paginas.solicitar');
    })->name('solicitar');

    Route::post('/solicitar', [SolicitudController::class, 'guardar'])
        ->name('solicitar.guardar');

    // Administración
    Route::get('/admin/solicitudes', [AdminSolicitudController::class, 'index'])
        ->name('admin.solicitudes');

});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Panel principal
    Route::get('/', [AdminController::class, 'index'])
        ->name('inicio');

    // Mensajes y solicitudes
    Route::get('/solicitudes', [AdminSolicitudController::class, 'index'])
        ->name('solicitudes');

    // Administración de cuentas
    Route::get('/usuarios', [AdminUsuarioController::class, 'index'])
        ->name('usuarios');

    Route::get('/usuarios/{id}/editar', [AdminUsuarioController::class, 'edit'])
        ->name('usuarios.edit');

    Route::put('/usuarios/{id}', [AdminUsuarioController::class, 'update'])
        ->name('usuarios.update');

    Route::delete('/usuarios/{id}', [AdminUsuarioController::class, 'destroy'])
        ->name('usuarios.destroy');

});
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusquedaController extends Controller
{
    public function buscar(Request $request)
    {
        $q = trim($request->input('q', ''));

        $paginas = [
            ['titulo' => 'Inicio', 'ruta' => 'home', 'descripcion' => 'Página principal de PSJPROS.', 'palabras' => 'principal bienvenida centro tecnológico'],
            ['titulo' => 'Nosotros', 'ruta' => 'nosotros', 'descripcion' => 'Conoce nuestra empresa y nuestros servicios.', 'palabras' => 'empresa quiénes somos'],
            ['titulo' => 'Misión', 'ruta' => 'mision', 'descripcion' => 'Nuestra misión como centro tecnológico.', 'palabras' => 'propósito compromiso'],
            ['titulo' => 'Visión', 'ruta' => 'vision', 'descripcion' => 'Nuestra visión y futuro tecnológico.', 'palabras' => 'metas futuro'],
            ['titulo' => 'Equipo', 'ruta' => 'equipo', 'descripcion' => 'Conoce a nuestro equipo de trabajo.', 'palabras' => 'personal especialistas técnicos'],
            ['titulo' => 'Historia', 'ruta' => 'historia', 'descripcion' => 'Conoce la historia de PSJPROS.', 'palabras' => 'empresa trayectoria'],
            ['titulo' => 'Valores', 'ruta' => 'valores', 'descripcion' => 'Los valores que nos representan.', 'palabras' => 'responsabilidad calidad confianza'],
            ['titulo' => 'Objetivos', 'ruta' => 'objetivos', 'descripcion' => 'Nuestros objetivos y metas.', 'palabras' => 'metas crecimiento'],
            ['titulo' => 'Política de calidad', 'ruta' => 'politica-calidad', 'descripcion' => 'Compromiso con la calidad del servicio.', 'palabras' => 'garantía satisfacción'],
            ['titulo' => 'Infraestructura', 'ruta' => 'infraestructura', 'descripcion' => 'Instalaciones y herramientas tecnológicas.', 'palabras' => 'instalaciones equipo herramientas'],

            ['titulo' => 'Servicios', 'ruta' => 'servicios', 'descripcion' => 'Conoce todos nuestros servicios informáticos.', 'palabras' => 'servicios computadoras reparación'],
            ['titulo' => 'Áreas de especialidad', 'ruta' => 'areas-especialidad', 'descripcion' => 'Nuestras áreas de especialización tecnológica.', 'palabras' => 'especialidades informática'],
            ['titulo' => 'Mantenimiento', 'ruta' => 'mantenimiento', 'descripcion' => 'Mantenimiento para computadoras y equipos.', 'palabras' => 'revisión cuidado equipo'],
            ['titulo' => 'Mantenimiento preventivo', 'ruta' => 'mantenimiento-preventivo', 'descripcion' => 'Prevención de fallas y cuidado de equipos.', 'palabras' => 'limpieza prevención rendimiento'],
            ['titulo' => 'Mantenimiento correctivo', 'ruta' => 'mantenimiento-correctivo', 'descripcion' => 'Corrección de fallas en computadoras.', 'palabras' => 'reparar fallas solución'],
            ['titulo' => 'Reparación', 'ruta' => 'reparacion', 'descripcion' => 'Soluciones para problemas físicos y técnicos.', 'palabras' => 'arreglar computadora fallas'],
            ['titulo' => 'Diagnóstico', 'ruta' => 'diagnostico', 'descripcion' => 'Identificación de fallas y problemas técnicos.', 'palabras' => 'revisión análisis detectar'],
            ['titulo' => 'Limpieza de equipos', 'ruta' => 'limpieza-equipos', 'descripcion' => 'Limpieza interna y externa de computadoras.', 'palabras' => 'polvo ventiladores temperatura'],
            ['titulo' => 'Instalación de sistemas', 'ruta' => 'instalacion-sistemas', 'descripcion' => 'Instalación y configuración de sistemas operativos.', 'palabras' => 'Windows sistema operativo'],
            ['titulo' => 'Actualización de software', 'ruta' => 'actualizacion-software', 'descripcion' => 'Actualización de programas y sistemas.', 'palabras' => 'software programas actualización'],
            ['titulo' => 'Eliminación de virus', 'ruta' => 'eliminacion-virus', 'descripcion' => 'Detección y eliminación de amenazas informáticas.', 'palabras' => 'virus malware seguridad antivirus'],
            ['titulo' => 'Recuperación de datos', 'ruta' => 'recuperacion-datos', 'descripcion' => 'Recuperación de archivos e información.', 'palabras' => 'archivos documentos información'],
            ['titulo' => 'Optimizar PC', 'ruta' => 'optimizar-pc', 'descripcion' => 'Mejora el rendimiento y velocidad de tu computadora.', 'palabras' => 'lenta velocidad rendimiento'],
            ['titulo' => 'Instalación de programas', 'ruta' => 'instalacion-programas', 'descripcion' => 'Instalación y configuración de aplicaciones.', 'palabras' => 'apps aplicaciones software'],

            ['titulo' => 'Ensamble de PC', 'ruta' => 'ensamble-pc', 'descripcion' => 'Armado y configuración de computadoras.', 'palabras' => 'armar computadora componentes'],
            ['titulo' => 'Actualización de hardware', 'ruta' => 'actualizacion-hardware', 'descripcion' => 'Mejora los componentes físicos de tu equipo.', 'palabras' => 'hardware piezas componentes'],
            ['titulo' => 'Cambio de disco', 'ruta' => 'cambio-disco', 'descripcion' => 'Sustitución y mejora de unidades de almacenamiento.', 'palabras' => 'SSD HDD almacenamiento'],
            ['titulo' => 'Memoria RAM', 'ruta' => 'memoria-ram', 'descripcion' => 'Ampliación y revisión de memoria RAM.', 'palabras' => 'memoria rendimiento velocidad'],
            ['titulo' => 'Reparación de laptop', 'ruta' => 'reparacion-laptop', 'descripcion' => 'Servicio técnico para computadoras portátiles.', 'palabras' => 'portátil notebook'],
            ['titulo' => 'Reparación de PC', 'ruta' => 'reparacion-pc', 'descripcion' => 'Reparación de computadoras de escritorio.', 'palabras' => 'desktop torre'],
            ['titulo' => 'Pantalla', 'ruta' => 'pantalla', 'descripcion' => 'Revisión y reparación de pantallas.', 'palabras' => 'monitor display imagen'],
            ['titulo' => 'Teclado', 'ruta' => 'teclado', 'descripcion' => 'Revisión y solución de problemas de teclado.', 'palabras' => 'teclas laptop periféricos'],
            ['titulo' => 'Batería', 'ruta' => 'bateria', 'descripcion' => 'Revisión y reemplazo de baterías.', 'palabras' => 'energía carga laptop'],

            ['titulo' => 'Redes', 'ruta' => 'redes', 'descripcion' => 'Configuración y soporte de redes informáticas.', 'palabras' => 'internet wifi conexión'],
            ['titulo' => 'Seguridad informática', 'ruta' => 'seguridad-informatica', 'descripcion' => 'Protección de equipos y datos.', 'palabras' => 'protección antivirus privacidad'],
            ['titulo' => 'Respaldo de información', 'ruta' => 'respaldo-informacion', 'descripcion' => 'Copias de seguridad de archivos importantes.', 'palabras' => 'backup archivos datos'],
            ['titulo' => 'Compatibilidad de componentes', 'ruta' => 'compatibilidad-componentes', 'descripcion' => 'Verifica que los componentes sean compatibles.', 'palabras' => 'hardware piezas procesador'],

            ['titulo' => 'Preguntas frecuentes', 'ruta' => 'preguntas-frecuentes', 'descripcion' => 'Respuestas a dudas comunes.', 'palabras' => 'ayuda dudas preguntas'],
            ['titulo' => 'Proceso de servicio', 'ruta' => 'proceso-servicio', 'descripcion' => 'Conoce las etapas de atención y reparación.', 'palabras' => 'pasos atención procedimiento'],
            ['titulo' => 'Garantía de servicio', 'ruta' => 'garantia-servicio', 'descripcion' => 'Información sobre garantías.', 'palabras' => 'respaldo confianza'],
            ['titulo' => 'Galería', 'ruta' => 'galeria', 'descripcion' => 'Imágenes de trabajos y actividades.', 'palabras' => 'fotografías imágenes'],
            ['titulo' => 'Testimonios', 'ruta' => 'testimonios', 'descripcion' => 'Opiniones y experiencias de clientes.', 'palabras' => 'reseñas opiniones'],
            ['titulo' => 'Ubicación', 'ruta' => 'ubicacion', 'descripcion' => 'Información sobre dónde encontrarnos.', 'palabras' => 'dirección mapa llegar'],
            ['titulo' => 'Política de privacidad', 'ruta' => 'politica-privacidad', 'descripcion' => 'Información sobre privacidad y datos.', 'palabras' => 'datos personales seguridad'],
            ['titulo' => 'Términos', 'ruta' => 'terminos', 'descripcion' => 'Términos y condiciones del sitio.', 'palabras' => 'condiciones reglas'],
            ['titulo' => 'Blog', 'ruta' => 'blog', 'descripcion' => 'Artículos e información tecnológica.', 'palabras' => 'noticias artículos tecnología'],
            ['titulo' => 'Panel informativo', 'ruta' => 'panel-informativo', 'descripcion' => 'Información y novedades de PSJPROS.', 'palabras' => 'avisos novedades'],

            ['titulo' => 'Tutoriales', 'ruta' => 'tutoriales', 'descripcion' => 'Guías y tutoriales de informática.', 'palabras' => 'aprender paso a paso guías'],
            ['titulo' => 'Consejos', 'ruta' => 'consejos', 'descripcion' => 'Consejos para cuidar tus dispositivos.', 'palabras' => 'recomendaciones computadora'],
            ['titulo' => 'Contacto', 'ruta' => 'contacto', 'descripcion' => 'Ponte en contacto con PSJPROS.', 'palabras' => 'mensaje correo atención'],
            ['titulo' => 'Solicitar servicio', 'ruta' => 'solicitar', 'descripcion' => 'Envía una solicitud de reparación o mantenimiento.', 'palabras' => 'formulario pedir servicio'],
        ];

        $resultados = collect();

        if ($q !== '') {
            $palabras = collect(preg_split('/\s+/', Str::lower($q)))
                ->filter()
                ->values();

            $resultados = collect($paginas)->filter(function ($pagina) use ($palabras) {
                $texto = Str::lower(
                    $pagina['titulo'] . ' ' .
                    $pagina['descripcion'] . ' ' .
                    $pagina['palabras']
                );

                return $palabras->every(
                    fn ($palabra) => Str::contains($texto, $palabra)
                );
            })->values();
        }

        return view('paginas.buscar', compact('q', 'resultados'));
    }
}
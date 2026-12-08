<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">P</div>
        <div class="logo-text">
            <h2>PSJ<span>PROS</span></h2>
            <p>Centro tecnológico</p>
        </div>
    </div>

    <div class="sidebar-separador"></div>

    <p class="sidebar-titulo">MENÚ PRINCIPAL</p>
    <nav class="sidebar-menu">
        <a href="{{ route('home') }}" class="menu-boton {{ request()->routeIs('home') ? 'menu-activo' : '' }}">
            <span class="menu-icono">⌂</span><span>Inicio</span>
        </a>
        <a href="{{ route('nosotros') }}" class="menu-boton {{ request()->routeIs('nosotros') ? 'menu-activo' : '' }}">
            <span class="menu-icono">♙</span><span>Nosotros</span>
        </a>
    </nav>

    <p class="sidebar-titulo">CONOCE PSJPROS</p>
    <div class="sidebar-secciones">
        <details class="sidebar-grupo">
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">✦</span> Identidad y organización</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('mision') }}" class="menu-boton"><span class="menu-icono">✦</span><span>Misión</span></a>
                <a href="{{ route('vision') }}" class="menu-boton"><span class="menu-icono">◎</span><span>Visión</span></a>
                <a href="{{ route('equipo') }}" class="menu-boton"><span class="menu-icono">♙</span><span>Equipo</span></a>
                <a href="{{ route('historia') }}" class="menu-boton"><span class="menu-icono">◷</span><span>Historia</span></a>
                <a href="{{ route('valores') }}" class="menu-boton"><span class="menu-icono">◇</span><span>Valores</span></a>
                <a href="{{ route('objetivos') }}" class="menu-boton"><span class="menu-icono">◎</span><span>Objetivos</span></a>
                <a href="{{ route('politica-calidad') }}" class="menu-boton"><span class="menu-icono">✓</span><span>Política de calidad</span></a>
                <a href="{{ route('infraestructura') }}" class="menu-boton"><span class="menu-icono">▦</span><span>Infraestructura</span></a>
            </nav>
        </details>

        <details class="sidebar-grupo" open>
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">⚙</span> Servicios y mantenimiento</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('servicios') }}" class="menu-boton"><span class="menu-icono">⚙</span><span>Servicios</span></a>
                <a href="{{ route('areas-especialidad') }}" class="menu-boton"><span class="menu-icono">▦</span><span>Áreas de especialidad</span></a>
               <a href="{{ route('mantenimiento') }}" class="menu-boton">
    <span class="menu-icono">⚙</span>
    <span>Mantenimiento general</span>
</a>

<a href="{{ route('mantenimiento-preventivo') }}" class="menu-boton">
    <span class="menu-icono">🛡</span>
    <span>Mantenimiento preventivo</span>
</a>

<a href="{{ route('mantenimiento-correctivo') }}" class="menu-boton">
    <span class="menu-icono">🔧</span>
    <span>Mantenimiento correctivo</span>
</a>
                <a href="{{ route('reparacion') }}" class="menu-boton"><span class="menu-icono">🔧</span><span>Reparación</span></a>
                <a href="{{ route('diagnostico') }}" class="menu-boton"><span class="menu-icono">⌕</span><span>Diagnóstico</span></a>
                <a href="{{ route('limpieza-equipos') }}" class="menu-boton"><span class="menu-icono">✧</span><span>Limpieza de equipos</span></a>
                <a href="{{ route('instalacion-sistemas') }}" class="menu-boton"><span class="menu-icono">▣</span><span>Instalación de sistemas</span></a>
                <a href="{{ route('actualizacion-software') }}" class="menu-boton"><span class="menu-icono">↻</span><span>Actualización de software</span></a>
                <a href="{{ route('eliminacion-virus') }}" class="menu-boton"><span class="menu-icono">⛨</span><span>Eliminación de virus</span></a>
                <a href="{{ route('recuperacion-datos') }}" class="menu-boton"><span class="menu-icono">▤</span><span>Recuperación de datos</span></a>
                <a href="{{ route('optimizar-pc') }}" class="menu-boton"><span class="menu-icono">⚡</span><span>Optimizar PC</span></a>
                <a href="{{ route('instalacion-programas') }}" class="menu-boton"><span class="menu-icono">▧</span><span>Instalación de programas</span></a>
            </nav>
        </details>

        <details class="sidebar-grupo">
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">▣</span> Hardware y componentes</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('ensamble-pc') }}" class="menu-boton"><span class="menu-icono">▣</span><span>Ensamble de PC</span></a>
                <a href="{{ route('actualizacion-hardware') }}" class="menu-boton"><span class="menu-icono">↗</span><span>Actualización de hardware</span></a>
                <a href="{{ route('cambio-disco') }}" class="menu-boton"><span class="menu-icono">▤</span><span>Cambio de disco</span></a>
                <a href="{{ route('memoria-ram') }}" class="menu-boton"><span class="menu-icono">▥</span><span>Memoria RAM</span></a>
                <a href="{{ route('reparacion-laptop') }}" class="menu-boton"><span class="menu-icono">▱</span><span>Reparación de laptop</span></a>
                <a href="{{ route('reparacion-pc') }}" class="menu-boton"><span class="menu-icono">▣</span><span>Reparación de PC</span></a>
                <a href="{{ route('pantalla') }}" class="menu-boton"><span class="menu-icono">▭</span><span>Pantalla</span></a>
                <a href="{{ route('teclado') }}" class="menu-boton"><span class="menu-icono">⌨</span><span>Teclado</span></a>
                <a href="{{ route('bateria') }}" class="menu-boton"><span class="menu-icono">▰</span><span>Batería</span></a>
                <a href="{{ route('compatibilidad-componentes') }}" class="menu-boton"><span class="menu-icono">◇</span><span>Compatibilidad de componentes</span></a>
            </nav>
        </details>

        <details class="sidebar-grupo">
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">⌁</span> Redes y seguridad</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('redes') }}" class="menu-boton"><span class="menu-icono">⌁</span><span>Redes</span></a>
                <a href="{{ route('seguridad-informatica') }}" class="menu-boton"><span class="menu-icono">⛨</span><span>Seguridad informática</span></a>
                <a href="{{ route('respaldo-informacion') }}" class="menu-boton"><span class="menu-icono">▤</span><span>Respaldo de información</span></a>
            </nav>
        </details>

        <details class="sidebar-grupo">
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">▤</span> Guías y comunidad</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('tutoriales') }}" class="menu-boton"><span class="menu-icono">▤</span><span>Tutoriales</span></a>
                <a href="{{ route('consejos') }}" class="menu-boton"><span class="menu-icono">✧</span><span>Consejos</span></a>
                <a href="{{ route('preguntas-frecuentes') }}" class="menu-boton"><span class="menu-icono">?</span><span>Preguntas frecuentes</span></a>
                <a href="{{ route('proceso-servicio') }}" class="menu-boton"><span class="menu-icono">⇢</span><span>Proceso del servicio</span></a>
                <a href="{{ route('garantia-servicio') }}" class="menu-boton"><span class="menu-icono">✓</span><span>Garantía del servicio</span></a>
                <a href="{{ route('galeria') }}" class="menu-boton"><span class="menu-icono">▧</span><span>Galería</span></a>
                <a href="{{ route('testimonios') }}" class="menu-boton"><span class="menu-icono">☆</span><span>Testimonios</span></a>
                <a href="{{ route('blog') }}" class="menu-boton"><span class="menu-icono">▤</span><span>Blog</span></a>
                <a href="{{ route('panel-informativo') }}" class="menu-boton"><span class="menu-icono">▦</span><span>Panel informativo</span></a>
            </nav>
        </details>

        <details class="sidebar-grupo">
            <summary class="sidebar-grupo-titulo"><span class="sidebar-grupo-icono">ⓘ</span> Información y políticas</summary>
            <nav class="sidebar-submenu">
                <a href="{{ route('ubicacion') }}" class="menu-boton"><span class="menu-icono">⌖</span><span>Ubicación</span></a>
                <a href="{{ route('politica-privacidad') }}" class="menu-boton"><span class="menu-icono">⛨</span><span>Política de privacidad</span></a>
                <a href="{{ route('terminos') }}" class="menu-boton"><span class="menu-icono">≡</span><span>Términos y condiciones</span></a>
            </nav>
        </details>
    </div>

    <p class="sidebar-titulo">SOPORTE TÉCNICO</p>
    <nav class="sidebar-menu">
        <a href="{{ route('solicitar') }}" class="menu-boton menu-especial {{ request()->routeIs('solicitar') ? 'menu-activo' : '' }}">
            <span class="menu-icono">＋</span><span>Solicitar servicio</span>
        </a>
        <a href="{{ route('contacto') }}" class="menu-boton {{ request()->routeIs('contacto') ? 'menu-activo' : '' }}">
            <span class="menu-icono">✉</span><span>Contacto</span>
        </a>
    </nav>

    <div class="sidebar-inferior">
        <div class="sidebar-status"></div>
        <div class="sidebar-inferior-texto">
            <strong>PSJPROS</strong>
            <small>Sistema informativo</small>
        </div>
    </div>
</aside>

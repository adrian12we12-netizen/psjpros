
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | PSJPROS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* =====================================
           FONDO FUTURISTA ANIMADO
        ===================================== */

        body {
            min-height: 100vh;
            background: #030611;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            position: relative;
            isolation: isolate;
            overflow-x: hidden;
        }

        /* Aurora de colores en movimiento */
        body::before {
            content: "";
            position: fixed;
            inset: -35%;
            z-index: -2;
            pointer-events: none;

            background:
                radial-gradient(ellipse at 15% 35%,
                    rgba(0, 255, 225, .65), transparent 24%),

                radial-gradient(ellipse at 75% 20%,
                    rgba(112, 55, 255, .65), transparent 27%),

                radial-gradient(ellipse at 85% 75%,
                    rgba(0, 130, 255, .60), transparent 29%),

                radial-gradient(ellipse at 30% 85%,
                    rgba(0, 255, 160, .40), transparent 25%),

                conic-gradient(
                    from 0deg at 50% 50%,
                    #07142c,
                    #10255a,
                    #25104c,
                    #06475a,
                    #07142c
                );

            background-size: 180% 180%;
            filter: blur(45px) saturate(1.5);

            animation: psjAurora 18s ease-in-out infinite alternate;
        }

        /* Partículas, estrellas y cuadrícula */
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;

            background-image:
                radial-gradient(circle, #ffffff 1px, transparent 2px),
                radial-gradient(circle, rgba(0, 238, 255, .95) 1px, transparent 2px),
                radial-gradient(circle, rgba(174, 115, 255, .9) 1px, transparent 2px),
                linear-gradient(rgba(65, 190, 255, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(65, 190, 255, .07) 1px, transparent 1px);

            background-size:
                155px 155px,
                210px 210px,
                270px 270px,
                65px 65px,
                65px 65px;

            background-position:
                0 0,
                70px 35px,
                120px 90px,
                0 0,
                0 0;

            opacity: .75;

            animation: psjEstrellas 35s linear infinite;
        }

        /* Animación de auroras */
        @keyframes psjAurora {
            0% {
                transform: translate(-5%, -3%) rotate(0deg) scale(1);
                background-position: 0% 0%;
                filter: blur(45px) hue-rotate(0deg) saturate(1.3);
            }

            50% {
                transform: translate(4%, 5%) rotate(12deg) scale(1.12);
                background-position: 100% 50%;
                filter: blur(55px) hue-rotate(45deg) saturate(1.6);
            }

            100% {
                transform: translate(-2%, 2%) rotate(-10deg) scale(1.06);
                background-position: 0% 100%;
                filter: blur(48px) hue-rotate(90deg) saturate(1.4);
            }
        }

        /* Movimiento de partículas */
        @keyframes psjEstrellas {
            from {
                background-position:
                    0 0,
                    70px 35px,
                    120px 90px,
                    0 0,
                    0 0;
            }

            to {
                background-position:
                    0 700px,
                    280px 600px,
                    400px 800px,
                    65px 130px,
                    65px 130px;
            }
        }

        /* =====================================
           CONTENEDOR PRINCIPAL
        ===================================== */

        .contenedor {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(17, 17, 17, .94);
            border: 1px solid rgba(150, 220, 255, .30);
            border-radius: 24px;
            overflow: hidden;
            position: relative;

            box-shadow:
                0 30px 100px rgba(0, 0, 0, .85),
                0 0 35px rgba(0, 225, 255, .15),
                0 0 80px rgba(126, 55, 255, .13);
        }

        /* Borde luminoso animado */
       /* Borde luminoso animado sin propiedades especiales */
.contenedor {
    animation: psjResplandor 5s ease-in-out infinite;
    border: 1px solid rgba(0, 238, 255, .45);
}

@keyframes psjResplandor {
    0%, 100% {
        box-shadow:
            0 30px 100px rgba(0, 0, 0, .85),
            0 0 20px rgba(0, 225, 255, .15),
            0 0 35px rgba(126, 55, 255, .10);
        border-color: rgba(0, 238, 255, .35);
    }

    50% {
        box-shadow:
            0 30px 100px rgba(0, 0, 0, .85),
            0 0 35px rgba(0, 225, 255, .35),
            0 0 60px rgba(126, 55, 255, .30);
        border-color: rgba(153, 80, 255, .75);
    }
}
        /* =====================================
           PANEL IZQUIERDO
        ===================================== */

        .presentacion {
            padding: 55px;
            background: linear-gradient(
                145deg,
                rgba(40, 40, 40, .95),
                rgba(8, 8, 8, .97)
            );
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .logo span {
            color: #999;
        }

        .mensaje h1 {
            font-size: 43px;
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .mensaje p {
            color: #aaa;
            line-height: 1.8;
        }

        .etiqueta {
            color: #999;
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* =====================================
           FORMULARIO
        ===================================== */

        .formulario {
            padding: 45px 55px;
            background: rgba(17, 17, 17, .96);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .formulario h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .descripcion {
            color: #999;
            margin-bottom: 25px;
        }

        .campo {
            margin-bottom: 17px;
        }

        .campo label {
            display: block;
            margin-bottom: 9px;
            color: #ddd;
            font-size: 14px;
        }

        .campo input {
            width: 100%;
            padding: 15px;
            background: #1b1b1b;
            border: 1px solid #383838;
            border-radius: 10px;
            color: white;
            outline: none;
            transition: .3s;
        }

        .campo input:focus {
            border-color: #00eaff;
            box-shadow: 0 0 12px rgba(0, 234, 255, .18);
        }

        .boton {
            width: 100%;
            padding: 17px;
            border: none;
            border-radius: 10px;
            background: #fff;
            color: #080808;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
            margin-top: 8px;
        }

        .boton:hover {
            background: #00eaff;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 234, 255, .25);
        }

        .registro {
            margin-top: 24px;
            text-align: center;
            color: #999;
            font-size: 14px;
        }

        .registro a {
            color: white;
            font-weight: bold;
            text-decoration: none;
            transition: .3s;
        }

        .registro a:hover {
            color: #00eaff;
        }

        .error {
            color: #ff7777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media(max-width: 750px) {
            body {
                padding: 15px;
            }

            .contenedor {
                grid-template-columns: 1fr;
            }

            .presentacion {
                min-height: 240px;
                padding: 30px;
            }

            .mensaje h1 {
                font-size: 30px;
            }

            .formulario {
                padding: 35px 28px;
            }
        }

        /* Accesibilidad */
        @media (prefers-reduced-motion: reduce) {
            body::before,
            body::after,
            .contenedor::before {
                animation: none;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <section class="presentacion">

        <div class="logo">
            PSJ<span>PROS</span>
        </div>

        <div class="mensaje">

            <div class="etiqueta">
                ÚNETE A NUESTRA PLATAFORMA
            </div>

            <h1>
                Tu experiencia tecnológica comienza hoy.
            </h1>

            <p>
                Crea tu cuenta y descubre un espacio diseñado
                para ofrecerte soluciones, servicios y conocimientos
                tecnológicos.
            </p>

        </div>

        <div class="etiqueta">
            INNOVACIÓN · CALIDAD · TECNOLOGÍA
        </div>

    </section>


    <section class="formulario">

        <h2>Crear cuenta</h2>

        <p class="descripcion">
            Completa tus datos para acceder a PSJPROS.
        </p>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="campo">
                <label>Nombre completo</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Escribe tu nombre"
                    required
                    autocomplete="name"
                >
            </div>

            <div class="campo">
                <label>Correo electrónico</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="tu@correo.com"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="campo">
                <label>Contraseña</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Mínimo 8 caracteres"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div class="campo">
                <label>Confirmar contraseña</label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Repite tu contraseña"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="boton">
                CREAR MI CUENTA
            </button>

        </form>

        <div class="registro">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </div>

    </section>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | PSJPROS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* FONDO PRINCIPAL */
        body {
            min-height: 100vh;
            background: #050509;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            position: relative;
            overflow-x: hidden;
            isolation: isolate;
        }

        /* FONDO ANIMADO */
        .fondo-animado {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 50%, #171329 0%, #080811 55%, #030306 100%);
        }

        .luz {
            position: absolute;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .55;
            animation: moverLuz 15s ease-in-out infinite alternate;
        }

        .luz-uno {
            background: #6935ff;
            top: -180px;
            left: -120px;
        }

        .luz-dos {
            background: #00c8ff;
            bottom: -200px;
            right: -100px;
            animation-delay: -5s;
        }

        .luz-tres {
            background: #ff2d95;
            top: 35%;
            left: 45%;
            width: 350px;
            height: 350px;
            opacity: .35;
            animation-delay: -9s;
        }

        @keyframes moverLuz {
            0% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(100px, 80px) scale(1.2);
            }
            100% {
                transform: translate(-80px, 120px) scale(.9);
            }
        }

        /* CUADRÍCULA TECNOLÓGICA */
        .fondo-cuadricula {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 55px 55px;
            mask-image: linear-gradient(to bottom, black, transparent 95%);
            animation: moverCuadricula 25s linear infinite;
        }

        @keyframes moverCuadricula {
            from {
                background-position: 0 0;
            }
            to {
                background-position: 55px 55px;
            }
        }

        /* DESTELLOS */
        .destello {
            position: fixed;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #fff;
            box-shadow:
                0 0 10px #fff,
                0 0 25px #00d9ff;
            opacity: .7;
            animation: flotar 7s ease-in-out infinite;
            pointer-events: none;
            z-index: -1;
        }

        .destello-uno {
            top: 18%;
            left: 15%;
        }

        .destello-dos {
            top: 75%;
            left: 82%;
            animation-delay: -2s;
        }

        .destello-tres {
            top: 45%;
            left: 90%;
            animation-delay: -4s;
        }

        .destello-cuatro {
            top: 85%;
            left: 30%;
            animation-delay: -3s;
        }

        @keyframes flotar {
            0%, 100% {
                transform: translateY(0) scale(1);
                opacity: .3;
            }
            50% {
                transform: translateY(-35px) scale(1.8);
                opacity: 1;
            }
        }

        /* CONTENEDOR */
        .contenedor {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(15, 15, 18, .88);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 25px 100px rgba(0,0,0,.65),
                0 0 45px rgba(102, 64, 255, .13);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            position: relative;
            z-index: 2;
            animation: aparecer .9s ease both;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* BORDE DE COLORES ANIMADO */
        .contenedor::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: linear-gradient(
                90deg,
                #00e5ff,
                #7747ff,
                #ff35a5,
                #00e5ff
            );
            background-size: 300% 100%;
            animation: bordeColor 5s linear infinite;
            z-index: 5;
        }

        @keyframes bordeColor {
            from { background-position: 0% 50%; }
            to { background-position: 300% 50%; }
        }

        /* PRESENTACIÓN */
        .presentacion {
            padding: 55px;
            background: linear-gradient(
                145deg,
                rgba(35,35,45,.94),
                rgba(8,8,13,.96)
            );
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .presentacion::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(0,220,255,.15);
            border-radius: 50%;
            right: -160px;
            bottom: -130px;
            box-shadow:
                0 0 0 35px rgba(0,220,255,.025),
                0 0 0 70px rgba(0,220,255,.02);
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 3px;
            position: relative;
            z-index: 1;
        }

        .logo span {
            color: #00d9ff;
        }

        .mensaje {
            position: relative;
            z-index: 1;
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
            color: #aaa;
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }

        /* FORMULARIO */
        .formulario {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(13,13,16,.72);
        }

        .formulario h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .descripcion {
            color: #aaa;
            margin-bottom: 35px;
        }

        .campo {
            margin-bottom: 22px;
        }

        .campo label {
            display: block;
            margin-bottom: 10px;
            color: #ddd;
            font-size: 14px;
        }

        .campo input {
            width: 100%;
            padding: 16px;
            background: rgba(35,35,40,.8);
            border: 1px solid #41414b;
            border-radius: 10px;
            color: #fff;
            outline: none;
            transition: .3s;
        }

        .campo input::placeholder {
            color: #888;
        }

        .campo input:focus {
            border-color: #00d9ff;
            box-shadow: 0 0 18px rgba(0,217,255,.16);
            background: rgba(40,40,48,.95);
        }

        .boton {
            width: 100%;
            padding: 17px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, #fff, #d9f7ff);
            color: #080808;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .boton:hover {
            background: linear-gradient(100deg, #00d9ff, #8a5cff);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,217,255,.2);
        }

        .registro {
            margin-top: 28px;
            text-align: center;
            color: #aaa;
            font-size: 14px;
        }

        .registro a {
            color: #00d9ff;
            font-weight: bold;
            text-decoration: none;
        }

        .registro a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .error {
            color: #ff7777;
            font-size: 13px;
            margin-top: 8px;
            margin-bottom: 15px;
        }

        .exito {
            color: #8fffc0;
            background: rgba(30,200,120,.1);
            border: 1px solid rgba(30,200,120,.3);
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .recordar {
            display: flex;
            gap: 9px;
            align-items: center;
            color: #aaa;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .recordar input {
            accent-color: #00d9ff;
        }

        /* RESPONSIVE */
        @media(max-width: 750px) {
            body {
                padding: 15px;
            }

            .contenedor {
                grid-template-columns: 1fr;
            }

            .presentacion {
                min-height: 260px;
                padding: 30px;
            }

            .mensaje h1 {
                font-size: 30px;
            }

            .formulario {
                padding: 40px 28px;
            }

            .luz {
                width: 300px;
                height: 300px;
                filter: blur(75px);
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .luz,
            .fondo-cuadricula,
            .destello,
            .contenedor,
            .contenedor::before {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <!-- FONDO ANIMADO -->
    <div class="fondo-animado">
        <div class="luz luz-uno"></div>
        <div class="luz luz-dos"></div>
        <div class="luz luz-tres"></div>
    </div>

    <div class="fondo-cuadricula"></div>

    <div class="destello destello-uno"></div>
    <div class="destello destello-dos"></div>
    <div class="destello destello-tres"></div>
    <div class="destello destello-cuatro"></div>


    <!-- CONTENEDOR PRINCIPAL -->
    <div class="contenedor">

        <section class="presentacion">

            <div class="logo">PSJ<span>PROS</span></div>

            <div class="mensaje">

                <div class="etiqueta">
                    CENTRO TECNOLÓGICO
                </div>

                <h1>
                    La tecnología comienza aquí.
                </h1>

                <p>
                    Accede a PSJPROS y descubre nuestros servicios,
                    soluciones informáticas y herramientas tecnológicas.
                </p>

            </div>

            <div class="etiqueta">
                INNOVACIÓN · CALIDAD · TECNOLOGÍA
            </div>

        </section>


        <section class="formulario">

            <h2>Bienvenido</h2>

            <p class="descripcion">
                Inicia sesión en tu cuenta PSJPROS.
            </p>


            @if(session('success'))
                <div class="exito">
                    {{ session('success') }}
                </div>
            @endif


            @if($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif


            <form action="{{ route('login.store') }}" method="POST">

                @csrf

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
                        placeholder="Tu contraseña"
                        required
                        autocomplete="current-password"
                    >

                </div>


                <label class="recordar">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Recordar mi sesión

                </label>


                <button type="submit" class="boton">
                    INICIAR SESIÓN
                </button>

            </form>


            <div class="registro">

                ¿Todavía no tienes cuenta?

                <a href="{{ route('register') }}">
                    Crear cuenta
                </a>

            </div>

        </section>

    </div>

</body>
</html>
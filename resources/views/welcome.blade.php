<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Farmatecc</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Asegúrate de tener un archivo CSS -->
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden; /* Evita el desplazamiento horizontal */
        }

        header, footer {
            background-color: #1E88E5; /* Azul */
            text-align: center;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 10; /* Para estar por encima del video */
            width: 100%;
        }

        header {
            position: fixed;
            top: 0;
            z-index: 1000; /* Asegura que los enlaces sean clicables */
            display: flex; 
            justify-content: center; 
            align-items: center; 
        }

        footer {
            background-color: #E0F2FE; /* Azul clarito */
            position: fixed;
            bottom: 0;
            color: #1E3A8A;
            z-index: 1000; /* Asegura que los enlaces sean clicables */
        }

        .content {
            text-align: center;
            position: relative;
            z-index: 10; /* Para estar por encima del video */
            min-height: calc(100vh - 80px - 40px); /* Ajusta el tamaño para que ocupe toda la pantalla menos header y footer */
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .content h2 {
            font-size: 2em;
            color: white;
        }

        .content p {
            font-size: 1.2em;
            color: #E0F2FE;
        }

        .content img {
            max-width: 10%; /* Cambiado para ser responsivo */
            height: auto;
        }

        footer img {
            width: 50%; /* Cambiado a 100% para ser responsivo */
            height: auto;
            margin-top: 10px;
        }

        nav a {
            margin: 0 10px;
            text-decoration: none;
            color: white;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #FFD700; /* Amarillo dorado */
        }

        /* Media Queries para adaptabilidad */
        @media (max-width: 768px) {
            .content h2 {
                font-size: 1.5em;
            }

            .content p {
                font-size: 1em;
            }

            nav a {
                display: block;
                margin: 5px 0;
            }
        }

        @media (max-width: 480px) {
            header, footer {
                padding: 10px;
            }

            .content h2 {
                font-size: 1.2em;
            }

            .content p {
                font-size: 0.9em;
            }

            .content img {
                max-width: 90%;
            }

            footer img {
                max-width: 90%;
            }
        }

        /* Estilos para el video de fondo */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1; /* Detrás del contenido */
        }

        /* Para garantizar que el contenido esté encima del video */
        .content-container {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 0;
        }
    </style>
</head>
<body class="font-sans antialiased dark:bg-black dark:text-white/50">
    <!-- Video de fondo -->
    <video class="video-background" autoplay muted loop>
        <source src="vendor/adminlte/dist/video/pasillo.mp4" type="video/mp4">
        Tu navegador no soporta la etiqueta de video.
    </video>

    <header>
        <img src="vendor/adminlte/dist/img/AdminLTELogo.png" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-right: 10px;" alt="Imagen descriptiva">
        <h1>Farmatecc</h1>
        @if (Route::has('login'))
            <nav style="position: absolute; right: 20px;">
                @auth
                    <a href="{{ url('/home') }}" class="rounded-md px-3 py-2"></a>
                    <a href="#" class="rounded-md px-3 py-2" onclick="event.preventDefault(); document.getElementById('auto-logout-form').submit();"></a>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-md px-3 py-2">Registrarse</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <div class="content-container bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
        <div class="content">
            <h2>Bienvenido a Farmatecc</h2>
            <p>Tu salud es nuestra prioridad.</p>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Farmatecc. Todos los derechos reservados.</p>
    </footer>

  <!-- Formulario de Cierre de Sesión Automático -->
@auth
<form id="auto-logout-form" action="{{ route('auto.logout') }}" method="POST" style="display: none;">
    @csrf
</form>
<script>
    // Cierre de sesión automático
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('auto-logout-form').submit();
    });

    // Recargar la página si se regresa desde el historial del navegador
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    // Recargar la página si se regresa desde el historial del navegador en algunos navegadores
    window.onpopstate = function(event) {
        window.location.reload();
    };
</script>
@endauth

</body>
</html>

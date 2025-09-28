@extends('adminlte::page')

@section('title', 'Inicio')

@section('content_header')
    <div style="display: flex; align-items: center; justify-content: center;">
        <h1>Bienvenido</h1>
    </div>
@stop

@section('content')
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
        <img src="vendor/adminlte/dist/img/doctores.png" 
             style="max-width: 60%; height: auto; pointer-events: none;" 
             alt="Imagen descriptiva">
        <p style="margin-top: 20px; font-size: 1.5em; font-style: italic; color: #333; user-select: none;">
        "Cada día es una nueva oportunidad para trabajar en el bienestar de los demás."
        </p>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
    <style>
        /* Previene la selección de texto en toda la página */
        body {
            -webkit-user-select: none; /* Safari */
            -moz-user-select: none; /* Firefox */
            -ms-user-select: none; /* Internet Explorer/Edge */
            user-select: none; /* Standard */
        }

        /* Impide el clic derecho sobre las imágenes */
        img {
            pointer-events: none;
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault(); // Evita que aparezca el menú contextual
        });
    </script>
@stop

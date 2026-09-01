 <!-- /Sistema desarrollado por Orlando Gutierrez -->

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title> ACTIVOS TI</title>

<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="css/sweetalert2.min.css">
<link rel="icon" type="image/png" href="/imagenes/icono.png"/>
<script src="js/sweetalert2.all.js" ></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<link rel="stylesheet" href="{{ asset('/css/base.css') }}">
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://apis.google.com/js/platform.js"></script>

<link rel="stylesheet" href="css/material-design-iconic-font.min.css">
<link rel="stylesheet" href="css/main.css">
    

<meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body>

     <div id="app" class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header ">

     @if(Auth::check())
            @if (Auth::user()->idrol == 1)
                @include('plantilla.sidebaradministrador')
            @elseif (Auth::user()->idrol == 2)
                @include('plantilla.sidebarusuario')
            @elseif (Auth::user()->idrol == 3)
                @include('plantilla.sidebarsoporte')
            @else

            @endif

        @endif
        <!-- Contenido Principal -->

        <!-- /Fin del contenido principal -->
    </div>
    @php
        $appJsVersion = file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : time();
    @endphp
    <script src="{{ asset('js/app.js') }}?v={{ $appJsVersion }}"></script>

</body>

</html>

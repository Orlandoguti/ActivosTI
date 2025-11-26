<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title> ACTIVOS TI</title>

<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="css/sweetalert2.min.css">
<script src="js/sweetalert2.all.js" ></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<link rel="stylesheet" href="{{ asset('/css/base.css') }}">
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://apis.google.com/js/platform.js"></script>


<meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body class="modal-open">

     <div id="app" class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header" style="padding-top: 2%; padding-right: 10%; padding-left: 10%; padding-bottom: 10%; background-image: url('{{ asset('/img/plantilla/unifranz.jpg') }}'); background-size: cover;">
     <div class="app-main__outer">
                    <div class="app-main__inner">
                         
            <form-component></form-component>           

                    </div>
                    <div class="app-wrapper-footer">
                        <div class="app-footer">
                            <div class="app-footer__inner">
                                <div class="app-footer-left">
                                    <ul class="nav">
                                        <li class="nav-item">
                                            <a href="javascript:void(0);" class="nav-link">
                                                @2024 ACTIVOS TI
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="app-footer-right">
                                    <ul class="nav">
                                        <li class="nav-item">
                                            <a href="javascript:void(0);" class="nav-link">
                                                Universidad Privada Franz Tamayo.
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </div>
    <script src="{{ asset('js/app.js') }}" async></script>

</body>

</html>

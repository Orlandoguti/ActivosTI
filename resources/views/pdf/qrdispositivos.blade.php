<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiquetas</title>
    <style>
        @page {
            size: 6cm auto; /* 6 cm de ancho, altura flexible */
            margin: 0;
        }

        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .etiqueta {
            width: 6cm;
            height: 5cm;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: row;
            border-bottom: 1px solid #ddd;
            page-break-before: auto;
            page-break-after: auto;
            page-break-inside: avoid; /* Evitar la división de la etiqueta */
        }

        .etiqueta:last-child {
            border-bottom: none; /* Eliminar borde en la última etiqueta */
        }

        .codigo {
            font-size: 14px;
            font-weight: bold;
            margin-right: 10px;
        }

        .qrimg {
            width: 3cm;
            height: 3cm;
        }
    </style>
</head>
<body>
    @foreach($dispositivos as $dispositivo)
        <div class="etiqueta">
            <span class="codigo">{{ $dispositivo['codigo'] }}</span>
            <img class="qrimg" src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($dispositivo['codigo']) }}" alt="QR">
        </div>
    @endforeach
</body>
</html>

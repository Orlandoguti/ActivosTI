<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <title>Reporte de Herramientas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            text-align: center;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 60px;
            height: 60px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed; /* Fuerza el ajuste de ancho */
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            word-wrap: break-word; /* Permite cortar palabras si son largas */
        white-space: normal;   /* Permite saltos de línea */
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="imagenes/icono.png" alt="Logo">
        <h1>REPORTE DE HERRAMIENTAS</h1>
    </div>
    @foreach ($herramientas as $persona_id => $registros)
    <h2>{{ $registros[0]->nombre }}</h2> {{-- Aquí está el arreglo, tomamos el primero --}}
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sistema</th>
                <th>Link</th>
                <th>Usuario</th>
                <th>Contraseña</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($registros as $registro)
                <tr>
                    <td>{{ $registro->sistema }}</td>
                    <td>{{ $registro->link }}</td>
                    <td>{{ $registro->usuario }}</td>
                    <td>{{ $registro->contraseña }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
@endforeach

    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
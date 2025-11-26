

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <title>Reporte de Contactos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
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
        <h1>REPORTE DE CONTACTOS</h1>
    </div>
    <table id="facarticulo">
            <thead>
                <tr id="fa">
                    <th>#</th> <!-- Agregamos la columna de numeración -->
                    <th>Nombre</th>
                    <th>Interno</th>
                    <th>Celular</th>
                    <th>Correo</th>
                    <th>Cargo</th>
                    <th>Area</th>
                </tr>
            </thead>
            <tbody>    
            <?php
                $total_materias = 0;
                $contador = 1; // Variable para contar y numerar los registros
            ?>                   
                @foreach ($personas as $r)
                <tr>
                    <td>{{$contador}}</td> <!-- Mostramos el número en cada celda -->
                    <td>{{$r->nombre}}</td>
                    <td>{{$r->interno}}</td>                   
                    <td>{{$r->celular}}</td>
                    <td>{{$r->email}}</td>
                    <td>{{$r->cargo}}</td>
                    <td>{{$r->area}}</td>
                </tr>
                <?php $contador++; // Incrementamos el contador en cada iteración ?>
                @endforeach
            </tbody>
        </table>
            <table class="izquierda">
                <tr>
                    <th colspan="5">Total Contactos:</th>
                    <td>{{ $contador - 1 }}</td> <!-- Mostramos el total de dispositivos contados -->
                </tr>
            </table>
    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="{{ asset('imagenes/icono.png') }}">
    <title>Reporte de Dispositivos</title>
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
        <h1>REPORTE DE DISPOSITIVOS</h1>
    </div>
    <table>
                <thead style="text-align: center;">
                    <tr id="fa">
                        <th>#</th>
                        <th>Categoria</th>
                        <th>Marca</th>
                        <th>Codigo</th>
                        <th>Asignado</th>
                        <th>Fecha Asignacion</th>
                        <th>Descripcion</th>
                    </tr>
                </thead>
                <tbody>    
                    <?php
                        $total_materias = 0;
                        $contador = 1; // Variable para contar y numerar los registros
                    ?>                   

                    @foreach ($dispositivos as $r)
                    <tr>
                        <td>{{$contador}}</td> 
                        <td>{{$r->categoria}}</td>
                        <td>{{$r->marca}}</td>
                        <td>{{$r->codigo}}</td>
                        <td>{{$r->asignado ?? '--'}}</td>
                        <td>{{$r->fecha_asignacion ?? '--'}}</td>
                        <td>{{$r->descripcion ?? ''}}</td>
                   
                    </tr>
                    <?php $contador++; // Incrementamos el contador en cada iteración ?>
                    @endforeach
                </tbody>
            </table>
            <table class="izquierda">
                <tr>
                    <th colspan="5">Total Dispositivos Registrados:</th>
                    <td>{{ $contador - 1 }}</td> <!-- Mostramos el total de dispositivos contados -->
                </tr>
            </table>
    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <title>Reporte de Mantenimientos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
        <h1>REPORTE DE MANTENIMIENTOS</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nø</th>
                <th>Dispositivo</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Proximo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>             
            <?php
            $total_mantenimientos = 0;
            $contador = 1; // Variable para contar y numerar los registros
            ?>    
            @foreach($mantenimientos as $mantenimiento)
            <tr>
                <td>{{ $contador }}</td>
                <td>
                    <strong>{{ $mantenimiento->asignado }}</strong><br>
                    {{ $mantenimiento->codigo }} - {{ $mantenimiento->modelo }}
                </td>
                <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                <td>{{ $mantenimiento->fecha_mantenimiento ? date('Y-m-d', strtotime($mantenimiento->fecha_mantenimiento)) : '' }}</td>
                <td>{{ $mantenimiento->fecha_mantenimiento_proximo ? date('Y-m-d', strtotime($mantenimiento->fecha_mantenimiento_proximo)) : '' }}</td>
                <td>{{ $mantenimiento->estado_final }}</td>
            </tr>
                <?php $contador++; // Incrementamos el contador en cada iteraci¨®n ?>
            @endforeach
        </tbody>
    </table>
    <table class="izquierda">
                <tr>
                    <th colspan="5">Total Mantenimientos:</th>
                    <td>{{ $contador - 1 }}</td> <!-- Mostramos el total de dispositivos contados -->
                </tr>
    </table>
    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
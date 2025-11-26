<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <title>Reporte de Accesorios</title>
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
        <img src="{{ public_path('imagenes/icono.png') }}" alt="Logo">
        <h1>REPORTE DE ACCESORIOS</h1>
    </div>
    <table>
                <thead style="text-align: center;">
                    <tr id="fa">
                        <th>#</th>
                        <th>Accesorio</th>
                        <th>Codigo</th>
                        <th>Fecha Compra</th>
                        <th>Fecha Garantia</th>
                        <th>Descripcion</th>
                    </tr>
                </thead>
                <tbody>    
                    <?php
                        $total_materias = 0;
                        $contador = 1; // Variable para contar y numerar los registros
                    ?>                   

                    @foreach ($accesorios as $p)
                    <tr>
                        <td>{{$contador}}</td> 
                        <td>{{$p->ncategoria}}</td>
                        <td> {{$p->codigo}}</td>
                        <td>{{$p->fecha_compra}}</td>
                        <td>{{$p->fecha_garantia ? $p->fecha_garantia : 'Sin Garantia'}}</td>
                        <td>{{$p->descripcion}}</td>
                    </tr>
                    <?php $contador++; // Incrementamos el contador en cada iteración ?>
                    @endforeach
                </tbody>
            </table>
            <table class="izquierda">
                <tr>
                    <th colspan="5">Total Activos:</th>
                    <td>{{ $contador - 1 }}</td> <!-- Mostramos el total de dispositivos contados -->
                </tr>
            </table>
    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
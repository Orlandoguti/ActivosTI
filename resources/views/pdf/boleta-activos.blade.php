<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Activos - UNIFRANZ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .logo {
            width: 80px;
            height: 80px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .subtitle {
            font-size: 16px;
            color: #666;
            margin: 5px 0;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            color: #333;
        }
        .info-value {
            color: #666;
        }
        .user-section {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            padding: 15px;
            page-break-inside: avoid;
        }
        .user-header {
            background-color: #f8f9fa;
            padding: 10px;
            margin: -15px -15px 15px -15px;
            border-bottom: 1px solid #ddd;
        }
        .user-name {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .user-details {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .table th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }
        .table td {
            text-align: center;
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin: 15px 0 10px 0;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .signature-section {
            margin-top: 40px;
            width: 100%;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 20px 10px;
            border: none;
        }
        .signature-line {
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 30px;
            font-size: 12px;
            font-weight: bold;
            color: #333;
        }
        .signature-label {
            font-size: 12px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .signature-info {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="imagenes/icono.png" alt="Logo UNIFRANZ" class="logo">
        <div class="title">BOLETA DE ACTIVOS UNIFRANZ</div>
        <div class="subtitle">Control de Activos Tecnológicos</div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Fecha de Boleta:</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($fecha_generacion)->format('d/m/Y H:i:s') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total de Activos:</span>
            <span class="info-value">{{ $total_activos }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Sede:</span>
            <span class="info-value">{{ \Auth::user()->sede->nombre ?? 'N/A' }}</span>
        </div>
    </div>

    @foreach($activosPorUsuario as $usuario => $datos)
        <div class="user-section">
            <div class="user-header">
                <div class="user-name">{{ $datos['nombre'] }}</div>
                <div class="user-details">
                    Cargo: {{ $datos['cargo'] }} | Área: {{ $datos['ceco'] }}
                </div>
            </div>

            @if(count($datos['dispositivos']) > 0)
                <div class="section-title">Dispositivos Asignados</div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Categoría</th>
                            <th>Marca/Modelo</th>
                            <th>Serie</th>
                            <th>Fecha Asignación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datos['dispositivos'] as $index => $dispositivo)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $dispositivo['codigo'] }}</td>
                                <td>{{ $dispositivo['categoria'] }}</td>
                                <td>{{ $dispositivo['marca_modelo'] }}</td>
                                <td>{{ $dispositivo['serial'] ?? 'N/A' }}</td>
                                <td>{{ !empty($dispositivo['fecha_asignacion']) ? \Carbon\Carbon::parse($dispositivo['fecha_asignacion'])->format('d/m/Y') : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if(count($datos['accesorios']) > 0)
                <div class="section-title">Accesorios Asignados</div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Categoría</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Fecha Asignación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datos['accesorios'] as $index => $accesorio)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $accesorio['codigo'] }}</td>
                                <td>{{ $accesorio['categoria'] }}</td>
                                <td>{{ $accesorio['marca_modelo'] }}</td>
                                <td>{{ $accesorio['descripcion'] ?? 'N/A' }}</td>
                                <td>{{ !empty($accesorio['fecha_asignacion']) ? \Carbon\Carbon::parse($accesorio['fecha_asignacion'])->format('d/m/Y') : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="total-section">
                Total Activos: {{ count($datos['dispositivos']) + count($datos['accesorios']) }}
            </div>
        </div>
    @endforeach

    <div class="footer">
        <p>Este documento certifica la asignación de los activos tecnológicos listados.</p>
        <p>La firma del usuario confirma que ha recibido y es responsable de los activos asignados.</p>
    </div>

    <div class="signature-section">
        <table class="signature-table">
            <tr>
                <td>
                    <div>_________________________</div>
                    <div class="signature-label">Responsable de TI</div>
                </td>
                <td>
                    <div>_________________________</div>
                    <div class="signature-label">Usuario de los Activos</div>
                </td>
            </tr>
        </table>
           <table class="signature-table">
            <tr>
                <td>
                    <div>_________________________</div>
                    <div class="signature-label">Fecha Devolución</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Control de Activos UNIFRANZ</p>
        <p>Página 1 de 1</p>
    </div>
</body>
</html>
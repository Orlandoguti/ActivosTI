<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del Usuario</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        .header img {
            width: 60px;
            height: 60px;
        }
        .header h1 {
            font-size: 16pt;
            margin: 0;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-title {
            font-weight: bold;
            text-align: center;
            background-color: #f8f9fa;
            padding: 5px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
        }
        .user-info {
            margin-bottom: 15px;
            background-color: #fff;
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .user-table {
            width: 100%;
            border-collapse: collapse;
        }
        .user-table td {
            padding: 5px;
            vertical-align: middle;
            text-align: center;
        }
        .user-image {
            width: 120px;
            height: 120px;
            border-radius: 5px;
            object-fit: cover;
            display: block;
            margin: 0 auto;
            max-width: 100%;
            height: auto;
        }
        .user-details {
            text-align: center;
        }
        .user-details h3 {
            margin: 0 0 15px 0;
            font-size: 14pt;
            color: #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 5px;
            text-align: center;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }
        .info-table td {
            padding: 3px 5px;
            text-align: left;
        }
        .info-label {
            font-weight: bold;
            color:rgb(0, 0, 0);
            text-align: right;
            padding-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8pt;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: center;
        }
        th {
            text-align: center;
            background-color: #f8f9fa;
            font-weight: bold;
        }
        small {
            color: #666;
            margin-top: 5px;
            font-size: 7pt;
            text-align: center;
        }
        .footer {
            text-align: center;
            font-size: 8pt;
            color: #666;
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="imagenes/icono.png" alt="Logo">
    </div>

    <div class="section">
        <div class="section-title">Información Personal</div>
        <div class="user-info">
            <table class="user-table">
                <tr>
                    <td style="width: 120px;">
                       <img src="{{ $usuario['persona']->imagen ? asset('imagenes/usuarios/' . $usuario['persona']->imagen) : asset('imagenes/usuarios/usuario.png') }}" class="user-image" alt="Foto del usuario">
                    </td>
                    <td>
                        <div class="user-details">
                            <h3>{{ $usuario['persona']->nombre }}</h3>
                            <table class="info-table">
                                <tr>
                                    <td class="info-label">Cargo:</td>
                                    <td>{{ $usuario['persona']->cargo }}</td>
                                    <td class="info-label">Jerarquía:</td>
                                    <td>{{ $usuario['persona']->jerarquia }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Rol:</td>
                                    <td>{{ $usuario['persona']->nroles }}</td>
                                    <td class="info-label">Email:</td>
                                    <td>{{ $usuario['persona']->user ? $usuario['persona']->user->email : 'No especificado' }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Celular:</td>
                                    <td>{{ $usuario['persona']->celular }}</td>
                                    <td class="info-label">Área:</td>
                                    <td>{{ $usuario['persona']->ceco }}</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Interno:</td>
                                    <td>{{ $usuario['persona']->interno === 'null' || $usuario['persona']->interno === null ? 'Sin Interno' : $usuario['persona']->interno }}</td>
                                    <td class="info-label">Sede:</td>
                                    <td>{{ $usuario['persona']->user && $usuario['persona']->user->sede ? $usuario['persona']->user->sede->nombre : 'No especificada' }}</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Dispositivos Asignados</div>
        @if(count($usuario['dispositivos']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Fecha Asignación</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuario['dispositivos'] as $dispositivo)
                        <tr>
                            <td>{{ $dispositivo->codigo }}</td>
                            <td>{{ $dispositivo->marca }}</td>
                            <td>{{ $dispositivo->modelo }}</td>
                            <td>{{ $dispositivo->fecha_asignacion }}</td>
                            <td>{{ $dispositivo->estado }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center;">No hay dispositivos asignados</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Herramientas Asignadas</div>
        @if(count($usuario['herramientas']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Sistema</th>
                        <th>Usuario</th>
                        <th>Contraseña</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuario['herramientas'] as $herramienta)
                        <tr>
                            <td>{{ $herramienta->sistema }}</td>
                            <td>{{ $herramienta->acceso_user }}</td>
                            <td>{{ $herramienta->acceso_pass }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center;">No hay herramientas asignadas</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Accesorios Asignados</div>
        @if(count($usuario['accesorios']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Fecha Asignación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuario['accesorios'] as $accesorio)
                        <tr>
                            <td>{{ $accesorio->nombre }}</td>
                            <td>{{ $accesorio->codigo }}</td>
                            <td>{{ $accesorio->descripcion }}</td>
                            <td>{{ $accesorio->fecha_asignacion }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center;">No hay accesorios asignados</p>
        @endif
    </div>

    <div class="section">
        <h3 class="section-title">Mantenimientos</h3>
        @if(count($usuario['mantenimientos']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Dispositivo</th>
                        <th>Fecha</th>
                        <th>Tipo Mantenimiento</th>
                        <th>Estado Inicial</th>
                        <th>Estado Final</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuario['mantenimientos'] as $mantenimiento)
                        <tr>
                            <td>
                                <small style="font-weight: bold;">{{ $mantenimiento->codigo }}</small>
                                <br>
                                <small>{{ $mantenimiento->categoria }} - {{ $mantenimiento->marca }} {{ $mantenimiento->modelo }}</small>
                                <br>
                                <small>S/N: {{ $mantenimiento->serial }}</small>
                            </td>
                            <td>{{ $mantenimiento->fecha_mantenimiento }}</td>
                            <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                            <td>{{ $mantenimiento->estado_inicial }}</td>
                            <td>{{ $mantenimiento->estado_final }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center;">No hay mantenimientos registrados</p>
        @endif
    </div>

    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html> 
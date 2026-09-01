<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/imagenes/icono.png"/>
    <title>Boleta de Conformidad</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { 
            border: 1px solid #d3a06a; 
            padding: 4px; 
            word-break: break-word;
            white-space: normal;
        }
        th { background: #f4c89b; }
        .seccion { background: #f4c89b; font-weight: bold; }
        .checkbox {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 1px solid #000;
            margin-right: 4px;
            vertical-align: middle;
        }
        .checkbox.checked {
            background: #d3a06a;
        }
        .checkbox.checked::after {
            content: 'X';
            color: #333;
            font-size: 12px;
            display: block;
            text-align: center;
            line-height: 14px;
        }
        .firma { height: 60px; }
        .checkbox-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .tabla-repuestos { table-layout: fixed; }
        .tabla-repuestos th:nth-child(1),
        .tabla-repuestos td:nth-child(1) { width: 25%; }
        .tabla-repuestos th:nth-child(2),
        .tabla-repuestos td:nth-child(2) { width: 50%; }
        .tabla-repuestos th:nth-child(3),
        .tabla-repuestos td:nth-child(3) { width: 25%; }
    </style>
</head>
<body>
@php
    $preventivos = json_decode($mantenimiento->mantenimiento_preventivo ?? '[]', true);
    $correctivos = json_decode($mantenimiento->mantenimiento_correctivo ?? '[]', true);
    $tipo = $mantenimiento->tipo_mantenimiento ?? '';
    // Buscar "Otro" en preventivos
    $otroPrev = '';
    foreach($preventivos as $p) {
        if(strpos($p, 'Otro:') === 0) $otroPrev = trim(substr($p, 5));
    }
    // Buscar "Otro" en correctivos
    $otroCorr = '';
    foreach($correctivos as $c) {
        if(strpos($c, 'Otro:') === 0) $otroCorr = trim(substr($c, 5));
    }
    // Para "Reemplazo de piezas", buscar si algún elemento contiene esa frase
    $reemplazo = false;
    foreach($correctivos as $c) {
        if(strpos($c, 'Reemplazo de piezas') !== false) $reemplazo = true;
    }
    // Repuestos: leer del campo JSON 'repuestos'
    $repuestos = json_decode($mantenimiento->repuestos ?? '[]', true);
@endphp
    <table>
        <tr>
            <td colspan="2" style="text-align: center;"><img src="imagenes/icono.png" width="60"></td>
            <td colspan="6" style="text-align:center; font-size:18px; font-weight: bold;">BOLETA DE CONFORMIDAD</td>
            <td colspan="2" style="text-align:right;">AP.GI.F.02<br>v 1.3</td>
        </tr>
    </table>
    <br>
    <table style="text-align: center;">
        <tr><td colspan="10" class="seccion">1. Información General</td></tr>
        <tr>
            <th>Campo</th><th colspan="9">Detalle</th>
        </tr>
        <tr>
            <td style="font-weight: bold;">Fecha del mantenimiento</td>
            <td colspan="9">{{ $mantenimiento->fecha_mantenimiento ? date('Y-m-d', strtotime($mantenimiento->fecha_mantenimiento)) : '' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Responsable TI</td>
            <td colspan="9">{{ $mantenimiento->tecnico ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Área del usuario</td>
            <td colspan="9">{{ $mantenimiento->idusuario_mantenimiento ? ($mantenimiento->area ?? 'Sin área asignada') : 'Dispositivo no asignado' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Usuario del equipo</td>
            <td colspan="9">{{ $mantenimiento->idusuario_mantenimiento ? ($mantenimiento->usuario ?? 'Sin usuario asignado') : 'Dispositivo no asignado' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Tipo de mantenimiento</td>
            <td colspan="9" style="text-align: center;">
                <span class="checkbox{{ $tipo == 'Preventivo' ? ' checked' : '' }}"></span>Preventivo
                <span class="checkbox{{ $tipo == 'Correctivo' ? ' checked' : '' }}"></span>Correctivo
                <span class="checkbox{{ $tipo == 'Preventivo y Correctivo' ? ' checked' : '' }}"></span>Ambos
            </td>
        </tr>
    </table>
    <table style="text-align: center;">
        <tr><td colspan="10" class="seccion">2. Identificación del Equipo</td></tr>
        <tr>
            <th>Campo</th><th colspan="9">Detalle</th>
        </tr>
        <tr>
            <td style="font-weight: bold;" >Tipo de equipo</td>
            <td colspan="9">{{ $mantenimiento->categoria ?? ''}} </td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Marca / Modelo</td>
            <td colspan="9">{{ $mantenimiento->marca ?? '' }} / {{ $mantenimiento->modelo ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Número de serie / Codigo</td>
            <td colspan="9">{{ $mantenimiento->serial ?? '' }} / {{ $mantenimiento->codigo ?? ''}}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Color</td>
            <td colspan="9">{{ $mantenimiento->color ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Estado inicial del equipo</td>
            <td colspan="9" style="text-align: center;">
                <span class="checkbox{{ $mantenimiento->estado_inicial == 'Funciona' ? ' checked' : '' }}"></span>Funciona
                <span class="checkbox{{ $mantenimiento->estado_inicial == 'Presenta Fallas' ? ' checked' : '' }}"></span>Presenta fallas
                <span class="checkbox{{ $mantenimiento->estado_inicial == 'No Funciona' ? ' checked' : '' }}"></span>No funciona
            </td>
        </tr>
    </table>
    <table>
        <tr><td colspan="20" class="seccion" style="text-align: center;">3. Actividades Realizadas</td></tr>
        <tr>
            <td colspan="10"><b>Mantenimiento Preventivo (marcar lo realizado)</b></td>
            <td colspan="10"><b>Mantenimiento Correctivo (marcar lo realizado)</b></td>
        </tr>
        <tr>
            <td colspan="10">
                <div class="checkbox-list">
                    <span><span class="checkbox{{ in_array('Limpieza física externa e interna', $preventivos) ? ' checked' : '' }}"></span>Limpieza física externa e interna</span><br>
                    <span><span class="checkbox{{ in_array('Actualización de software / sistema operativo', $preventivos) ? ' checked' : '' }}"></span>Actualización de software / sistema operativo</span><br>
                    <span><span class="checkbox{{ in_array('Revisión y ajuste de cables y puertos', $preventivos) ? ' checked' : '' }}"></span>Revisión y ajuste de cables y puertos</span><br>
                    <span><span class="checkbox{{ in_array('Verificación de antivirus y parches de seguridad', $preventivos) ? ' checked' : '' }}"></span>Verificación de antivirus y parches de seguridad</span><br>
                    <span><span class="checkbox{{ in_array('Limpieza de archivos temporales / optimización', $preventivos) ? ' checked' : '' }}"></span>Limpieza de archivos temporales / optimización</span><br>
                    <span><span class="checkbox{{ in_array('Revisión de discos duros y uso de recursos', $preventivos) ? ' checked' : '' }}"></span>Revisión de discos duros y uso de recursos</span><br>
                    <span><span class="checkbox{{ in_array('Pruebas de red y conectividad', $preventivos) ? ' checked' : '' }}"></span>Pruebas de red y conectividad</span><br>
                    <span><span class="checkbox{{ $otroPrev ? ' checked' : '' }}"></span>Otro: {{ $otroPrev }}</span><br>
                </div>
            </td>
            <td colspan="10">
                <div class="checkbox-list">
                    <span><span class="checkbox{{ in_array('Diagnóstico de fallas', $correctivos) ? ' checked' : '' }}"></span>Diagnóstico de fallas</span><br>
                    <span><span class="checkbox{{ $reemplazo ? ' checked' : '' }}"></span>Reemplazo de piezas (especificar abajo)</span><br>
                    <span><span class="checkbox{{ in_array('Reparación de hardware (pantalla, teclado, fuente, etc.)', $correctivos) ? ' checked' : '' }}"></span>Reparación de hardware (pantalla, teclado, fuente, etc.)</span><br>
                    <span><span class="checkbox{{ in_array('Formateo y reinstalación del sistema', $correctivos) ? ' checked' : '' }}"></span>Formateo y reinstalación del sistema</span><br>
                    <span><span class="checkbox{{ in_array('Eliminación de virus / malware', $correctivos) ? ' checked' : '' }}"></span>Eliminación de virus / malware</span><br>
                    <span><span class="checkbox{{ in_array('Configuración de red o periféricos', $correctivos) ? ' checked' : '' }}"></span>Configuración de red o periféricos</span><br>
                    <span><span class="checkbox{{ $otroCorr ? ' checked' : '' }}"></span>Otro: {{ $otroCorr }}</span><br>
                </div>
            </td>        
        </tr>       
    </table>
    <table class="tabla-repuestos" style="text-align: center;">
        <tr><td colspan="3" class="seccion">4. Repuestos Utilizados / Cambios Realizados</td></tr>
        <tr>
            <th>Componente</th>
            <th>Detalle / Código</th>
            <th>Nuevo / Semi Nuevo / Reparado</th>
        </tr>
        @if(count($repuestos))
            @foreach($repuestos as $rep)
            <tr>
                <td>{{ $rep['componente'] ?? '' }}</td>
                <td>{{ $rep['detalle_codigo'] ?? '' }}</td>
                <td>{{ $rep['estado_componente'] ?? '' }}</td>
            </tr>
            @endforeach
        @else
        <tr>
            <td colspan="3">No se han reemplazado piezas</td>
        </tr>
        @endif
    </table>
    <table style="text-align: center;">
        <tr><td colspan="10" class="seccion">5. Observaciones Técnicas / Diagnóstico</td></tr>
        <tr>
            <td colspan="10" style="word-break: break-word; white-space: normal; text-align: left;">{{ $mantenimiento->observaciones_tecnicas ?? '' }}</td>
        </tr>
        <tr><td colspan="10" class="seccion">6. Recomendaciones</td></tr>
        <tr>
            <td colspan="10" style="word-break: break-word; white-space: normal; text-align: left;">{{ $mantenimiento->recomendaciones ?? '' }}</td>
        </tr>
        <tr><td colspan="10" class="seccion">7. Estado Final del Equipo</td></tr>
        <tr>
            <td colspan="10" style="text-align: center; ">
                <span class="checkbox{{ $mantenimiento->estado_final == 'Operativo' ? ' checked' : '' }}"></span>Operativo
                <span class="checkbox{{ $mantenimiento->estado_final == 'Operativo con observaciones' || $mantenimiento->estado_final == 'Operativo con Observaciones' ? ' checked' : '' }}"></span>Operativo con observaciones
                <span class="checkbox{{ $mantenimiento->estado_final == 'Requiere seguimiento' || $mantenimiento->estado_final == 'Requiere Seguimiento' ? ' checked' : '' }}"></span>Requiere seguimiento
                <span class="checkbox{{ $mantenimiento->estado_final == 'Fuera de servicio' || $mantenimiento->estado_final == 'Fuera de Servicio' ? ' checked' : '' }}"></span>Fuera de servicio
            </td>
        </tr>
        <tr><td colspan="10" class="seccion">8. Firmas</td></tr>
        <tr>
            <td style="text-align: left;" colspan="5" class="firma">Responsable de TI:</td>
            <td style="text-align: left;" colspan="5" class="firma">Usuario del Equipo:</td>
        </tr>
    </table>
</body>
</html> 
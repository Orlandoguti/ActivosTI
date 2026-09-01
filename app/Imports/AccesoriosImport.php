<?php

namespace App\Imports;

use App\Accesorio;
use App\Http\Controllers\ImportacionController;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AccesoriosImport implements ToCollection, WithHeadingRow
{
    private $registrosImportados = 0;
    private $errores = 0;
    private $detalles = [];
    
    public function collection(Collection $rows)
    {
        $sedeUsuario = Auth::user()->idsede;
        
        // El número de fila empieza en 2 porque la fila 1 es el encabezado
        $numeroFila = 1;
        
        foreach ($rows as $row) {
            $numeroFila++;
            $numeroFilaActual = $numeroFila;
            
            try {
                // Debug: mostrar las columnas disponibles solo en la primera fila
                if ($numeroFilaActual == 2) {
                    $columnasDisponibles = $row->keys()->toArray();
                    // Guardar en los detalles para que el usuario pueda verlas
                    $this->detalles[] = "DEBUG - Columnas detectadas en Excel: " . implode(', ', $columnasDisponibles);
                }
                
                // Obtener datos del Excel (normalizar nombres de columnas)
                // Agregar más variaciones posibles para cada campo
                $tipoActivo = $this->obtenerValor($row, [
                    'tipo de activo',
                    'tipo_de_activo',
                    'tipo de activo fijo',
                    'tipo_de_activo_fijo',
                    'tipo_de_activo_fij', 
                    'tipo de activo fij',
                    'tipo',
                    'tipodeactivo'
                ]);
                
                $denominacion = $this->obtenerValor($row, [
                    'denominacion del activo fijo',
                    'denominacion_del_activo_fijo',
                    'denominaciondelactivofijo',
                    'denominacion_del_activo_fij',
                    'denominacion del activo fij',
                    'denominacion_del_activo',
                    'denominacion del activo',
                    'denominacion',
                    'denominaciondelactivofij'
                ]);
                
                $descripcion = $this->obtenerValor($row, [
                    'descripcion_tecnica_del_activo',
                    'descripcion tecnica del activo',
                    'descripcion_tecnica',
                    'descripcion tecnica',
                    'descripcion',
                    'descripciontecnicadelactivo'
                ]);
                
                $personalCargo = $this->obtenerValor($row, [
                    'personal_a_cargo',
                    'personal a cargo',
                    'personal',
                    'persona_a_cargo',
                    'persona a cargo',
                    'personalacargo'
                ]);
                
                $observaciones = $this->obtenerValor($row, [
                    'observaciones',
                    'observacion',
                    'observaciones'
                ]);
                
                // Validar campos requeridos
                if (empty($denominacion)) {
                    $this->errores++;
                    // Mostrar las columnas disponibles para ayudar en el debug
                    $columnasDisponibles = implode(', ', $row->keys()->toArray());
                    $this->detalles[] = "Fila {$numeroFilaActual}: Denominación es requerida. Columnas disponibles: {$columnasDisponibles}";
                    continue;
                }
                
                // idsede → usar siempre la sede del usuario que está importando
                $idsede = $sedeUsuario;
                
                // TIPO DE ACTIVO → Categoría (buscar por nombre, tipo Accesorio = 2)
                $idcategoria = ImportacionController::buscarCategoriaPorNombre($tipoActivo, 2);
                if (!$idcategoria) {
                    $this->errores++;
                    $tipoActivoMostrar = !empty($tipoActivo) ? "'{$tipoActivo}'" : 'vacío';
                    $this->detalles[] = "Fila {$numeroFilaActual}: Categoría {$tipoActivoMostrar} no encontrada (tipo Accesorio)";
                    continue;
                }
                
                // ESTADO DEL ACTIVO → Estado (por defecto seminuevo id=2)
                $idestado = 2; // Seminuevo por defecto
                
                // PERSONAL A CARGO → Persona asignada (buscar por nombre)
                $idpersona = null;
                if (!empty($personalCargo)) {
                    $idpersona = ImportacionController::buscarPersonaPorNombre($personalCargo);
                    if (!$idpersona) {
                        // No es un error crítico, solo avisar
                        $this->detalles[] = "Fila {$numeroFilaActual}: Persona '{$personalCargo}' no encontrada, se dejará sin asignar";
                    }
                }
                
                // Combinar descripción y observaciones
                $descripcionCompleta = $descripcion;
                if (!empty($observaciones)) {
                    $descripcionCompleta .= ($descripcionCompleta ? ' | ' : '') . "Observaciones: {$observaciones}";
                }
                
                // Generar código automáticamente
                $codigo = $this->generarCodigo($idcategoria, $denominacion, $idsede);
                
                // Crear el accesorio
                $accesorio = new Accesorio();
                $accesorio->idsede = $idsede;
                $accesorio->idpersona = $idpersona;
                $accesorio->idcategoria = $idcategoria;
                $accesorio->idestado = $idestado;
                $accesorio->denominacion = $denominacion;
                $accesorio->codigo = $codigo;
                $accesorio->descripcion = $descripcionCompleta ?: 'Sin descripción';
                $accesorio->condicion = $idpersona ? '1' : '0';
                $accesorio->fecha_asignacion = $idpersona ? Carbon::now()->format('Y-m-d') : null;
                $accesorio->imagen = 'producto.png';
                $accesorio->save();
                
                $this->registrosImportados++;
                
            } catch (\Exception $e) {
                $this->errores++;
                $this->detalles[] = "Fila {$numeroFilaActual}: Error - " . $e->getMessage();
            }
        }
    }
    
    private function obtenerValor($row, $nombresPosibles)
    {
        // Primero intentar búsqueda exacta (case insensitive)
        foreach ($nombresPosibles as $nombre) {
            foreach ($row->keys() as $key) {
                if (strcasecmp(trim($key), trim($nombre)) === 0) {
                    $valor = $row[$key];
                    return $valor !== null ? trim((string)$valor) : '';
                }
            }
        }
        
        // Si no se encuentra exacto, intentar normalización
        foreach ($nombresPosibles as $nombre) {
            // Normalizar nombre (eliminar espacios, convertir a minúsculas, reemplazar guiones y guiones bajos)
            $nombreNormalizado = strtolower(str_replace([' ', '_', '-', '.'], '', $nombre));
            
            foreach ($row->keys() as $key) {
                $keyNormalizada = strtolower(str_replace([' ', '_', '-', '.'], '', $key));
                if ($keyNormalizada === $nombreNormalizado) {
                    $valor = $row[$key];
                    return $valor !== null ? trim((string)$valor) : '';
                }
            }
        }
        
        // Último intento: búsqueda parcial (contains)
        foreach ($nombresPosibles as $nombre) {
            $nombreBuscar = strtolower(trim($nombre));
            foreach ($row->keys() as $key) {
                $keyLower = strtolower(trim($key));
                // Buscar si el nombre está contenido en la key o viceversa
                if (strpos($keyLower, $nombreBuscar) !== false || strpos($nombreBuscar, $keyLower) !== false) {
                    $valor = $row[$key];
                    return $valor !== null ? trim((string)$valor) : '';
                }
            }
        }
        
        return '';
    }
    
    private function generarCodigo($idcategoria, $denominacion, $idsede)
    {
        // Obtener categoría
        $categoria = \App\Categoria::find($idcategoria);
        $categoriaCode = $categoria ? strtoupper(substr($categoria->nombre, 0, 2)) : 'AC';
        
        // Obtener denominación (2 primeras letras)
        $denominacionCode = strtoupper(substr($denominacion, 0, 2));
        
        // Obtener hora actual (2 primeros dígitos)
        $hora = date('H');
        
        // Buscar el siguiente número disponible
        $base = "{$categoriaCode}-{$denominacionCode}";
        
        // Buscar códigos existentes que empiecen con la base y tengan el formato correcto (CAT-DEN-##-HH)
        $codigosExistentes = Accesorio::where('idsede', $idsede)
            ->where('codigo', 'LIKE', "{$base}-%")
            ->pluck('codigo')
            ->toArray();
        
        $siguiente = 1;
        if (!empty($codigosExistentes)) {
            $numeros = [];
            foreach ($codigosExistentes as $codigo) {
                $partes = explode('-', $codigo);
                // Verificar que tenga el formato correcto (al menos 4 partes: CAT-DEN-##-HH)
                if (count($partes) >= 3) {
                    $num = (int)$partes[2];
                    // Solo considerar números válidos
                    if ($num > 0) {
                        $numeros[] = $num;
                    }
                }
            }
            // Encontrar el siguiente número disponible
            while (in_array($siguiente, $numeros)) {
                $siguiente++;
            }
        }
        
        // Formato: CAT-DEN-##-HH
        // Ejemplo: AD-SI-01-16
        return "{$base}-" . str_pad($siguiente, 2, '0', STR_PAD_LEFT) . "-{$hora}";
    }
    
    public function getRegistrosImportados()
    {
        return $this->registrosImportados;
    }
    
    public function getErrores()
    {
        return $this->errores;
    }
    
    public function getDetalles()
    {
        return $this->detalles;
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AccesoriosImport;
use App\Accesorio;
use App\Categoria;
use App\Estado;
use App\Persona;
use App\Sede;

class ImportacionController extends Controller
{
    public function procesar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        try {
            $tipoActivo = $request->input('tipo_activo');
            $archivo = $request->file('archivo');
            
            if (!$archivo || !$archivo->isValid()) {
                return response()->json([
                    'exito' => false,
                    'mensaje' => 'El archivo no es válido',
                    'detalles' => []
                ], 422);
            }
            
            if ($tipoActivo === 'accesorio') {
                // Procesar importación de accesorios
                $import = new AccesoriosImport();
                Excel::import($import, $archivo);
                
                return response()->json([
                    'exito' => true,
                    'mensaje' => "Se importaron {$import->getRegistrosImportados()} accesorios exitosamente. {$import->getErrores()} errores encontrados.",
                    'detalles' => $import->getDetalles(),
                    'registros_importados' => $import->getRegistrosImportados(),
                    'errores' => $import->getErrores()
                ]);
            } elseif ($tipoActivo === 'dispositivo') {
                // TODO: Implementar importación de dispositivos
                return response()->json([
                    'exito' => false,
                    'mensaje' => 'La importación de dispositivos aún no está implementada',
                    'detalles' => []
                ], 422);
            } else {
                return response()->json([
                    'exito' => false,
                    'mensaje' => 'Tipo de activo no válido',
                    'detalles' => []
                ], 422);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'exito' => false,
                'mensaje' => 'Error al procesar el archivo: ' . $e->getMessage(),
                'detalles' => []
            ], 500);
        }
    }
    
    // Métodos auxiliares para buscar IDs por nombre
    public static function buscarSedePorNombre($nombre)
    {
        if (empty($nombre)) return null;
        
        $sede = Sede::where('nombre', 'LIKE', "%{$nombre}%")->first();
        return $sede ? $sede->id : null;
    }
    
    public static function buscarCategoriaPorNombre($nombre, $tipo = 2)
    {
        if (empty($nombre)) return null;
        
        // Búsqueda case-insensitive (sin importar mayúsculas/minúsculas)
        $categoria = Categoria::whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($nombre) . '%'])
            ->where('tipo', $tipo)
            ->first();
        return $categoria ? $categoria->id : null;
    }
    
    public static function buscarEstadoPorNombre($nombre)
    {
        if (empty($nombre)) return null;
        
        // Mapeo de estados comunes
        $mapeoEstados = [
            'BUENO' => 'BUENO',
            'REGULAR' => 'REGULAR',
            'MALO' => 'MALO',
            'SEMINUEVO' => 'SEMINUEVO',
            'NUEVO' => 'NUEVO',
            'EN REPARACIÓN' => 'EN REPARACIÓN',
            'EN REPARACION' => 'EN REPARACIÓN'
        ];
        
        $nombreNormalizado = strtoupper(trim($nombre));
        if (isset($mapeoEstados[$nombreNormalizado])) {
            $nombreNormalizado = $mapeoEstados[$nombreNormalizado];
        }
        
        $estado = Estado::where('nombre', 'LIKE', "%{$nombreNormalizado}%")
            ->where('condicion', 1)
            ->first();
        return $estado ? $estado->id : null;
    }
    
    public static function buscarPersonaPorCedula($cedula)
    {
        if (empty($cedula)) return null;
        
        $persona = Persona::where('num_documento', $cedula)->first();
        return $persona ? $persona->id : null;
    }
    
    public static function buscarPersonaPorNombre($nombre)
    {
        if (empty($nombre)) return null;
        
        // Búsqueda case-insensitive (sin importar mayúsculas/minúsculas)
        $persona = Persona::whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($nombre) . '%'])->first();
        return $persona ? $persona->id : null;
    }
}

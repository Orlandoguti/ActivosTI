<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Crypt;
use App\Accesorio;
use App\Dispositivo;

class AccesorioController extends Controller
{
    
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $condicion = $request->input('condicion');    
        $sede = \Auth::user()->idsede;
        
            $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->leftJoin('sedes', 'accesorios.idsede', '=', 'sedes.id')
            ->leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->leftJoin('estados', 'accesorios.idestado', '=', 'estados.id')
            ->where('accesorios.idsede', '=', $sede)
            ->where(function ($query) use ($buscar) {
                $query->where('accesorios.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_compra', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_garantia', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.denominacion', 'LIKE', "%$buscar%")
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('estados.nombre', 'LIKE', "%$buscar%");                    
            })
            ->when($condicion !== null && $condicion !== '', function ($query) use ($condicion) {
                // Aplicar el filtro de grupo solo si se proporciona un grupo
                return $query->where('accesorios.condicion', $condicion);
            })
            ->select('personas.nombre as asignado','categorias.id as idcategoria','categorias.nombre as ncategoria','estados.id as idestado','estados.nombre as nestado','accesorios.condicion','accesorios.idpersona','accesorios.id','accesorios.codigo','accesorios.denominacion','accesorios.fecha_compra','accesorios.fecha_asignacion','accesorios.created_at','accesorios.fecha_garantia','accesorios.descripcion','accesorios.imagen')
            ->orderBy('accesorios.id', 'asc')->paginate(7);         
          
        
        $cont=Accesorio::count();
        return [
            'pagination' => [
                'total'        => $accesorios->total(),
                'current_page' => $accesorios->currentPage(),
                'per_page'     => $accesorios->perPage(),
                'last_page'    => $accesorios->lastPage(),
                'from'         => $accesorios->firstItem(),
                'to'           => $accesorios->lastItem(),
            ],
            'accesorios' => $accesorios,'cont'=>$cont
        ];
    }
    public function indexPrint(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;  
        $sede = \Auth::user()->idsede;
        
            $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->leftJoin('sedes', 'accesorios.idsede', '=', 'sedes.id')
            ->leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->where('accesorios.idsede', '=', $sede)
            ->where(function ($query) use ($buscar) {
                $query->where('accesorios.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_compra', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_garantia', 'LIKE', "%$buscar%")                   
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscar%");                    
            })
            ->select('personas.nombre as asignado','categorias.nombre as ncategoria','accesorios.condicion','accesorios.idpersona','accesorios.id','accesorios.codigo','accesorios.fecha_compra','accesorios.fecha_asignacion','accesorios.created_at','accesorios.fecha_garantia','accesorios.descripcion','accesorios.imagen')
            ->orderBy('accesorios.id', 'asc')->paginate(7);         
          
        
        $cont=Accesorio::count();
        return [
            'pagination' => [
                'total'        => $accesorios->total(),
                'current_page' => $accesorios->currentPage(),
                'per_page'     => $accesorios->perPage(),
                'last_page'    => $accesorios->lastPage(),
                'from'         => $accesorios->firstItem(),
                'to'           => $accesorios->lastItem(),
            ],
            'accesorios' => $accesorios,'cont'=>$cont
        ];
    }
    public function indexprestamo(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
    
        $buscar = $request->buscar;
    
        $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->where(function ($query) use ($buscar) {
                $query->where('accesorios.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('personas.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.descripcion', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.nombre', 'LIKE', "%$buscar%");
            })
            ->select('accesorios.nombre as ncategoria','accesorios.id', 'accesorios.codigo', 'personas.nombre as asignado', 'accesorios.fecha_compra', 'accesorios.fecha_garantia','accesorios.descripcion', 'accesorios.imagen', 'accesorios.condicion')
            ->where('accesorios.condicion', '=', 0)
            ->orderBy('accesorios.id', 'asc')
            ->paginate(5);
    
        return [
            'pagination' => [
                'total' => $accesorios->total(),
                'current_page' => $accesorios->currentPage(),
                'per_page' => $accesorios->perPage(),
                'last_page' => $accesorios->lastPage(),
                'from' => $accesorios->firstItem(),
                'to' => $accesorios->lastItem(),
            ],
            'accesorios' => $accesorios,
        ];
    }
    public function asignar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $accesorios = Accesorio::findOrFail($request->id);
        $accesorios->idpersona = $request->idpersona ?: null;      
        if($accesorios->idpersona == ''){
            $accesorios->condicion = '0';
            $accesorios->fecha_asignacion = null;
        }else{
            $accesorios->condicion = '1';
            if (empty($accesorios->fecha_asignacion)) {
                $accesorios->fecha_asignacion = now()->format('Y-m-d');
            }
        }        
        $accesorios->save();
    }   
    public function listarDispositivoMantenimiento(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        
        if ($buscar==''){
            $dispositivos = Dispositivo::join('categorias','dispositivos.idcategoria','=','categorias.id')
            ->join('unidads','dispositivos.idunidad','=','unidads.id')
            ->join('tiempos','dispositivos.idtiempo','=','tiempos.id')
            ->join('estados','dispositivos.idestado','=','estados.id')
            ->select('dispositivos.id','dispositivos.idcategoria','dispositivos.estado','dispositivos.idunidad','dispositivos.idtiempo','dispositivos.idestado','idred','dispositivos.codigo','dispositivos.modelo','categorias.nombre as nombre_categoria','unidads.nombre as nombre_unidad','tiempos.nombre as nombre_tiempo','estados.nombre as nombre_estado','dispositivos.stock','dispositivos.tiempo','dispositivos.descripcion','dispositivos.marca','dispositivos.imagen','dispositivos.condicion')
            ->where('dispositivos.estado', '=', 1)
            ->orderBy('categorias.id', 'asc')->paginate(7);
        }
        else{
            $dispositivos = Dispositivo::join('categorias','dispositivo.idcategoria','=','categorias.id')
            ->join('unidads','dispositivos.idunidad','=','unidads.id')
            ->join('tiempos','dispositivos.idtiempo','=','tiempos.id')
            ->join('estados','dispositivos.idestado','=','estados.id')
            ->select('dispositivos.id','dispositivos.idcategoria','dispositivos.estado','dispositivos.idunidad','dispositivos.idtiempo','dispositivos.idestado','idred','dispositivos.codigo','dispositivos.modelo','categorias.nombre as nombre_categoria','unidads.nombre as nombre_unidad','tiempos.nombre as nombre_tiempo','estados.nombre as nombre_estado','dispositivos.stock','dispositivos.tiempo','dispositivos.descripcion','dispositivos.marca','dispositivos.imagen','dispositivos.condicion')
            ->where('dispositivos.estado', '=', 1)
            ->where('dispositivos.'.$criterio, 'like', '%'. $buscar . '%')
            ->orderBy('categorias.id', 'asc')->paginate(7);
        }
        

        return [
            'pagination' => [
                'total'        => $dispositivos->total(),
                'current_page' => $dispositivos->currentPage(),
                'per_page'     => $dispositivos->perPage(),
                'last_page'    => $dispositivos->lastPage(),
                'from'         => $dispositivos->firstItem(),
                'to'           => $dispositivos->lastItem(),
            ],
            'dispositivos' => $dispositivos
        ];
    }
    public function listarDispositivoPrestamo(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        
        if ($buscar==''){
            $dispositivos = Dispositivo::join('categorias','dispositivos.idcategoria','=','categorias.id')
            ->join('unidads','dispositivos.idunidad','=','unidads.id')
            ->join('tiempos','dispositivos.idtiempo','=','tiempos.id')
            ->join('estados','dispositivos.idestado','=','estados.id')
            ->select('dispositivos.id','dispositivos.idcategoria','dispositivos.idunidad','dispositivos.idtiempo','dispositivos.idestado','idred','dispositivos.codigo','dispositivos.modelo','categorias.nombre as nombre_categoria','unidads.nombre as nombre_unidad','tiempos.nombre as nombre_tiempo','estados.nombre as nombre_estado','dispositivos.stock','dispositivos.tiempo','dispositivos.descripcion','dispositivos.marca','dispositivos.imagen','dispositivos.condicion')
            ->orderBy('categorias.id', 'asc')->paginate(7);
        }
        else{
            $dispositivos = Dispositovo::join('categorias','dispositivo.idcategoria','=','categorias.id')
            ->join('unidads','dispositivo.idunidad','=','unidads.id')
            ->join('tiempos','dispositivo.idtiempo','=','tiempos.id')
            ->join('estados','dispositivo.idestado','=','estados.id')
            ->select('dispositivos.id','dispositivos.idcategoria','dispositivos.idunidad','dispositivos.idtiempo','dispositivos.idestado','idred','dispositivos.codigo','dispositivos.modelo','categorias.nombre as nombre_categoria','unidads.nombre as nombre_unidad','tiempos.nombre as nombre_tiempo','estados.nombre as nombre_estado','dispositivos.stock','dispositivos.tiempo','dispositivos.descripcion','dispositivos.marca','dispositivos.imagen','dispositivos.condicion')
            ->where('dispositivos.'.$criterio, 'like', '%'. $buscar . '%')
            ->orderBy('categorias.id', 'asc')->paginate(7);
        }
        

        return [
            'pagination' => [
                'total'        => $dispositivos->total(),
                'current_page' => $dispositivos->currentPage(),
                'per_page'     => $dispositivos->perPage(),
                'last_page'    => $dispositivos->lastPage(),
                'from'         => $dispositivos->firstItem(),
                'to'           => $dispositivos->lastItem(),
            ],
            'dispositivos' => $dispositivos
        ];
    }
  
    public function store(Request $request)
    {
        $sede = \Auth::user()->idsede;
        if (!$request->ajax()) return redirect('/');
        
        // Validar si el código ya existe
        $query = Accesorio::where('codigo', $request->codigo)
                         ->where('idsede', $sede);
        
        // Si se está editando un registro, excluir ese ID de la búsqueda
        if ($request->id) {
            $query->where('id', '!=', $request->id);
        }
        
        $codigoExistente = $query->first();
        
        if ($codigoExistente) {
            return response()->json([
                'success' => false,
                'message' => 'El código del accesorio ya existe en el sistema.'
            ], 422);
        }
        
        $accesorios = new Accesorio();
        $accesorios->idcategoria = $request->activo;
        $accesorios->idestado = $request->idestado ?: null;
        $accesorios->codigo = $request->codigo;
        $accesorios->idsede = $sede;
        $accesorios->denominacion = $request->denominacion ?: null;
        $accesorios->descripcion = $request->descripcion;
        $accesorios->fecha_compra = $request->fecha_compra;
        $accesorios->fecha_garantia = ($request->fecha_garantia === '' || $request->fecha_garantia === 'null') ? null : $request->fecha_garantia;
        $fileData = $request->file('imagen');
        if ($request->hasFile('imagen')) {
            $fileName = time() . "_" . $fileData->getClientOriginalName();            
            // Ruta en el sistema de archivos dentro del hosting
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/accesorios/';        
            // Mueve la imagen a la carpeta correcta
            $fileData->move($filePath, $fileName);
            // Guarda solo el nombre del archivo en la base de datos
            $accesorios->imagen = $fileName;
        }
        $accesorios->condicion = '0';
        $accesorios->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Accesorio registrado con éxito.'
        ]);
    }
    public function update(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $accesorios = Accesorio::findOrFail($request->id);
        $accesorios->idcategoria = $request->activo;
        $accesorios->idestado = $request->idestado ?: null;
        $accesorios->codigo = $request->codigo;
        $accesorios->denominacion = $request->denominacion ?: null;
        $accesorios->descripcion = $request->descripcion;
        $accesorios->fecha_compra = $request->fecha_compra;
        $accesorios->fecha_garantia = ($request->fecha_garantia === '' || $request->fecha_garantia === 'null') ? null : $request->fecha_garantia;
        $fileData = $request->file('imagen');
        if ($request->hasFile('imagen')) {
            $fileName = time() . "_" . $fileData->getClientOriginalName();
            
            // Ruta en el sistema de archivos dentro del hosting
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/accesorios/';
        
            // Mueve la imagen a la carpeta correcta
            $fileData->move($filePath, $fileName);
        
            // Guarda solo el nombre del archivo en la base de datos
            $accesorios->imagen = $fileName;
        }
        $accesorios->save();
    }

    public function eliminarMultiple(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $sede = \Auth::user()->idsede;
        $accesorios = Accesorio::where('idsede', $sede)
            ->whereIn('id', $request->ids)
            ->get();

        if ($accesorios->isEmpty()) {
            return response()->json(['message' => 'No se encontraron accesorios para eliminar.'], 422);
        }

        try {
            DB::beginTransaction();

            $imagenes = $accesorios->pluck('imagen')->filter()->values();
            $ids = $accesorios->pluck('id')->toArray();

            Accesorio::where('idsede', $sede)->whereIn('id', $ids)->delete();

            DB::commit();

            foreach ($imagenes as $imagen) {
                $this->eliminarImagenAccesorio($imagen);
            }

            return response()->json([
                'message' => 'Accesorios eliminados correctamente.',
                'total' => count($ids),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'No se pudieron eliminar los accesorios: ' . $e->getMessage()], 500);
        }
    }

    private function eliminarImagenAccesorio($imagen)
    {
        $nombre = basename($imagen);

        if (!$nombre || in_array($nombre, ['producto.png', 'default.png'])) {
            return;
        }

        $ruta = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . DIRECTORY_SEPARATOR . 'imagenes' . DIRECTORY_SEPARATOR . 'accesorios' . DIRECTORY_SEPARATOR . $nombre;

        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }

    public function pdfAccesorio(Request $request)
    {
    
        $buscar = $request->buscar;
        $condicion = $request->input('condicion');    
        $sede = \Auth::user()->idsede;
        
            $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->leftJoin('sedes', 'accesorios.idsede', '=', 'sedes.id')
            ->where('accesorios.idsede', '=', $sede)
            ->where(function ($query) use ($buscar) {
                $query->where('accesorios.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_compra', 'LIKE', "%$buscar%")
                    ->orWhere('accesorios.fecha_garantia', 'LIKE', "%$buscar%")                   
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscar%");                    
            })            
            ->when($condicion !== null && $condicion !== '', function ($query) use ($condicion) {
                return $query->where('accesorios.condicion', $condicion);
            })
            ->select('personas.nombre','categorias.nombre as ncategoria','accesorios.condicion','accesorios.idpersona','accesorios.id','accesorios.codigo','accesorios.fecha_compra','accesorios.fecha_asignacion','accesorios.created_at','accesorios.fecha_garantia','accesorios.descripcion','accesorios.imagen')
            ->orderBy('accesorios.id', 'asc')->get();

            $pdf = \PDF::loadView('pdf.accesorio',['accesorios'=>$accesorios]);
            return $pdf->stream('Accesorio.pdf');
        }
    public function selectAccesorio()
        {
            $persona = Auth::user()->persona->id;
            $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->select('personas.id','personas.nombre','accesorios.id','accesorios.codigo','categorias.nombre as cnombre','accesorios.condicion')
            ->where('personas.id','=', $persona)
            ->orderBy('categorias.nombre', 'asc')->get();
    
            return ['accesorios' => $accesorios];
        }
        
    public function verificarCodigo(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $sede = \Auth::user()->idsede;
        $codigo = $request->codigo;
        $excludeId = $request->exclude_id;
        
        $query = Accesorio::where('codigo', $codigo)
                         ->where('idsede', $sede);
        
        // Si se está editando un registro, excluir ese ID de la búsqueda
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $existe = $query->exists();
        
        return response()->json([
            'existe' => $existe
        ]);
    }

    public function todosLosCodigos()
    {
        if (!request()->ajax()) return redirect('/');
        
        $sede = \Auth::user()->idsede;
        
        $codigos = Accesorio::where('idsede', $sede)
            ->whereNotNull('codigo')
            ->pluck('codigo')
            ->toArray();
            
        return response()->json(['codigos' => $codigos]);
    }
}


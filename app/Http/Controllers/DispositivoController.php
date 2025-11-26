<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Crypt;
use App\Dispositivo;
use App\Accesorio;

class DispositivoController extends Controller
{
    
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
    
        $buscar = $request->buscar;
        $condicion = $request->input('condicion');
        $mantenimiento = $request->input('mantenimiento');
        $sede = \Auth::user()->idsede;
        $estado = $request->input('estado');

        $query = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->leftJoin('sedes', 'dispositivos.idsede', '=', 'sedes.id')
            ->where('dispositivos.idsede', '=', $sede);

        // Aplicar filtro de mantenimiento si está activo
        if ($mantenimiento) {
            $hoy = now();
            $sieteDiasDespues = $hoy->copy()->addDays(7);
            $query->whereNotNull('fecha_mantenimiento_proximo')
                  ->where('fecha_mantenimiento_proximo', '<=', $sieteDiasDespues);
        }

        // Aplicar búsqueda
        $query->where(function ($query) use ($buscar) {
            $query->where('dispositivos.codigo', 'LIKE', "%$buscar%")
                ->orWhere('dispositivos.marca', 'LIKE', "%$buscar%")
                ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                ->orWhere('dispositivos.color', 'LIKE', "%$buscar%")
                ->orWhere('personas.nombre', 'LIKE', "%$buscar%")
                ->orWhere('personas.ceco', 'LIKE', "%$buscar%")
                ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                ->orWhere('categorias.nombre', 'LIKE', "%$buscar%")
                ->orWhere('dispositivos.ipred', 'LIKE', "%$buscar%")
                ->orWhere('estados.nombre', 'LIKE', "%$buscar%");
        });

        // Aplicar filtro de condición si existe
        if ($condicion !== null && $condicion !== '') {
            $query->where('dispositivos.condicion', $condicion);
        }
        if ($estado !== null && $estado !== '') {
            $query->where('dispositivos.estado', $estado);
        }

        $dispositivos = $query->select(
            'dispositivos.idsede',
            'dispositivos.id',
            'dispositivos.idpersona',
            'dispositivos.fecha_mantenimiento_proximo',
            'dispositivos.ipred',
            'dispositivos.idcategoria',
            'dispositivos.idestado',
            'dispositivos.codigo',
            'personas.nombre as asignado',
            'dispositivos.fecha_compra',
            'dispositivos.fecha_asignacion',
            'dispositivos.fecha_garantia',
            'dispositivos.modelo',
            'categorias.nombre as ncategoria',
            'estados.nombre as nestado',
            'dispositivos.descripcion',
            'dispositivos.marca',
            'dispositivos.serial',
            'dispositivos.color',
            'dispositivos.imagen',
            'dispositivos.estado',
            'dispositivos.condicion'
        )
        ->orderBy('dispositivos.id', 'desc')
        ->paginate(7);

        $cont = Dispositivo::count();
        return [
            'pagination' => [
                'total' => $dispositivos->total(),
                'current_page' => $dispositivos->currentPage(),
                'per_page' => $dispositivos->perPage(),
                'last_page' => $dispositivos->lastPage(),
                'from' => $dispositivos->firstItem(),
                'to' => $dispositivos->lastItem(),
            ],
            'dispositivos' => $dispositivos,
            'cont' => $cont
        ];
    }

    public function indexPrint(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
    
        $buscarprint = $request->buscarprint;
        $sede = \Auth::user()->idsede;

        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->leftJoin('sedes', 'dispositivos.idsede', '=', 'sedes.id')
            ->where('dispositivos.idsede', '=', $sede)
            ->where('dispositivos.estado', '=', 1)
            ->where(function ($query) use ($buscarprint) {
                $query->where('dispositivos.codigo', 'LIKE', "%$buscarprint%")
                    ->orWhere('dispositivos.marca', 'LIKE', "%$buscarprint%")
                    ->orWhere('dispositivos.color', 'LIKE', "%$buscarprint%")
                    ->orWhere('dispositivos.modelo', 'LIKE', "%$buscarprint%")
                    ->orWhere('personas.nombre', 'LIKE', "%$buscarprint%")
                    ->orWhere('dispositivos.serial', 'LIKE', "%$buscarprint%")
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscarprint%")
                    ->orWhere('dispositivos.ipred', 'LIKE', "%$buscarprint%")
                    ->orWhere('estados.nombre', 'LIKE', "%$buscarprint%");
            })
            ->select('dispositivos.idsede','dispositivos.estado','dispositivos.id', 'dispositivos.idpersona', 'dispositivos.ipred','dispositivos.idcategoria', 'dispositivos.idestado','dispositivos.codigo', 'personas.nombre as asignado', 'dispositivos.fecha_compra', 'dispositivos.fecha_garantia', 'dispositivos.modelo', 'categorias.nombre as ncategoria', 'estados.nombre as nestado', 'dispositivos.descripcion', 'dispositivos.marca', 'dispositivos.serial','dispositivos.color', 'dispositivos.imagen', 'dispositivos.condicion')
            ->orderBy('dispositivos.id', 'desc')
            ->paginate(8);
    
        $cont = Dispositivo::count();
        return ['dispositivos' => $dispositivos,'cont' => $cont];
    }
    public function generarPdfQr(Request $request)
    {
        // Recibir los dispositivos seleccionados
        $dispositivos = $request->input('dispositivosParaPDF'); 
    
        // Verificar que se recibieron los dispositivos correctamente
        if (empty($dispositivos)) {
            return response()->json(['error' => 'No se recibieron dispositivos'], 400);
        }
    
        // Calcular la altura total de las etiquetas
        $heightPerLabel = 5 * 96; // 5 cm de altura * 96 píxeles/cm
        $totalHeight = count($dispositivos) * $heightPerLabel; // Altura total de todas las etiquetas
    
        // Generar el PDF con Blade y DomPDF, definiendo el tamaño de página (6 cm de ancho, altura dinámica)
        $pdf = Pdf::loadView('pdf.qrdispositivos', compact('dispositivos'))
                  ->setPaper([0, 0, 170, $totalHeight]); // 6 cm de ancho, altura dinámica según cantidad de dispositivos
    
        // Asegurarse de que no haya márgenes adicionales generando espacio en blanco
        $pdf->setOption('no-outline', true); // Evita el borde por defecto
        $pdf->setOption('isHtml5ParserEnabled', true); // Habilitar HTML5
    
        // Retornar el PDF como flujo (stream)
        return $pdf->stream('ListaPdf.pdf');
    }
    

    public function indexprestamo(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
    
        $buscar = $request->buscar;        
        $sede = \Auth::user()->idsede;
    
        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->where('dispositivos.idsede', '=', $sede)
            ->where('dispositivos.estado', '=', 1)
            ->where(function ($query) use ($buscar) {
                $query->where('dispositivos.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.marca', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.color', 'LIKE', "%$buscar%")
                    ->orWhere('personas.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('estados.nombre', 'LIKE', "%$buscar%");
            })
            ->select('dispositivos.estado','dispositivos.id','dispositivos.ipred', 'dispositivos.codigo', 'personas.nombre as asignado', 'dispositivos.fecha_compra', 'dispositivos.fecha_garantia', 'dispositivos.modelo', 'categorias.nombre as ncategoria','estados.nombre as nestado', 'dispositivos.descripcion', 'dispositivos.marca', 'dispositivos.serial','dispositivos.color', 'dispositivos.imagen', 'dispositivos.condicion')
            ->where('dispositivos.condicion', '=', 0)
            ->orderBy('categorias.id', 'asc')
            ->paginate(5);
    
        return [
            'pagination' => [
                'total' => $dispositivos->total(),
                'current_page' => $dispositivos->currentPage(),
                'per_page' => $dispositivos->perPage(),
                'last_page' => $dispositivos->lastPage(),
                'from' => $dispositivos->firstItem(),
                'to' => $dispositivos->lastItem(),
            ],
            'dispositivos' => $dispositivos,
        ];
    }

    
    public function obtenerCabecera(Request $request){
        if (!$request->ajax()) return redirect('/');
 
        $id = $request->id;
         

        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
        ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
        ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->select('dispositivos.id','dispositivos.codigo','dispositivos.estado','fecha_baja','dispositivos.ipred','dispositivos.fecha_compra','dispositivos.fecha_mantenimiento_proximo','dispositivos.fecha_asignacion','dispositivos.fecha_garantia','dispositivos.modelo','categorias.nombre as ncategoria','estados.nombre as nestado','dispositivos.descripcion','dispositivos.marca','dispositivos.serial','dispositivos.color','dispositivos.imagen','dispositivos.condicion')
            ->where('dispositivos.id','=',$id)
        ->orderBy('dispositivos.id', 'desc')->take(1)->get();

         
        return [
           
            'dispositivos' => $dispositivos
        ];
    }

    public function obtenerDetalles(Request $request){
        if (!$request->ajax()) return redirect('/');
 
        $id = $request->id;
         
        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
        ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
        ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->select('dispositivos.created_at','dispositivos.fecha_asignacion','dispositivos.fecha_baja','dispositivos.estado','dispositivos.id','dispositivos.codigo','dispositivos.ipred','dispositivos.fecha_mantenimiento_proximo','personas.ceco as area','personas.nombre as asignado','dispositivos.fecha_compra','dispositivos.fecha_garantia','dispositivos.modelo','categorias.nombre as ncategoria','estados.nombre as nestado','dispositivos.descripcion','dispositivos.marca','dispositivos.serial','dispositivos.color','dispositivos.imagen','dispositivos.condicion')
            ->where('dispositivos.id','=',$id)
        ->orderBy('dispositivos.id', 'desc')->get();

         
        return [
           
            'dispositivos' => $dispositivos
        ];
    }
   
   
    public function store(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $sede = \Auth::user()->idsede;

        $dispositivos = new Dispositivo();
        $dispositivos->idcategoria = $request->idcategoria;
        $dispositivos->ipred = !empty(trim($request->ipred)) ? $request->ipred : 'Sin IP Red';
        $dispositivos->idestado = $request->idestado;
        $dispositivos->idsede = $sede;
        $dispositivos->codigo = $request->codigo;
        $dispositivos->modelo = $request->modelo;
        $dispositivos->marca = $request->marca;
        $dispositivos->serial = $request->serial;
        $dispositivos->color = $request->color;
        $dispositivos->descripcion = $request->descripcion;
        $dispositivos->ipred = $request->ipred ?: 'Sin IP Red';
        $dispositivos->estado = 1;
        $dispositivos->fecha_compra = $request->fecha_compra;
        $dispositivos->fecha_garantia = $request->fecha_garantia;
        $dispositivos->fecha_mantenimiento_proximo = $request->fecha_mantenimiento_proximo;
    
      
        
        $fileData = $request->file('imagen');
        if ($request->hasFile('imagen')) {
            $fileName = time() . "_" . $fileData->getClientOriginalName();
            
            // Ruta en el sistema de archivos dentro del hosting
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/dispositivos/';
        
            // Mueve la imagen a la carpeta correcta
            $fileData->move($filePath, $fileName);
        
            // Guarda solo el nombre del archivo en la base de datos
            $dispositivos->imagen = $fileName;
        }
    
        $dispositivos->condicion = '0';
        $dispositivos->save();  
    }
    public function asignar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $dispositivos = Dispositivo::findOrFail($request->id);
        $dispositivos->idpersona = $request->idpersona ?: null; 
        if($dispositivos->idpersona == ''){
            $dispositivos->condicion = '0';
            $dispositivos->fecha_asignacion = null;
        }else{
            $dispositivos->condicion = '1';
            $dispositivos->fecha_asignacion = now()->format('Y-m-d'); 
        }        
        $dispositivos->save();
    }
    public function update(Request $request)
    {
        $fecha_garantia = $request->fecha_garantia;
        $fecha = $request->fecha_mantenimiento_proximo;
        $fecha_compra = $request->fecha_compra;
        if (!$request->ajax()) return redirect('/');
        $dispositivos = Dispositivo::findOrFail($request->id);
        $dispositivos->idcategoria = $request->idcategoria;
        $dispositivos->idestado = $request->idestado;
        $dispositivos->ipred = !empty(trim($request->ipred)) ? $request->ipred : 'Sin IP Red';
        $dispositivos->codigo = $request->codigo;
        $dispositivos->modelo = $request->modelo;
        $dispositivos->marca = $request->marca;
        $dispositivos->serial = $request->serial;
        $dispositivos->color = $request->color;
        $dispositivos->descripcion = $request->descripcion;
        $dispositivos->ipred = $request->ipred ?: 'Sin IP Red';
        $dispositivos->fecha_compra = ($fecha_compra === '' || $fecha_compra === 'null') ? null : $fecha_compra;
        $dispositivos->fecha_garantia = ($fecha_garantia === '' || $fecha_garantia === 'null') ? null : $fecha_garantia;
        $dispositivos->fecha_mantenimiento_proximo = ($fecha === '' || $fecha === 'null') ? null : $fecha;
        $fileData = $request->file('imagen');
        if ($request->hasFile('imagen')) {
            $fileName = time() . "_" . $fileData->getClientOriginalName();
            
            // Ruta en el sistema de archivos dentro del hosting
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/dispositivos/';
        
            // Mueve la imagen a la carpeta correcta
            $fileData->move($filePath, $fileName);
        
            // Guarda solo el nombre del archivo en la base de datos
            $dispositivos->imagen = $fileName;
        }
        $dispositivos->save();
    }

    public function desactivar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $dispositivos = Dispositivo::findOrFail($request->id);
        $dispositivos->fecha_baja = now()->format('Y-m-d');
        $dispositivos->idpersona = null;
        $dispositivos->condicion = null;
        $dispositivos->fecha_mantenimiento_proximo = null;
        $dispositivos->estado = '0';
        $dispositivos->save();
    }

    public function activar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $dispositivos = Dispositivo::findOrFail($request->id);
        $dispositivos->condicion = '0';
        $dispositivos->estado = '1';
        $dispositivos->save();
    }

    public function pdfDispositivo(Request $request)
    {
    
     $buscar = $request->buscar;
        $condicion = $request->input('condicion');
        $sede = \Auth::user()->idsede;
        $estado = $request->input('estado');
        $mantenimiento = $request->input('mantenimiento');
        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->leftJoin('sedes', 'dispositivos.idsede', '=', 'sedes.id')
            ->where('dispositivos.idsede', '=', $sede)
            ->where(function ($query) use ($buscar) {
                $query->where('dispositivos.codigo', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.marca', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                    ->orWhere('personas.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.modelo', 'LIKE', "%$buscar%")
                    ->orWhere('categorias.nombre', 'LIKE', "%$buscar%")
                    ->orWhere('dispositivos.ipred', 'LIKE', "%$buscar%")
                    ->orWhere('estados.nombre', 'LIKE', "%$buscar%");
            })
            ->when($mantenimiento !== null && $mantenimiento !== '', function ($query) use ($mantenimiento) {
                if($mantenimiento == 'true'){
                $hoy = now()->startOfDay();
                $sieteDiasDespues = $hoy->copy()->addDays(7)->endOfDay();
                $query->whereBetween('dispositivos.fecha_mantenimiento_proximo', [$hoy, $sieteDiasDespues]);
                    }
            })
            
            ->when($condicion !== null && $condicion !== '', function ($query) use ($condicion) {
                return $query->where('dispositivos.condicion', $condicion);
            })
            ->when($estado !== null && $estado !== '', function ($query) use ($estado) {
                return $query->where('dispositivos.estado', $estado);
            })
            ->select('dispositivos.idsede','dispositivos.estado','dispositivos.fecha_baja','dispositivos.id', 'dispositivos.idpersona','dispositivos.ipred','dispositivos.idcategoria', 'dispositivos.idestado','dispositivos.codigo', 'personas.nombre as asignado', 'dispositivos.fecha_compra', 'dispositivos.fecha_asignacion', 'dispositivos.fecha_garantia', 'dispositivos.modelo', 'categorias.nombre as categoria', 'estados.nombre as nestado', 'dispositivos.descripcion', 'dispositivos.marca', 'dispositivos.serial as serie', 'dispositivos.imagen', 'dispositivos.condicion', 'dispositivos.fecha_mantenimiento_proximo')
            ->orderBy('dispositivos.id', 'asc')
            ->get();

            $pdf = \PDF::loadView('pdf.dispositivos',['dispositivos'=>$dispositivos]);
            return $pdf->stream('Dispositivo.pdf');
        }


        public function selectDispositivo()
        {
            $persona = Auth::user()->persona->id;
            $dispositivos = Dispositivo::leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->select('personas.id','personas.nombre','dispositivos.id','dispositivos.estado','dispositivos.marca','dispositivos.modelo','categorias.nombre as cnombre','dispositivos.condicion')
            ->where('personas.id','=', $persona)
            ->where('dispositivos.estado', '=', 1)
            ->orderBy('nombre', 'asc')->get();
    
            return ['dispositivos' => $dispositivos];
        }
        public function selectDispositivoMantenimiento()
        {
            $sede = \Auth::user()->idsede;
            $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
                ->leftJoin('estados', 'dispositivos.idestado', '=', 'estados.id')
                ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
                ->leftJoin('sedes', 'dispositivos.idsede', '=', 'sedes.id')
                ->where('dispositivos.idsede', '=', $sede)
                ->select(
                    'dispositivos.idsede',
                    'dispositivos.id',
                    'dispositivos.idpersona',
                    'dispositivos.ipred',
                    'dispositivos.idcategoria',
                    'dispositivos.idestado',
                    'dispositivos.codigo',
                    'personas.nombre as asignado',
                    'dispositivos.fecha_compra',
                    'dispositivos.fecha_asignacion',
                    'dispositivos.fecha_garantia',
                    'dispositivos.modelo',
                    'categorias.nombre as ncategoria',
                    'estados.nombre as nestado',
                    'dispositivos.descripcion',
                    'dispositivos.marca',
                    'dispositivos.serial',
                    'dispositivos.color',
                    'dispositivos.imagen',
                    'dispositivos.condicion'
                )
                ->orderBy('dispositivos.id', 'desc')
                ->get();

            return ['dispositivos' => $dispositivos];
        }

    public function contarDispositivosMantenimiento(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $sede = \Auth::user()->idsede;
        $hoy = now();
        $sieteDiasDespues = $hoy->copy()->addDays(7);

        $total = Dispositivo::where('dispositivos.idsede', '=', $sede)
            ->whereNotNull('fecha_mantenimiento_proximo')
            ->where('fecha_mantenimiento_proximo', '<=', $sieteDiasDespues)
            ->where('dispositivos.estado', '=', 1)
            ->count();

        return ['total' => $total];
    }

    public function proximosMantenimientos()
    {
        $sede = \Auth::user()->idsede;
        $hoy = Carbon::today();
        $en7dias = Carbon::today()->addDays(7);
        
        $dispositivos = \App\Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->select(
                'dispositivos.estado',
                'dispositivos.imagen',
                'categorias.nombre as ncategoria',
                'dispositivos.marca',
                'personas.nombre as asignado',
                'dispositivos.fecha_mantenimiento_proximo'
            )
            ->whereNotNull('dispositivos.fecha_mantenimiento_proximo')
            ->where('dispositivos.idsede', $sede)
            ->where('dispositivos.estado', '=', 1)
            ->where(function($query) use ($hoy, $en7dias) {
                $query->whereBetween('dispositivos.fecha_mantenimiento_proximo', [$hoy, $en7dias])
                      ->orWhere('dispositivos.fecha_mantenimiento_proximo', '<', $hoy);
            })
            ->orderBy('dispositivos.fecha_mantenimiento_proximo', 'asc')
            ->get();
            
        return response()->json([
            'total' => $dispositivos->count(),
            'dispositivos' => $dispositivos
        ]);
    }

    public function estadisticas()
    {
        if (!request()->ajax()) return redirect('/');

        $sede = \Auth::user()->idsede;
        
        // Total de dispositivos
        $totalDispositivos = Dispositivo::where('idsede', $sede)->count();
        
        // Dispositivos con mantenimiento próximo (próximos 7 días)
        $hoy = now();
        $sieteDiasDespues = $hoy->copy()->addDays(7);
        $dispositivosConMantenimientoProximo = Dispositivo::where('idsede', $sede)
            ->whereNotNull('fecha_mantenimiento_proximo')
            ->where('fecha_mantenimiento_proximo', '<=', $sieteDiasDespues)
            ->where('estado', 1)
            ->count();
        
        // Dispositivos activos
        $dispositivosActivos = Dispositivo::where('idsede', $sede)
            ->where('estado', 1)
            ->count();
        
        // Dispositivos inactivos
        $dispositivosInactivos = Dispositivo::where('idsede', $sede)
            ->where('estado', 0)
            ->count();

        return response()->json([
            'total_dispositivos' => $totalDispositivos,           
            'dispositivos_con_mantenimiento_proximo' => $dispositivosConMantenimientoProximo,
            'dispositivos_activos' => $dispositivosActivos,
            'dispositivos_inactivos' => $dispositivosInactivos
        ]);
    }

    public function todosLosCodigos()
    {
        if (!request()->ajax()) return redirect('/');
        
        $sede = \Auth::user()->idsede;
        
        $codigos = Dispositivo::where('idsede', $sede)
            ->where('estado', 1)
            ->whereNotNull('codigo')
            ->pluck('codigo')
            ->toArray();
            
        return response()->json(['codigos' => $codigos]);
    }
}


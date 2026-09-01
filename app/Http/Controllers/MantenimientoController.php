<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mantenimiento;
use App\DetalleVenta;
use App\User;
use App\Dispositivo;
use App\Notifications\NotifyAdmin;
use Illuminate\Support\Facades\Auth;
 
class MantenimientoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
 
        $buscar = $request->buscar;
        $criterio = $request->criterio;
        $condicion = $request->condicion;
        $sede = \Auth::user()->idsede;
        
       $query = Mantenimiento::join('dispositivos','mantenimientos.iddispositivo','=','dispositivos.id')
        ->join('personas as t','mantenimientos.idpersona','=','t.id') // técnico
        ->leftJoin('personas as p','mantenimientos.idusuario','=','p.id')   // asignado al momento del mantenimiento
        ->join('categorias','dispositivos.idcategoria','=','categorias.id')
        ->join('users as u', 'mantenimientos.idpersona', '=', 'u.id')
        ->select(
            'mantenimientos.id',
            'mantenimientos.tipo_mantenimiento',
            'mantenimientos.fecha_mantenimiento',
            DB::raw("COALESCE(p.nombre, 'No asignado') as asignado"), // de dispositivo
            'mantenimientos.fecha_mantenimiento_proximo',
            'mantenimientos.estado',
            'mantenimientos.estado_final',
            'dispositivos.codigo',
            'dispositivos.marca',
            'dispositivos.modelo',
            'categorias.nombre as categoria',
            't.nombre as tecnico', // de mantenimiento
            'u.idsede as sede'
        )
        ->where('u.idsede', '=', $sede);

        if ($buscar != '') {
            $query->where(function($q) use ($buscar) {
                $q->where('dispositivos.codigo', 'like', '%'. $buscar . '%')
                  ->orWhere('dispositivos.marca', 'like', '%'. $buscar . '%')
                  ->orWhere('dispositivos.modelo', 'like', '%'. $buscar . '%')
                  ->orWhere('categorias.nombre', 'like', '%'. $buscar . '%')
                  ->orWhere('t.nombre', 'like', '%'. $buscar . '%')
                  ->orWhere('p.nombre', 'like', '%'. $buscar . '%');

                if (stripos('No asignado', $buscar) !== false || stripos($buscar, 'No asignado') !== false) {
                    $q->orWhereNull('mantenimientos.idusuario');
                }
            });
        }

        if ($condicion != '') {
            $query->where('mantenimientos.tipo_mantenimiento', $condicion);
        }

        $mantenimientos = $query->orderBy('mantenimientos.fecha_mantenimiento', 'desc')->paginate(10);
         
        return [
            'pagination' => [
                'total' => $mantenimientos->total(),
                'current_page' => $mantenimientos->currentPage(),
                'per_page' => $mantenimientos->perPage(),
                'last_page' => $mantenimientos->lastPage(),
                'from' => $mantenimientos->firstItem(),
                'to' => $mantenimientos->lastItem(),
            ],
            'mantenimientos' => $mantenimientos
        ];
    }

    public function store(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        try {
            DB::beginTransaction();
            
            $mytime = Carbon::now('America/La_Paz');
            
            $mantenimiento = new Mantenimiento();
            $mantenimiento->iddispositivo = $request->iddispositivo;
            $mantenimiento->idpersona = Auth::user()->persona->id;
            $mantenimiento->idusuario = $request->idusuario;
            $mantenimiento->tipo_mantenimiento = $request->tipo_mantenimiento;
            $mantenimiento->estado_inicial = $request->estado_inicial;
            $mantenimiento->mantenimiento_preventivo = $request->mantenimiento_preventivo;
            $mantenimiento->mantenimiento_correctivo = $request->mantenimiento_correctivo;
            $mantenimiento->observaciones_tecnicas = $request->observaciones_tecnicas;
            $mantenimiento->recomendaciones = $request->recomendaciones;
            $mantenimiento->estado_final = $request->estado_final;
            $mantenimiento->fecha_mantenimiento = $mytime->toDateTimeString();   
            $mantenimiento->fecha_mantenimiento_proximo = $request->fecha_mantenimiento_proximo ?: null;      
            $mantenimiento->estado = '1';
            $mantenimiento->repuestos = $request->repuestos;
            $mantenimiento->save();

            
            $dispositivo = Dispositivo::findOrFail($request->iddispositivo);
            if ($request->fecha_mantenimiento_proximo) {
                $dispositivo->fecha_mantenimiento_proximo = $request->fecha_mantenimiento_proximo;
                $dispositivo->save();
            }

            DB::commit();
            return response()->json([
                'status' => 'success', 
                'message' => 'Mantenimiento registrado con éxito',
                'id' => $mantenimiento->id
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Error al registrar el mantenimiento: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
 
        try{
            DB::beginTransaction();
 
            $mantenimiento = Mantenimiento::findOrFail($request->id);
            $mantenimiento->tipo_mantenimiento = $request->tipo_mantenimiento;
            $mantenimiento->estado_inicial = $request->estado_inicial;
            $mantenimiento->mantenimiento_preventivo = $request->mantenimiento_preventivo;
            $mantenimiento->mantenimiento_correctivo = $request->mantenimiento_correctivo;
            $mantenimiento->observaciones_tecnicas = $request->observaciones_tecnicas;
            $mantenimiento->recomendaciones = $request->recomendaciones;
            $mantenimiento->estado_final = $request->estado_final;
            $mantenimiento->save();
 
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function actualizarFecha(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $request->validate([
            'id' => 'required',
            'fecha_mantenimiento' => 'required|date',
        ]);

        $mantenimiento = Mantenimiento::findOrFail($request->id);
        $horaActual = $mantenimiento->fecha_mantenimiento
            ? Carbon::parse($mantenimiento->fecha_mantenimiento)->format('H:i:s')
            : Carbon::now('America/La_Paz')->format('H:i:s');

        $mantenimiento->fecha_mantenimiento = Carbon::parse($request->fecha_mantenimiento)->format('Y-m-d') . ' ' . $horaActual;
        $mantenimiento->save();

        return response()->json(['status' => 'success']);
    }

    public function desactivar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $mantenimiento = Mantenimiento::findOrFail($request->id);
        $mantenimiento->estado = '0';
        $mantenimiento->save();
    }

    public function activar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $mantenimiento = Mantenimiento::findOrFail($request->id);
        $mantenimiento->estado = '1';
        $mantenimiento->save();
    }

    public function destroy(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        try {
            DB::beginTransaction();
            
            $mantenimiento = Mantenimiento::findOrFail($request->id);
            $mantenimiento->delete();
            
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Mantenimiento eliminado correctamente']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Error al eliminar el mantenimiento: ' . $e->getMessage()], 500);
        }
    }

    public function ver(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $id = $request->id;
        
        $mantenimiento = Mantenimiento::join('dispositivos', 'mantenimientos.iddispositivo', '=', 'dispositivos.id')
            ->join('personas as tecnicos', 'mantenimientos.idpersona', '=', 'tecnicos.id')
            ->leftJoin('personas as usuarios', 'mantenimientos.idusuario', '=', 'usuarios.id')
            ->join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->select(
                'mantenimientos.*',
                'mantenimientos.idusuario as idusuario_mantenimiento',
                'dispositivos.idpersona as idpersona_actual',
                'dispositivos.codigo',
                'dispositivos.marca',
                'dispositivos.modelo',
                'dispositivos.serial',
                'dispositivos.color',
                'categorias.nombre as categoria',
                'tecnicos.nombre as tecnico',
                'usuarios.nombre as usuario',
                'usuarios.ceco as area'
            )
            ->where('mantenimientos.id', '=', $id)
            ->first();
            
        return ['mantenimiento' => $mantenimiento];
    }

    public function pdf(Request $request)
    {
        $buscar = $request->buscar;
        $condicion = $request->condicion;
        $sede = \Auth::user()->idsede;
        
      $query = Mantenimiento::join('dispositivos','mantenimientos.iddispositivo','=','dispositivos.id')
        ->join('personas as t','mantenimientos.idpersona','=','t.id') // técnico
        ->leftJoin('personas as p','mantenimientos.idusuario','=','p.id')   // asignado al momento del mantenimiento
        ->join('categorias','dispositivos.idcategoria','=','categorias.id')
        ->join('users as u', 'mantenimientos.idpersona', '=', 'u.id')
        ->select(
            'mantenimientos.id',
            'mantenimientos.tipo_mantenimiento',
            'mantenimientos.fecha_mantenimiento',
            DB::raw("COALESCE(p.nombre, 'No asignado') as asignado"), // de dispositivo
            'mantenimientos.fecha_mantenimiento_proximo',
            'mantenimientos.estado',
            'mantenimientos.estado_final',
            'dispositivos.codigo',
            'dispositivos.marca',
            'dispositivos.modelo',
            'categorias.nombre as categoria',
            't.nombre as tecnico', // de mantenimiento
            'u.idsede as sede'
        )
        ->where('u.idsede', '=', $sede);

        if ($buscar != '') {
            $query->where(function($q) use ($buscar) {
                $q->where('dispositivos.codigo', 'like', '%'. $buscar . '%')
                  ->orWhere('dispositivos.marca', 'like', '%'. $buscar . '%')
                  ->orWhere('dispositivos.modelo', 'like', '%'. $buscar . '%')
                  ->orWhere('categorias.nombre', 'like', '%'. $buscar . '%')
                  ->orWhere('t.nombre', 'like', '%'. $buscar . '%')
                  ->orWhere('p.nombre', 'like', '%'. $buscar . '%');

                if (stripos('No asignado', $buscar) !== false || stripos($buscar, 'No asignado') !== false) {
                    $q->orWhereNull('mantenimientos.idusuario');
                }
            });
        }

        if ($condicion != '') {
            $query->where('mantenimientos.tipo_mantenimiento', $condicion);
        }

        $mantenimientos = $query->orderBy('mantenimientos.fecha_mantenimiento', 'asc')
            ->get();

        $pdf = \PDF::loadView('pdf.mantenimientos', ['mantenimientos' => $mantenimientos]);
        return $pdf->stream('Mantenimientos.pdf');
    }

    public function pdfMantenimiento(Request $request)
    {
        $mantenimientos = DB::table('mantenimientos AS mant')
            ->select('mant.id',
                    DB::raw('CASE
                        WHEN disp.id IS NOT NULL THEN cat_dispositivo.nombre
                        WHEN acc.id IS NOT NULL THEN cat_accesorio.nombre
                        ELSE "Categoría Desconocida"
                    END AS nombre_categoria'),
                    DB::raw('CASE
                        WHEN disp.id IS NOT NULL THEN disp.codigo
                        WHEN acc.id IS NOT NULL THEN acc.codigo
                        ELSE "Código Desconocido"
                    END AS codigo_dispositivo_accesorio'),
                    'per.nombre AS nombre_persona',
                    'mant.detalles','mant.created_at as fecha')
            ->leftJoin('personas AS per', 'mant.idpersona', '=', 'per.id')
            ->leftJoin('dispositivos AS disp', 'mant.iddispositivo', '=', 'disp.id')
            ->leftJoin('categorias AS cat_dispositivo', 'disp.idcategoria', '=', 'cat_dispositivo.id')
            ->leftJoin('accesorios AS acc', 'mant.idaccesorio', '=', 'acc.id')
            ->leftJoin('categorias AS cat_accesorio', 'acc.idcategoria', '=', 'cat_accesorio.id')
            ->orderBy('mant.id', 'DESC')
            ->first(); // Obtiene el primer registro que será el último creado
    
        if ($mantenimientos) {
            $pdf = \PDF::loadView('pdf.mantenimiento', ['mantenimientos' => $mantenimientos]);
            return $pdf->stream('Mantenimiento.pdf');
        } else {
            // Manejo de errores si no se encuentra ningún registro
            return response()->json(['error' => 'No se encontraron registros de mantenimiento'], 404);
        }
    }

    public function boletaConformidadPdf($id)
    {
        $mantenimiento = Mantenimiento::join('dispositivos', 'mantenimientos.iddispositivo', '=', 'dispositivos.id')
            ->join('personas as tecnicos', 'mantenimientos.idpersona', '=', 'tecnicos.id')
            ->leftJoin('personas as usuarios', 'mantenimientos.idusuario', '=', 'usuarios.id')
            ->join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->select(
                'mantenimientos.*',
                'mantenimientos.idusuario as idusuario_mantenimiento',
                'dispositivos.idpersona as idpersona_actual',
                'dispositivos.codigo',
                'dispositivos.marca',
                'dispositivos.modelo',
                'dispositivos.serial',
                'dispositivos.color',
                'categorias.nombre as categoria',
                'tecnicos.nombre as tecnico',
                'usuarios.nombre as usuario',
                'usuarios.ceco as area'
            )
            ->where('mantenimientos.id', '=', $id)
            ->first();

        $pdf = \PDF::loadView('pdf.boleta_conformidad', compact('mantenimiento'));
        return $pdf->stream('BoletaConformidad-'.$id.'.pdf');
    }

    public function estadisticas()
    {
        if (!request()->ajax()) return redirect('/');

        $sede = \Auth::user()->idsede;
        
        $baseQuery = Mantenimiento::join('dispositivos','mantenimientos.iddispositivo','=','dispositivos.id')
            ->leftJoin('personas as p','mantenimientos.idusuario','=','p.id')
            ->join('categorias','dispositivos.idcategoria','=','categorias.id')
            ->join('users as u', 'mantenimientos.idpersona', '=', 'u.id')
            ->where('u.idsede', $sede);
        
        // Estadísticas generales usando la misma base que la tabla.
        $totalMantenimientos = (clone $baseQuery)->count();
        
        $mantenimientosPreventivos = (clone $baseQuery)
            ->where('mantenimientos.tipo_mantenimiento', 'Preventivo')
            ->count();
        
        $mantenimientosCorrectivos = (clone $baseQuery)
            ->where('mantenimientos.tipo_mantenimiento', 'Correctivo')
            ->count();
        
        $mantenimientosMixtos = (clone $baseQuery)
            ->where('mantenimientos.tipo_mantenimiento', 'Preventivo y Correctivo')
            ->count();

        // Datos para el gráfico de líneas (últimos 12 meses)
        $chartData = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mes = $fecha->format('M Y');
            
            $preventivos = (clone $baseQuery)
                ->where('mantenimientos.tipo_mantenimiento', 'Preventivo')
                ->whereYear('mantenimientos.fecha_mantenimiento', $fecha->year)
                ->whereMonth('mantenimientos.fecha_mantenimiento', $fecha->month)
                ->count();
            
            $correctivos = (clone $baseQuery)
                ->where('mantenimientos.tipo_mantenimiento', 'Correctivo')
                ->whereYear('mantenimientos.fecha_mantenimiento', $fecha->year)
                ->whereMonth('mantenimientos.fecha_mantenimiento', $fecha->month)
                ->count();

            $mixtos = (clone $baseQuery)
                ->where('mantenimientos.tipo_mantenimiento', 'Preventivo y Correctivo')
                ->whereYear('mantenimientos.fecha_mantenimiento', $fecha->year)
                ->whereMonth('mantenimientos.fecha_mantenimiento', $fecha->month)
                ->count();

            $chartData[] = [
                'mes' => $mes,
                'preventivos' => $preventivos,
                'correctivos' => $correctivos,
                'mixtos' => $mixtos
            ];
        }

        return response()->json([
            'estadisticas' => [
                'total_mantenimientos' => $totalMantenimientos,
                'mantenimientos_preventivos' => $mantenimientosPreventivos,
                'mantenimientos_correctivos' => $mantenimientosCorrectivos,
                'mantenimientos_mixtos' => $mantenimientosMixtos
            ],
            'chartData' => $chartData
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Dispositivo;
use App\Accesorio;
use App\Persona;

class BoletaActivosController extends Controller
{
    public function index()
    {
        return view('boleta-activos.index');
    }

    public function listar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        $sede = (int) \Auth::user()->idsede;

        // Obtener dispositivos asignados
        $dispositivos = Dispositivo::leftJoin('personas', 'dispositivos.idpersona', '=', 'personas.id')
            ->leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->leftJoin('sedes', 'dispositivos.idsede', '=', 'sedes.id')
            ->where('dispositivos.idsede', '=', $sede)
            ->where('dispositivos.estado', '=', 1)
            ->where('dispositivos.condicion', '=', 1) // Solo asignados
            ->where(function ($query) use ($buscar, $criterio) {
                if ($buscar != '') {
                    switch ($criterio) {
                        case 'nombre':
                            $query->where('personas.nombre', 'LIKE', "%$buscar%");
                            break;
                        case 'codigo':
                            $query->where('dispositivos.codigo', 'LIKE', "%$buscar%");
                            break;
                        case 'categoria':
                            $query->where('categorias.nombre', 'LIKE', "%$buscar%");
                            break;
                        case 'fecha':
                            $query->where('dispositivos.fecha_asignacion', 'LIKE', "%$buscar%");
                            break;
                    }
                }
            })
            ->select(
                'dispositivos.id',
                'dispositivos.codigo',
                'dispositivos.marca',
                'dispositivos.modelo',
                'dispositivos.serial',
                'dispositivos.fecha_asignacion',
                'dispositivos.estado',
                'personas.nombre as nombre_usuario',
                'personas.cargo',
                'personas.ceco',
                'categorias.nombre as categoria',
                DB::raw("'dispositivo' as tipo"),
                DB::raw("CONCAT(dispositivos.marca, ' ', dispositivos.modelo) as marca_modelo")
            )
            ->orderBy('personas.nombre', 'asc');

        // Obtener accesorios asignados
        $accesorios = Accesorio::leftJoin('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->leftJoin('sedes', 'accesorios.idsede', '=', 'sedes.id')
            ->where('accesorios.idsede', '=', $sede)
            ->where('accesorios.condicion', '=', 1) // Solo asignados
            ->where(function ($query) use ($buscar, $criterio) {
                if ($buscar != '') {
                    switch ($criterio) {
                        case 'nombre':
                            $query->where('personas.nombre', 'LIKE', "%$buscar%");
                            break;
                        case 'codigo':
                            $query->where('accesorios.codigo', 'LIKE', "%$buscar%");
                            break;
                        case 'categoria':
                            $query->where('categorias.nombre', 'LIKE', "%$buscar%");
                            break;
                        case 'fecha':
                            $query->where('accesorios.fecha_asignacion', 'LIKE', "%$buscar%");
                            break;
                    }
                }
            })
            ->select(
                'accesorios.id',
                'accesorios.codigo',
                'accesorios.nombre',
                'accesorios.descripcion',
                'accesorios.fecha_asignacion',
                DB::raw("1 as estado"),
                'personas.nombre as nombre_usuario',
                'personas.cargo',
                'personas.ceco',
                'categorias.nombre as categoria',
                DB::raw("'accesorio' as tipo"),
                DB::raw("accesorios.nombre as marca_modelo")
            )
            ->orderBy('personas.nombre', 'asc');

        // Combinar y paginar resultados
        $activos = $dispositivos->union($accesorios)
            ->orderBy('nombre_usuario', 'asc')
            ->paginate(10);

        return [
            'pagination' => [
                'total' => $activos->total(),
                'current_page' => $activos->currentPage(),
                'per_page' => $activos->perPage(),
                'last_page' => $activos->lastPage(),
                'from' => $activos->firstItem(),
                'to' => $activos->lastItem(),
            ],
            'activos' => $activos
        ];
    }

    public function generarPdf(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $activos = $request->activos;
        $fecha_generacion = $request->fecha_generacion;
        $total_activos = $request->total_activos;

        // Agrupar activos por usuario
        $activosPorUsuario = [];
        foreach ($activos as $activo) {
            $usuario = $activo['nombre_usuario'];
            if (!isset($activosPorUsuario[$usuario])) {
                $activosPorUsuario[$usuario] = [
                    'nombre' => $usuario,
                    'cargo' => $activo['cargo'] ?? 'N/A',
                    'ceco' => $activo['ceco'] ?? 'N/A',
                    'dispositivos' => [],
                    'accesorios' => []
                ];
            }

            if ($activo['tipo'] === 'dispositivo') {
                $activosPorUsuario[$usuario]['dispositivos'][] = $activo;
            } else {
                $activosPorUsuario[$usuario]['accesorios'][] = $activo;
            }
        }

        $pdf = PDF::loadView('pdf.boleta-activos', [
            'activosPorUsuario' => $activosPorUsuario,
            'fecha_generacion' => $fecha_generacion,
            'total_activos' => $total_activos
        ]);

        return $pdf->stream('Boleta_Activos_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    public function verificarDispositivosSinAsignar()
    {
        $sede = \Auth::user()->idsede;
        
        $dispositivosSinAsignar = Dispositivo::where('idsede', $sede)
            ->where('estado', 1)
            ->where('condicion', 0)
            ->count();

        $accesoriosSinAsignar = Accesorio::where('idsede', $sede)
            ->where('condicion', 0)
            ->count();

        return response()->json([
            'dispositivos_sin_asignar' => $dispositivosSinAsignar,
            'accesorios_sin_asignar' => $accesoriosSinAsignar,
            'total_sin_asignar' => $dispositivosSinAsignar + $accesoriosSinAsignar
        ]);
    }

    public function obtenerEstadisticas()
    {
        $sede = \Auth::user()->idsede;
        
        // Total de dispositivos
        $totalDispositivos = Dispositivo::where('idsede', $sede)
            ->where('estado', 1)
            ->count();
        
        // Dispositivos asignados
        $dispositivosAsignados = Dispositivo::where('idsede', $sede)
            ->where('estado', 1)
            ->where('condicion', 1)
            ->count();
        
        // Total de accesorios
        $totalAccesorios = Accesorio::where('idsede', $sede)->count();
        
        // Accesorios asignados
        $accesoriosAsignados = Accesorio::where('idsede', $sede)
            ->where('condicion', 1)
            ->count();
        
        // Usuarios con activos asignados
        $usuariosConActivos = DB::table('personas')
            ->whereExists(function ($query) use ($sede) {
                $query->select(DB::raw(1))
                    ->from('dispositivos')
                    ->whereColumn('dispositivos.idpersona', 'personas.id')
                    ->where('dispositivos.idsede', $sede)
                    ->where('dispositivos.estado', 1)
                    ->where('dispositivos.condicion', 1);
            })
            ->orWhereExists(function ($query) use ($sede) {
                $query->select(DB::raw(1))
                    ->from('accesorios')
                    ->whereColumn('accesorios.idpersona', 'personas.id')
                    ->where('accesorios.idsede', $sede)
                    ->where('accesorios.condicion', 1);
            })
            ->count();

        return response()->json([
            'total_dispositivos' => $totalDispositivos,
            'dispositivos_asignados' => $dispositivosAsignados,
            'dispositivos_sin_asignar' => $totalDispositivos - $dispositivosAsignados,
            'total_accesorios' => $totalAccesorios,
            'accesorios_asignados' => $accesoriosAsignados,
            'accesorios_sin_asignar' => $totalAccesorios - $accesoriosAsignados,
            'usuarios_con_activos' => $usuariosConActivos,
            'porcentaje_asignacion' => $totalDispositivos > 0 ? round(($dispositivosAsignados / $totalDispositivos) * 100, 2) : 0
        ]);
    }

    public function listarUsuarios(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        $sede = (int) \Auth::user()->idsede;

        // Usuarios con dispositivos o accesorios asignados en la sede
        $usuarios = Persona::query()
            ->where(function ($query) use ($sede) {
                $query->whereExists(function ($q) use ($sede) {
                    $q->select(DB::raw(1))
                        ->from('dispositivos')
                        ->whereColumn('dispositivos.idpersona', 'personas.id')
                        ->where('dispositivos.idsede', $sede)
                        ->where('dispositivos.estado', 1)
                        ->where('dispositivos.condicion', 1);
                })
                ->orWhereExists(function ($q) use ($sede) {
                    $q->select(DB::raw(1))
                        ->from('accesorios')
                        ->whereColumn('accesorios.idpersona', 'personas.id')
                        ->where('accesorios.idsede', $sede)
                        ->where('accesorios.condicion', 1);
                });
            })
            ->where(function ($query) use ($buscar, $criterio) {
                if ($buscar != '') {
                    switch ($criterio) {
                        case 'nombre':
                            $query->where('personas.nombre', 'LIKE', "%$buscar%");
                            break;
                        case 'cargo':
                            $query->where('personas.cargo', 'LIKE', "%$buscar%");
                            break;
                        case 'area':
                        case 'ceco':
                            $query->where('personas.ceco', 'LIKE', "%$buscar%");
                            break;
                    }
                }
            })
            ->select(
                'personas.id',
                'personas.nombre as nombre_completo',
                'personas.cargo',
                'personas.ceco',
                DB::raw("(SELECT COUNT(*) FROM dispositivos WHERE dispositivos.idpersona = personas.id AND dispositivos.idsede = {$sede} AND dispositivos.estado = 1 AND dispositivos.condicion = 1) as cantidad_dispositivos"),
                DB::raw("(SELECT COUNT(*) FROM accesorios WHERE accesorios.idpersona = personas.id AND accesorios.idsede = {$sede} AND accesorios.condicion = 1) as cantidad_accesorios")
            )
            ->orderBy('personas.nombre', 'asc')
            ->paginate(10);

        return [
            'pagination' => [
                'total' => $usuarios->total(),
                'current_page' => $usuarios->currentPage(),
                'per_page' => $usuarios->perPage(),
                'last_page' => $usuarios->lastPage(),
                'from' => $usuarios->firstItem(),
                'to' => $usuarios->lastItem(),
            ],
            'usuarios' => $usuarios
        ];
    }

    public function dispositivosYAccesorios($userId)
    {
        if (!request()->ajax()) return redirect('/');

        $sede = \Auth::user()->idsede;

        // Usuario con al menos un activo asignado en la sede
        $usuario = Persona::where('personas.id', $userId)
            ->where(function ($query) use ($sede) {
                $query->whereExists(function ($q) use ($sede) {
                    $q->select(DB::raw(1))
                        ->from('dispositivos')
                        ->whereColumn('dispositivos.idpersona', 'personas.id')
                        ->where('dispositivos.idsede', $sede)
                        ->where('dispositivos.estado', 1)
                        ->where('dispositivos.condicion', 1);
                })
                ->orWhereExists(function ($q) use ($sede) {
                    $q->select(DB::raw(1))
                        ->from('accesorios')
                        ->whereColumn('accesorios.idpersona', 'personas.id')
                        ->where('accesorios.idsede', $sede)
                        ->where('accesorios.condicion', 1);
                });
            })
            ->select('personas.*')
            ->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Obtener dispositivos del usuario
        $dispositivos = Dispositivo::leftJoin('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->where('dispositivos.idpersona', $userId)
            ->where('dispositivos.idsede', $sede)
            ->where('dispositivos.estado', 1)
            ->where('dispositivos.condicion', 1)
            ->select(
                'dispositivos.id',
                'dispositivos.codigo',
                'dispositivos.marca',
                'dispositivos.modelo',
                'dispositivos.serial',
                DB::raw('COALESCE(dispositivos.fecha_asignacion, DATE(dispositivos.created_at)) as fecha_asignacion'),
                'dispositivos.estado',
                'categorias.nombre as categoria',
                DB::raw("CONCAT(dispositivos.marca, ' ', dispositivos.modelo) as marca_modelo"),
                DB::raw("'{$usuario->nombre}' as nombre_usuario"),
                DB::raw("'{$usuario->cargo}' as cargo"),
                DB::raw("'{$usuario->ceco}' as ceco"),
                DB::raw("'dispositivo' as tipo")
            )
            ->orderBy('dispositivos.codigo', 'asc')
            ->get();

        // Obtener accesorios del usuario
        $accesorios = Accesorio::leftJoin('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->where('accesorios.idpersona', $userId)
            ->where('accesorios.idsede', $sede)
            ->where('accesorios.condicion', 1)
            ->select(
                'accesorios.id',
                'accesorios.codigo',
                'categorias.nombre as categoria',
                'accesorios.descripcion',
                DB::raw('COALESCE(accesorios.fecha_asignacion, DATE(accesorios.created_at)) as fecha_asignacion'),
                DB::raw("1 as estado"),
                DB::raw("categorias.nombre as marca_modelo"),
                DB::raw("'{$usuario->nombre}' as nombre_usuario"),
                DB::raw("'{$usuario->cargo}' as cargo"),
                DB::raw("'{$usuario->ceco}' as ceco"),
                DB::raw("'accesorio' as tipo")
            )
            ->orderBy('accesorios.codigo', 'asc')
            ->get();

        return response()->json([
            'dispositivos' => $dispositivos,
            'accesorios' => $accesorios
        ]);
    }
}
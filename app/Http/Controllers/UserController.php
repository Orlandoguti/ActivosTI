<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;
use App\User;
use App\Persona;
use App\Sede;
use App\Interno;
use App\Dispositivo;
use App\Herramienta;
use App\Mantenimiento;
use App\Accesorio;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        $sede = \Auth::user()->idsede;
        
        $query = User::join('personas','users.id','=','personas.id')
            ->join('roles','users.idrol','=','roles.id')
            ->join('sedes','users.idsede','=','sedes.id')
            ->select('personas.id','roles.nombre as nroles','sedes.nombre as nsede','personas.nombre','personas.num_documento','users.email','personas.fecha_ingreso','personas.cargo','personas.ceco','personas.jerarquia','personas.celular','personas.interno','users.condicion','users.idrol','users.imagen');

        // Solo filtrar por sede si el usuario tiene una sede asignada
        if ($sede) {
            $query->where('users.idsede', '=', $sede);
        }

        if ($buscar != '') {
            $query->where('personas.'.$criterio, 'like', '%'. $buscar . '%');
        }

        $personas = $query->orderBy('personas.id', 'asc')->paginate(10);
        
        return [
            'pagination' => [
                'total'        => $personas->total(),
                'current_page' => $personas->currentPage(),
                'per_page'     => $personas->perPage(),
                'last_page'    => $personas->lastPage(),
                'from'         => $personas->firstItem(),
                'to'           => $personas->lastItem(),
            ],
            'personas' => $personas
        ];
    }
    public function store(Request $request)
    {
        $sede = \Auth::user()->idsede;
        if (!$request->ajax()) return redirect('/');

        try{
            DB::beginTransaction();

            $persona = new Persona();
            $persona->nombre = $request->nombre;
            $persona->cargo = $request->cargo;
            $persona->interno = $request->interno;
            $persona->ceco = $request->ceco;            
            $persona->jerarquia = $request->jerarquia;
            $persona->num_documento = $request->num_documento;
            $persona->fecha_ingreso = now()->format('Y-m-d'); 
            $persona->celular = $request->celular;
            $persona->save();

            $user = new User();
            $user->id = $persona->id;
            $user->idrol = $request->idrol;                       
            $user->email = $request->email;
            $user->idsede = $sede;
            $fileData = $request->file('imagen');
            if ($request->hasFile('imagen')) {
                $fileName = time() . "_" . $fileData->getClientOriginalName();
                
                // Ruta en el sistema de archivos dentro del hosting
                $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/usuarios/';
            
                // Mueve la imagen a la carpeta correcta
                $fileData->move($filePath, $fileName);
            
                // Guarda solo el nombre del archivo en la base de datos
                $user->imagen = $fileName;
            }
            $user->condicion = '1';            
            $user->save();

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function update(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        try{
            DB::beginTransaction();

            $user = User::findOrFail($request->id);
            $persona = Persona::findOrFail($user->id);
            $persona->nombre = $request->nombre;
            $persona->cargo = $request->cargo;
            $persona->interno = $request->interno;
            $persona->ceco = $request->ceco;            
            $persona->jerarquia = $request->jerarquia;
            $persona->num_documento = $request->num_documento;
            $persona->celular = $request->celular;
            $persona->save();

            


            $user->idrol = $request->idrol;                       
            $user->email = $request->email;
            $fileData = $request->file('imagen');
            if ($request->hasFile('imagen')) {
                $fileName = time() . "_" . $fileData->getClientOriginalName();
                
                // Ruta en el sistema de archivos dentro del hosting
                $filePath = $_SERVER['DOCUMENT_ROOT'] . '/imagenes/usuarios/';
            
                // Mueve la imagen a la carpeta correcta
                $fileData->move($filePath, $fileName);
            
                // Guarda solo el nombre del archivo en la base de datos
                $user->imagen = $fileName;
            }
            $user->condicion = '1';            
            $user->save();

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function desactivar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $user = User::findOrFail($request->id);
        $user->condicion = '0';
        $user->save();
    }

    public function activar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $user = User::findOrFail($request->id);
        $user->condicion = '1';
        $user->save();
    }

    public function selectPersona(Request $request)
    {
        
        $sede = \Auth::user()->idsede;

        $personas = Persona::select('personas.id','personas.nombre')
        ->join('users', 'users.id', '=', 'personas.id')
        ->where('users.idsede', '=', $sede)
        ->where('users.condicion', '=', 1)
        ->orderBy('personas.nombre', 'asc')->get();

        return ['personas' => $personas];
    } 

  

public function indexcontacto(Request $request)
{
    if (!$request->ajax()) return redirect('/');

    $buscar = $request->buscar;
    $sede = \Auth::user()->idsede;

    $personas = Persona::select('personas.id', 'personas.ceco AS area', 'personas.cargo', 'personas.nombre', 'personas.interno', 'users.email', 'users.idsede', 'personas.celular')
    ->join('users', 'users.id', '=', 'personas.id')
    ->where('users.idsede', '=', $sede)
    ->where(function($query) use ($buscar) {
        $query->where('personas.nombre', 'LIKE', '%'.$buscar.'%')
              ->orWhere('personas.cargo', 'LIKE', '%'.$buscar.'%')
              ->orWhere('personas.ceco', 'LIKE', '%'.$buscar.'%')
              ->orWhere('personas.interno', 'LIKE', '%'.$buscar.'%')
              ->orWhere('users.email', 'LIKE', '%'.$buscar.'%')
              ->orWhere('personas.celular', 'LIKE', '%'.$buscar.'%');
    })    
    ->where('users.condicion', '=', 1)
    ->orderBy('personas.id', 'asc')
    ->paginate(10);
 
    
    return [
        'pagination' => [
            'total'        => $personas->total(),
            'current_page' => $personas->currentPage(),
            'per_page'     => $personas->perPage(),
            'last_page'    => $personas->lastPage(),
            'from'         => $personas->firstItem(),
            'to'           => $personas->lastItem(),
        ],
        'personas' => $personas
    ];
    }
    
    public function saveExcelUsers(Request $request)
    {
        $path = $request->file('select_users_file')->getRealPath();
        Excel::import(new UsersImport,$path);
    }

    public function detalles(Request $request, $id)
    {
        if (!$request->ajax()) return redirect('/');

        $dispositivos = Dispositivo::join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->join('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->where('dispositivos.idpersona', $id)
            ->select('dispositivos.*', 'categorias.nombre as categoria', 'estados.nombre as estado')
            ->get();

        $mantenimientos = Mantenimiento::join('dispositivos', 'mantenimientos.iddispositivo', '=', 'dispositivos.id')
        ->join('personas as tecnicos', 'mantenimientos.idpersona', '=', 'tecnicos.id')
        ->leftJoin('personas as usuarios', 'dispositivos.idpersona', '=', 'usuarios.id')
        ->join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
        ->select(
            'mantenimientos.*',
            'dispositivos.idpersona',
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
        ->where('mantenimientos.idusuario', $id)
        ->get();

        $herramientas = Herramienta::join('personas', 'herramientas.idpersona', '=', 'personas.id')
        ->join('sistemas', 'herramientas.idsistema', '=', 'sistemas.id')
        ->where('herramientas.idpersona', $id)
        ->select('herramientas.*', 'personas.nombre as usuario', 'sistemas.nombre as sistema','sistemas.acceso_link as link')
        ->get();

        $accesorios = Accesorio::join('personas', 'accesorios.idpersona', '=', 'personas.id')
        ->join('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
        ->where('accesorios.idpersona', $id)
        ->select('accesorios.*', 'personas.nombre as usuario', 'categorias.nombre')
        ->get();       

        return [
            'dispositivos' => $dispositivos,
            'mantenimientos' => $mantenimientos,
            'herramientas' => $herramientas,
            'accesorios' => $accesorios
        ];
    }
}
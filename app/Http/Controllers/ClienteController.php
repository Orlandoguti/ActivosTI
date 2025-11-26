<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Persona;
use App\Dispositivo;
use App\Mantenimiento;
use App\Herramienta;
use App\Accesorio;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function index()
    {
        try {
            $usuario = Auth::user();
            if (!$usuario) {
                return response()->json(['error' => 'Usuario no autenticado'], 401);
            }

            $persona = Persona::join('users', 'personas.id', '=', 'users.id')
                ->join('roles', 'users.idrol', '=', 'roles.id')
                ->join('sedes', 'users.idsede', '=', 'sedes.id')
                ->select('personas.*', 'users.imagen', 'roles.nombre as nroles', 'sedes.nombre as nsede', 'users.email')
                ->where('personas.id', $usuario->id)
                ->first();

            if (!$persona) {
                return response()->json(['error' => 'No se encontró la información del usuario'], 404);
            }

            $dispositivos = Dispositivo::join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
                ->join('estados', 'dispositivos.idestado', '=', 'estados.id')
                ->where('dispositivos.idpersona', $usuario->id)
                ->select('dispositivos.*', 'categorias.nombre as categoria', 'estados.nombre as estado')
                ->get();

            $mantenimientos = Mantenimiento::join('dispositivos', 'mantenimientos.iddispositivo', '=', 'dispositivos.id')
                ->join('personas as tecnicos', 'mantenimientos.idpersona', '=', 'tecnicos.id')
                ->join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
                ->select(
                    'mantenimientos.*',
                    'dispositivos.codigo',
                    'dispositivos.marca',
                    'dispositivos.modelo',
                    'dispositivos.serial',
                    'dispositivos.color',
                    'categorias.nombre as categoria',
                    'tecnicos.nombre as tecnico'
                )
                ->where('mantenimientos.idusuario', $usuario->id)
                ->orderBy('mantenimientos.fecha_mantenimiento', 'desc')
                ->get();

            $herramientas = Herramienta::join('personas', 'herramientas.idpersona', '=', 'personas.id')
                ->join('sistemas', 'herramientas.idsistema', '=', 'sistemas.id')
                ->where('herramientas.idpersona', $usuario->id)
                ->select('herramientas.*', 'personas.nombre as usuario', 'sistemas.nombre as sistema', 'sistemas.acceso_link as link')
                ->get();

            $accesorios = Accesorio::join('personas', 'accesorios.idpersona', '=', 'personas.id')
                ->where('accesorios.idpersona', $usuario->id)
                ->select('accesorios.*', 'personas.nombre as usuario')
                ->get();

            return response()->json([
                'persona' => $persona,
                'dispositivos' => $dispositivos,
                'mantenimientos' => $mantenimientos,
                'herramientas' => $herramientas,
                'accesorios' => $accesorios
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener los datos: ' . $e->getMessage()], 500);
        }
    }

    public function getDispositivo($id)
    {
        $dispositivo = Dispositivo::join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->join('estados', 'dispositivos.idestado', '=', 'estados.id')
            ->select('dispositivos.*', 'categorias.nombre as categoria', 'estados.nombre as estado')
            ->findOrFail($id);

        return response()->json($dispositivo);
    }

    public function getMantenimiento($id)
    {
        $mantenimiento = Mantenimiento::join('dispositivos', 'mantenimientos.iddispositivo', '=', 'dispositivos.id')
            ->join('personas as tecnicos', 'mantenimientos.idpersona', '=', 'tecnicos.id')
            ->join('categorias', 'dispositivos.idcategoria', '=', 'categorias.id')
            ->select(
                'mantenimientos.*',
                'dispositivos.codigo',
                'dispositivos.marca',
                'dispositivos.modelo',
                'dispositivos.serial',
                'dispositivos.color',
                'categorias.nombre as categoria',
                'tecnicos.nombre as tecnico'
            )
            ->findOrFail($id);

        return response()->json($mantenimiento);
    }
}

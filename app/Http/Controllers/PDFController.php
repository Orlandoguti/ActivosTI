<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;
use App\Persona;
use App\Dispositivo;
use App\Herramienta;
use App\Accesorio;
use App\Mantenimiento;

class PDFController extends Controller
{
    public function generarPDFUsuario($id)
    {
        $persona = Persona::join('users', 'personas.id', '=', 'users.id')
            ->join('roles', 'users.idrol', '=', 'roles.id')
            ->join('sedes', 'users.idsede', '=', 'sedes.id')
            ->select('personas.*', 'users.imagen', 'roles.nombre as nroles', 'sedes.nombre as nsede','users.email')
            ->findOrFail($id);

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
            ->select('herramientas.*', 'personas.nombre as usuario', 'sistemas.nombre as sistema', 'sistemas.acceso_link as link')
            ->get();

        $accesorios = Accesorio::join('personas', 'accesorios.idpersona', '=', 'personas.id')
            ->join('categorias', 'accesorios.idcategoria', '=', 'categorias.id')
            ->where('accesorios.idpersona', $id)
            ->select('accesorios.*', 'personas.nombre as usuario', 'categorias.nombre')
            ->get();

        $usuario = [
            'persona' => $persona,
            'dispositivos' => $dispositivos,
            'mantenimientos' => $mantenimientos,
            'herramientas' => $herramientas,
            'accesorios' => $accesorios
        ];

        $pdf = PDF::loadView('pdf.usuario', ['usuario' => $usuario]);
        $pdf->setPaper('a4');
        
        return $pdf->stream('usuario_' . $id . '.pdf');
    }
} 
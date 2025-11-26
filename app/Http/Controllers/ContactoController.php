<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Persona;

 
class ContactoController extends Controller
{
    public function pdfContacto(Request $request)
    {

        $buscar = $request->buscar;
        $sede = \Auth::user()->idsede;
        $personas = Persona::select('personas.id', 'personas.ceco AS area', 'personas.cargo', 'personas.nombre', 'personas.interno', 'users.email', 'users.idsede', 'personas.celular')
        ->join('users', 'users.id', '=', 'personas.id')
        ->where('users.idsede', '=', $sede)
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
        ->orderBy('personas.id', 'asc')->get();

            $pdf = \PDF::loadView('pdf.contactos',['personas'=>$personas]);
            return $pdf->stream('Contactos.pdf');
    }
   
}
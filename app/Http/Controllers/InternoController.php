<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interno;

class InternoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $criterio = $request->criterio;
        
        if ($buscar==''){
            $internos = Interno::orderBy('id', 'desc')->paginate(3);
        }
        else{
            $internos = Interno::where($criterio, 'like', '%'. $buscar . '%')->orderBy('id', 'desc')->paginate(3);
        }
        

        return [
            'pagination' => [
                'total'        => $interno->total(),
                'current_page' => $interno->currentPage(),
                'per_page'     => $interno->perPage(),
                'last_page'    => $interno->lastPage(),
                'from'         => $interno->firstItem(),
                'to'           => $interno->lastItem(),
            ],
            'Interno' => $interno
        ];
    }
    public function selectInterno(Request $request)
    {
        $internos = Interno::select('id','num_interno','cod_interno')
        ->orderBy('num_interno', 'asc')->get();

        return ['internos' => $internos];
    } 
}

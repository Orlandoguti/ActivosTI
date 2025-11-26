<?php
namespace App\Http\Controllers;
namespace App\Exports;

use App\User;
use App\Materia;
use App\Registro;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReporteExport implements FromView, ShouldAutoSize
{
    protected $buscar,$criterio,$idusuario;

    function __construct($buscar,$criterio,$idusuario) {
        $this->buscar = $buscar;
        $this->criterio = $criterio;
        $this->idusuario = $idusuario;
 }
 public function view(): View
 {      
     return view('exports.reporteexcel', [
         'materias' => Registro::select(
             DB::raw('GROUP_CONCAT(DISTINCT carreras.nombre ORDER BY carreras.nombre) AS nombre_carrera'),
             'registros.carreras', 'materias.codigo', 'materias.materia', 'registros.docente',
             'registros.paralelo', 'programas.idambiente', 'ambientes.nombre AS nombre_ambiente',
             DB::raw('SUBSTRING_INDEX(materias.codigo, "-", 1) as codigo_prefijo'),
             DB::raw('SUBSTRING_INDEX(materias.codigo, "-", -1) as codigo_sufijo')
         )
         ->join('materias', 'materias.id', '=', 'registros.idmateria')
         ->join('programas', 'programas.idregistro', '=', 'registros.id')
         ->join('ambientes', 'ambientes.id', '=', 'programas.idambiente')
         ->join('carreras', function ($join) {
             $join->whereRaw('FIND_IN_SET(carreras.id, registros.carreras)');
         })
         ->whereRaw('FIND_IN_SET('.$this->idusuario.', registros.carreras) > 0')
         ->where(function ($query) {
             if (in_array($this->criterio, ['codigo', 'materia'])) {
                 $query->where('materias.'.$this->criterio, 'like', '%'.$this->buscar.'%');
             } else {
                 if (in_array($this->criterio, ['docente', 'paralelo'])) {
                     $query->where('registros.'.$this->criterio, 'like', '%'.$this->buscar.'%');
                 } else {
                     $query->where('ambientes.'.$this->criterio, 'like', '%'.$this->buscar.'%');
                 }
             }
         })
         ->groupBy('registros.carreras', 'materias.codigo', 'materias.materia',
             'registros.docente', 'registros.paralelo', 'programas.idambiente', 'ambientes.nombre')
         ->orderByRaw("CAST(SUBSTRING_INDEX(materias.codigo, '-', 1) AS UNSIGNED) ASC")
         ->orderByRaw("SUBSTRING_INDEX(materias.codigo, '-', -1) ASC")
         ->orderBy('registros.paralelo', 'ASC')
         ->get()  
     ]);
 }
 
}


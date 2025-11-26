<?php
namespace App\Http\Controllers;
namespace App\Exports;

use App\Ambiente;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AmbienteExport implements FromView, ShouldAutoSize
{
    

    function __construct() {
        
 }
 public function view(): View
 {  
    $ambientes = DB::table('ambientes AS a')
    ->select(
        'a.id',
        'a.nombre',
        'a.capacidad',
        'a.tipo',
        'a.accesorio',
        DB::raw('(COUNT(CASE WHEN programas.idperiodo <= 7 THEN programas.id END) / ((SELECT COUNT(DISTINCT dias.id) FROM dias) * (SELECT COUNT(DISTINCT periodos.id) FROM periodos WHERE id <= 7 AND id >= 1))) * 100 AS porcentaje_ocupacion1'),
        DB::raw('(COUNT(CASE WHEN programas.idperiodo >= 8 AND programas.idperiodo <= 14 THEN programas.id END) / ((SELECT COUNT(DISTINCT dias.id) FROM dias) * (SELECT COUNT(DISTINCT periodos.id) FROM periodos WHERE id >= 8 AND id <= 14))) * 100 AS porcentaje_ocupacion2'),
        DB::raw('(COUNT(CASE WHEN programas.idperiodo >= 15 AND programas.idperiodo <= 18 THEN programas.id END) / ((SELECT COUNT(DISTINCT dias.id) FROM dias) * (SELECT COUNT(DISTINCT periodos.id) FROM periodos WHERE id >= 15 AND id <= 18))) * 100 AS porcentaje_ocupacion3')
    )
    ->leftJoin('programas', 'a.id', '=', 'programas.idambiente')
    ->whereBetween('programas.idperiodo', [1, 18]) // Solo registros para el período 1 al 14
    ->leftJoin('periodos', 'programas.idperiodo', '=', 'periodos.id')
    ->leftJoin('dias', 'programas.iddia', '=', 'dias.id')
    ->groupBy('a.id', 'a.nombre','a.capacidad','a.capacidad','a.accesorio')
    ->orderBy('a.capacidad','DESC')
     ->get();

     return view('exports.ambienteexcel', [
        'ambientes' => $ambientes
    ]);
 }
 
}


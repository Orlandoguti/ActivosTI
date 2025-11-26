<?php
 
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Http\Request;
 
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {


            $mas_mantenimientos = DB::select('SELECT COUNT(ID),"MANTENIMIENTO" FROM MANTENIMIENTOS');
            $mas_prestamos = DB::select('SELECT COUNT(ID),"PRESTAMOS" FROM PRESTAMOS');

          
           

   
 
        return ['mas_mantenimientos' => $mas_mantenimientos,'mas_prestamos' => $mas_prestamos];      
 
    }
}
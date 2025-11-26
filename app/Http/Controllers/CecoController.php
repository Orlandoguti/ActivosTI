<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Area;

class CecoController extends Controller
{
    public function selectCeco()
    {
        $cecos = Area::select('ceco')->distinct()->orderBy('ceco', 'asc')->get();
        return ['cecos' => $cecos];
    }
} 
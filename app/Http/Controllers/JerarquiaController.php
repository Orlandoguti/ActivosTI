<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Persona;

class JerarquiaController extends Controller
{
    public function selectJerarquia()
    {
        $jerarquias = Persona::select('jerarquia')->distinct()->orderBy('jerarquia', 'asc')->get();
        return ['jerarquias' => $jerarquias];
    }
} 
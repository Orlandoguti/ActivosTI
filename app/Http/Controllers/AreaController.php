<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Area;

class AreaController extends Controller
{
    public function selectArea()
{
    $areas = Area::orderBy('ceco', 'asc')->get();
    return ['areas' => $areas];
}

}
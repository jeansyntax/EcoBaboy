<?php

namespace App\Http\Controllers;

use App\Models\SpaceStandard;

class SimulatorController extends Controller
{
    public function index()
    {
        return view('simulator', ['standards' => SpaceStandard::map()]);
    }
}

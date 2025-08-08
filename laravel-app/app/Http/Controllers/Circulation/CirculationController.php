<?php

namespace App\Http\Controllers\Circulation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CirculationController extends Controller
{
    public function index()
    {
        return view('circulation.index');
    }
}

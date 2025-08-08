<?php

namespace App\Http\Controllers\Opac;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OpacController extends Controller
{
    public function index()
    {
        return view('opac.index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    public function show($age , $interet)
    {
        return view("show", compact('age', 'interet'));
    }
}

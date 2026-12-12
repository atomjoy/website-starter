<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class HomeController  extends Controller
{
    public function index(Request $request) 
    {
        return Inertia::render('Welcome', []);
    }
}
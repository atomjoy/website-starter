<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController  extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('website/Welcome', []);
    }

    public function contact(Request $request)
    {
        return Inertia::render('website/Contact', []);
    }
}

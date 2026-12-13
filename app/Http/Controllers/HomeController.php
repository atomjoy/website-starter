<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController  extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('website/Welcome', [
            'payload' => [
                'title' => 'Home',
                'description' => 'Home page description',
            ]
        ]);
    }

    public function contact(Request $request)
    {
        return Inertia::render('website/Contact', [
            'payload' => [
                'title' => 'Home',
                'description' => 'Home page description',
            ]
        ]);
    }
}

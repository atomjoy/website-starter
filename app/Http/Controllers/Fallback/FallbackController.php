<?php

namespace App\Http\Controllers\Fallback;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class FallbackController extends Controller
{
    public function index(string $path): Response
    {
        $page = Page::getCachedPage($path);

        return Inertia::render('fallback/FallbackPage', [
            'page' => $page,
        ]);
    }
}

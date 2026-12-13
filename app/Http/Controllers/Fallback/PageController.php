<?php

namespace App\Http\Controllers\Fallback;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function index(string $path): Response
    {
        $page = Page::getCachedPage($path);
        $links = Page::shareMenuLinks(20);

        return Inertia::render('fallback/CustomPage', [
            'page' => $page,
            'links' => $links,
        ]);
    }
}

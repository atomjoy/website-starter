<?php

namespace App\Http\Controllers\Locale;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LocaleController extends Controller
{
    public function update(Request $request, string $locale)
    {
        if (strlen($locale) == 2) {
            app()->setLocale(strtolower($locale));
            session(['locale' => app()->getLocale()]);
        }

        Inertia::flash('locale', $locale);

        return back();
    }
}

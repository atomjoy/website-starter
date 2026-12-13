<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSeoRequest;
use App\Http\Resources\SeoResource;
use App\Models\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SeoController extends Controller
{
    public function index(Request $request): Response
    {
        $perPage = min(max((int) $request->input('per_page', 12), 1), 100);

        $search = $request->string('search')->trim()->toString();

        $seos = Seo::query()
            ->when($search, fn($q) => $q->where('url', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%"))
            ->orderBy('url')->paginate($perPage)->withQueryString();

        return Inertia::render('admin/seo/Index', [
            'payload' => SeoResource::collection($seos),
            'filters' => [
                'search' => $search ?? '',
                'per_page' => $perPage,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/seo/Form', [
            'seo' => null,
        ]);
    }

    public function store(SaveSeoRequest $request): RedirectResponse
    {
        Seo::create($request->validated());

        return redirect()->route('admin.seo.index');
    }

    public function edit(Seo $seo): Response
    {
        return Inertia::render('admin/seo/Form', [
            'seo' => $seo,
        ]);
    }

    public function update(SaveSeoRequest $request, Seo $seo): RedirectResponse
    {
        $seo->update($request->validated());

        return redirect()->route('admin.seo.index');
    }

    public function destroy(Seo $seo): RedirectResponse
    {
        $seo->delete();

        return back();
    }
}

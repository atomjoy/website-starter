<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Seo;
use App\Http\Resources\InertiaUserResource;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user() ? new InertiaUserResource($request->user()) : null,
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'flash' => [
                'error'   => fn() => $request->session()->get('error'),
                'success' => fn() => $request->session()->get('success'),
                'warning' => fn() => $request->session()->get('warning'),
            ],
            ...Page::shareMenuLinks(),
        ];
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin*')) {
            // Pobiera seo z db
            $seo = Seo::forRequest($request);

            // Udostępnia $seo w app.blade.php
            View::share('seo', $seo);

            // Udostępnia $page.props.seo w Vue
            Inertia::share('seo', [
                'title' => $seo?->title ?? __('Welcome'),
                'description' => $seo?->description ?? null,
            ]);
        } else {
            Inertia::share('seo', [
                'title' => __('Admin Panel'),
                'description' => null,
            ]);
        }

        return parent::handle($request, $next);
    }
}

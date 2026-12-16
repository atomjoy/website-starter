<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Actions\Settings\DeleteImage;
use App\Actions\Settings\UploadImage;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Http\Resources\PageResource;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class PageController extends Controller
{
    // Url filter params
    protected $filterUrlParams = ['status', 'date_to', 'date_from', 'page', 'per_page', 'search', 'sort_by', 'sort_dir'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $perPage = min(max((int) $request->input('per_page', 6), 1), 100);

        $query = Page::query()->searchFilters($request->all());
        $items = $query->paginate($perPage)->withQueryString();

        return Inertia::render('admin/pages/Index', [
            'payload' => PageResource::collection($items),
            'filters' => $request->only($this->filterUrlParams),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('admin/pages/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePageRequest $request, UploadImage $uploadImage): RedirectResponse
    {
        // Gate::authorize('create', Page::class);

        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['slug']);

        unset($validated['image']);

        $page = Page::create($validated);

        // $uploadImage->handle($page, 'page');

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been created.')
        ]);

        return redirect()->route('admin.pages.index')->with('success', __('Item has been created.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return Inertia::render('admin/pages/Show', [
            'payload' => $page
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page): Response
    {
        return Inertia::render('admin/pages/Edit', [
            'payload' => $page
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page, UploadImage $uploadImage): RedirectResponse
    {
        // Gate::authorize('update', $page);

        $validated = $request->validated();

        unset($validated['image']);

        $validated['slug'] = Str::slug($validated['slug']);

        $page->update($validated);

        // $uploadImage->handle($page, 'page');

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been updated.')
        ]);

        return redirect()->route('admin.pages.index')->with('success', __('Item has been updated.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page, DeleteImage $deleteImage): RedirectResponse
    {
        // Gate::authorize('delete', $page);
        // $deleteImage->handle($page, 'image');

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', __('Item has been deleted.'));
    }

    // End-point dla masowego usuwania
    public function bulkDelete(Request $request, DeleteImage $deleteImage)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:pages,id'
        ]);

        $ids = $request->input('ids');
        $items = Page::whereIn('id', $ids)->get();

        foreach ($items as $item) {
            // $deleteImage->handle($item, 'image');
            $item->delete();
        }

        return back()->with('success', __('Items successfully deleted.'));
    }
}

<?php

namespace App\Http\Controllers\Admin\Deals;

use App\Enums\DealStatus;
use App\Enums\Roles\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Http\Requests\Admin\StoreDealRequest;
use App\Http\Requests\Admin\UpdateDealRequest;
use App\Http\Resources\DealResource;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DealController extends Controller
{
    // Url filter params
    protected $filterUrlParams = ['status', 'date_to', 'date_from', 'page', 'per_page', 'search', 'sort_by', 'sort_dir'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $perPage = min(max((int) $request->input('per_page', 6), 1), 100);

        $query = Deal::query()->with(['trader:id,name', 'backupTrader:id,name'])
            ->searchFilters($request->all())
            ->filterWithTrashed()
            ->restrictForOwner();

        $items = $query->paginate($perPage)->withQueryString();

        // dd($items);

        return Inertia::render('admin/deals/Index', [
            'payload' => DealResource::collection($items),
            'filters' => $request->only($this->filterUrlParams),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $users = User::role([
            UserRole::TRADER,
            UserRole::ADMIN,
        ])->get();

        return Inertia::render('admin/deals/Create', [
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDealRequest $request): RedirectResponse
    {
        return redirect()->route('admin.deals.index')->with('error', __('Not allowed. Create from leads.'));

        Gate::authorize('create', Deal::class);

        $validated = $request->validated();

        $validated['status'] = 'pending';
        $validated['ip'] = $request->ip();
        $validated['user_id'] = $request->input('user_id') ?? Auth::id();

        $deal = Deal::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been created.')
        ]);

        return redirect()->route('admin.deals.index')->with('success', __('Item has been created.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Deal $deal)
    {
        $deal->load(['histories.user:id,name', 'lead', 'trader:id,name', 'backupTrader:id,name']);

        return Inertia::render('admin/deals/Show', [
            'payload' => $deal,
            'histories' => $deal->histories,
            'is_deleted' => $deal->trashed(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Deal $deal): Response
    {
        $deal->load(['trader:id,name', 'backupTrader:id,name']);

        $users = User::role([
            UserRole::TRADER,
            UserRole::ADMIN,
        ])->get();

        return Inertia::render('admin/deals/Edit', [
            'payload' => $deal,
            'users' => $users,
            'statuses' => DealStatus::values()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDealRequest $request, Deal $deal): RedirectResponse
    {

        Gate::authorize('update', $deal);

        $validated = $request->validated();

        $deal->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been updated.')
        ]);

        return redirect()->route('admin.deals.index')->with('success', __('Item has been updated.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Deal $deal): RedirectResponse
    {
        Gate::authorize('delete', $deal);

        $deal->delete();

        return redirect()->route('admin.deals.index')->with('success', __('Item has been deleted.'));
    }

    // End-point dla masowego usuwania
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:deals,id'
        ]);

        $ids = $request->input('ids');
        $items = Deal::whereIn('id', $ids)->get();

        foreach ($items as $item) {
            Gate::authorize('delete', $item);
            $item->delete();
        }

        return back()->with('success', __('Items successfully deleted.'));
    }

    /**
     * Przywrócenie miękko usuniętego.
     */
    public function restore(Deal $deal): RedirectResponse
    {
        $deal->restore();
        return redirect()->route('admin.deals.show', $deal)->with('success', 'Item has been restored.');
    }
}

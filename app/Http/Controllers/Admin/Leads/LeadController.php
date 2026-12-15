<?php

namespace App\Http\Controllers\Admin\Leads;

use App\Enums\LeadStatus;
use App\Enums\LeadUtmMedium;
use App\Enums\LeadUtmSource;
use App\Enums\Roles\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Http\Requests\Admin\StoreLeadRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\User;
use App\Services\Leads\LeadService;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class LeadController extends Controller
{
    // Url filter params
    protected $filterUrlParams = ['status', 'date_to', 'date_from', 'page', 'per_page', 'search', 'sort_by', 'sort_dir'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $perPage = min(max((int) $request->input('per_page', 6), 1), 100);

        $query = Lead::query()->with(['trader:id,name', 'backupTrader:id,name'])
            ->searchFilters($request->all())
            ->filterWithTrashed()
            ->restrictForOwner();

        return Inertia::render('admin/leads/Index', [
            'payload' => LeadResource::collection($query->paginate($perPage)->withQueryString()),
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

        return Inertia::render('admin/leads/Create', [
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        Gate::authorize('create', Lead::class);

        $validated = $request->validated();

        $validated['status'] = 'pending';
        $validated['ip'] = $request->ip();
        $validated['user_id'] = Auth::id();
        $validated['utm_source'] = LeadUtmSource::TRADER;
        $validated['utm_medium'] = LeadUtmMedium::PANEL;

        $lead = Lead::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been created.')
        ]);

        return redirect()->route('admin.leads.index')->with('success', __('Item has been created.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Lead $lead)
    {
        $lead->load(['histories.user:id,name', 'trader:id,name', 'backupTrader:id,name']);

        return Inertia::render('admin/leads/Show', [
            'payload' => $lead,
            'histories' => $lead->histories,
            'is_deleted' => $lead->trashed(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead): Response
    {
        $lead->load(['trader:id,name', 'backupTrader:id,name']);

        $users = User::role([
            UserRole::TRADER,
            UserRole::ADMIN,
        ])->get();

        return Inertia::render('admin/leads/Edit', [
            'payload' => $lead,
            'users' => $users,
            'statuses' => LeadStatus::values()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLeadRequest $request, Lead $lead, LeadService $leadService): RedirectResponse
    {
        Gate::authorize('update', $lead);

        $validated = $request->validated();

        $deal = $leadService->updateLead($lead, $validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Item has been updated.')
        ]);

        if ($deal) {
            return redirect()->route('admin.deals.index')->with('success', __('Item has been created.'));
        }

        return redirect()->route('admin.leads.index')->with('success', __('Item has been updated.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead): RedirectResponse
    {
        Gate::authorize('delete', $lead);

        if ($lead->trashed()) {
            $lead->forceDelete(); // Delete forever
        } else {
            $lead->delete();
        }

        return redirect()->route('admin.leads.index')->with('success', __('Item has been deleted.'));
    }

    // End-point dla masowego usuwania
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:leads,id'
        ]);

        $ids = $request->input('ids');
        $items = Lead::whereIn('id', $ids)->get();

        foreach ($items as $item) {
            Gate::authorize('delete', $item);
            $item->delete();
        }

        return back()->with('success', __('Items successfully deleted.'));
    }

    /**
     * Przywrócenie miękko usuniętego.
     */
    public function restore(Lead $lead): RedirectResponse
    {
        $lead->restore();
        return redirect()->route('admin.leads.show', $lead)->with('success', 'Item has been restored.');
    }
}

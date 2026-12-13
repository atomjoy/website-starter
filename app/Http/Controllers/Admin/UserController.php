<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use App\Traits\RoleFacets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
	use RoleFacets;

	protected $protectedRoles = ['admin', 'superadmin'];
	protected $filterUrlParams = ['filter_verified', 'filter_2fa',  'date_to', 'date_from', 'page', 'per_page', 'roles', 'search', 'sort_by', 'sort_dir', 'status'];

	public function indexFilterable(Request $request)
	{
		$perPage = min(max((int) $request->input('per_page', 12), 1), 100);

		$users = User::query()->withTrashed()->with(['roles', 'permissions'])
			->select(
				'id',
				'name',
				'email',
				'avatar',
				'email_verified_at',
				'two_factor_confirmed_at',
				'created_at',
				'deleted_at'
			)
			->searchFilters($request->all())->paginate($perPage)->withQueryString();

		return Inertia::render('admin/users/Index', [
			'users' => AdminUserResource::collection($users),
			'roles' => $this->roleFacetsWithSearch($request),
			'filters' => $request->only($this->filterUrlParams),
		]);
	}

	public function index(Request $request): Response
	{
		$perPage = min(max((int) $request->input('per_page', 12), 1), 100);

		$search = $request->input('search');

		$users = User::query()->with(['roles:id,name', 'permissions:id,name'])
			->select(
				'id',
				'name',
				'email',
				'avatar',
				'email_verified_at',
				'two_factor_confirmed_at',
				'created_at',
				'deleted_at'
			)
			->when($search, function ($query, $search) {
				$query->where(function ($q) use ($search) {
					$q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
				});
			})->latest('id')->paginate($perPage)->withQueryString();

		return Inertia::render('admin/users/Index', [
			'users' => AdminUserResource::collection($users),
			'filters' => [
				'search' => $search ?? '',
				'per_page' => $perPage,
			],
		]);
	}

	public function create()
	{
		return inertia('admin/users/Create');
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
			'password' => ['required', 'confirmed', Password::defaults()],
		]);

		User::create([
			'name' => $validated['name'],
			'email' => $validated['email'],
			'password' => Hash::make($validated['password']),
		]);

		Inertia::flash('toast', [
			'type' => 'success',
			'message' => 'User created.',
		]);

		return redirect()
			->route('admin.users.index')
			->with('success', 'User created.');
	}

	public function edit(User $user)
	{
		$user->load('roles:id,name');

		return inertia('admin/users/Edit', [
			'user' => new AdminUserResource($user),
		]);
	}

	public function update(Request $request, User $user)
	{
		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
			'password' => ['nullable', 'confirmed', Password::defaults()],
		]);

		if ($user->hasRole('admin')) {
			$validated['email'] = $user->email;
		}

		$user->update([
			'name' => $validated['name'],
			'email' => $validated['email'],
		]);

		if (!empty($validated['password'])) {
			$user->update([
				'password' => Hash::make($validated['password']),
			]);
		}

		Inertia::flash('toast', [
			'type' => 'success',
			'message' => 'User updated.',
		]);

		return redirect()
			->route('admin.users.index')
			->with('success', 'User updated.');
	}

	public function destroy(Request $request, User $user)
	{
		if ($user->hasRole($this->protectedRoles)) {

			Inertia::flash('toast', [
				'type' => 'error',
				'message' => 'The administrator account cannot be deleted.',
			]);

			return back()->with('error', 'The administrator account cannot be deleted.');
		}

		if ($request->user()->id === $user->id) {

			Inertia::flash('toast', [
				'type' => 'error',
				'message' => 'You cannot delete your own account.',
			]);

			return back()->with('error', 'You cannot delete your own account.');
		}

		$user->update(['email' => '##trash##' . $user->email]);
		$user->delete();

		Inertia::flash('toast', [
			'type' => 'success',
			'message' => 'User deleted.',
		]);

		return back()->with('success', 'User deleted.');
	}

	// End-point dla masowego usuwania
	public function bulkDelete(Request $request)
	{
		$request->validate([
			'ids' => 'required|array',
			'ids.*' => 'exists:users,id'
		]);

		$ids = $request->input('ids');
		$usersToDelete = User::whereIn('id', $ids)->get();

		foreach ($usersToDelete as $user) {
			if ($user->hasRole($this->protectedRoles)) {
				return back()->with('error', __('Operation aborted. Selected users have protected roles:') . " " . implode('|', $this->protectedRoles));
			} else {
				$user->update(['email' => '##trash##' . $user->email]);
				$user->delete();
			}
		}

		return back()->with('success', __('Selected users successfully deleted.'));
	}
}

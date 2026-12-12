<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
	public function index(Request $request): Response
	{
		$search = $request->input('search');

		$users = User::query()->with(['roles:id,name', 'permissions:id,name'])
			->select('id', 'name', 'email', 'avatar', 'created_at')
			->when($search, function ($query, $search) {
				$query->where(function ($q) use ($search) {
					$q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
				});
			})->latest()->paginate(6)->withQueryString();

		return Inertia::render('admin/users/Index', [
			'users' => AdminUserResource::collection($users),
			'filters' => [
				'search' => $search ?? '',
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
		if ($user->hasRole('admin')) {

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

		$user->delete();

		Inertia::flash('toast', [
			'type' => 'success',
			'message' => 'User deleted.',
		]);

		return back()->with('success', 'User deleted.');
	}
}

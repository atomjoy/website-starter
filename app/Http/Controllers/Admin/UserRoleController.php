<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\InertiaUserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
	public function edit(User $user)
	{
		$isSuperAdmin = auth()->user()->hasRole('superadmin');
		$hiddenRoles = $isSuperAdmin ? ['superadmin'] : ['superadmin', 'admin'];

		$userData = InertiaUserResource::make($user)->resolve();
		$userData['roles'] = array_values(array_diff($userData['roles'], $hiddenRoles));

		return Inertia::render('admin/roles/UserRoles', [
			'user' => $userData,
			'availableRoles' => Role::whereNotIn('name', $hiddenRoles)->pluck('name'),
		]);
	}

	public function update(Request $request, User $user)
	{
		$isSuperAdmin = auth()->user()->hasRole('superadmin');
		$hiddenRoles = $isSuperAdmin ? ['superadmin'] : ['superadmin', 'admin'];

		$validated = $request->validate([
			'roles' => ['array'],
			'roles.*' => ['string', 'exists:roles,name', 'not_in:' . implode(',', $hiddenRoles)],
		]);

		if ($user->id === auth()->id() && $isSuperAdmin && !in_array('admin', $validated['roles'] ?? [])) {
			return back()->withErrors(['roles' => 'You cannot remove your own admin privileges.']);
		}

		$rolesToSync = $validated['roles'] ?? [];

		foreach ($hiddenRoles as $protectedRole) {
			if ($user->hasRole($protectedRole)) {
				$rolesToSync[] = $protectedRole;
			}
		}

		$user->syncRoles($rolesToSync);

		return back()->with('success', 'Roles updated successfully.');
	}
}

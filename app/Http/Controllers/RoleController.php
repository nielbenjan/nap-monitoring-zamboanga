<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\UserRoleAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('roles', [
            'roles' => Role::query()->withCount('users')->orderByDesc('is_system')->orderBy('name')->get(),
            'users' => User::query()->with('roleDefinition')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role_key' => ['required', 'string', 'max:50', 'regex:/^[A-Z][A-Z0-9_]*$/', Rule::unique('roles', 'role_key')],
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(['olts', 'lcps', 'naps', 'subscribers', 'subscriber_dashboard', 'subscriber_packages', 'subscriber_profile'])],
        ]);
        Role::query()->create([
            'role_key' => $data['role_key'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'permissions' => $data['permissions'] ?? [],
            'is_active' => true,
        ]);

        return back()->with('success', 'Role created.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->getKey(), 'role_key')],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(['olts', 'lcps', 'naps', 'subscribers', 'subscriber_dashboard', 'subscriber_packages', 'subscriber_profile'])],
        ]);

        if ($role->is_system && ! $data['is_active']) {
            throw ValidationException::withMessages(['is_active' => 'Built-in roles must remain active.']);
        }

        if (! $data['is_active'] && $role->users()->exists()) {
            throw ValidationException::withMessages(['is_active' => 'Reassign this role’s users before deactivating it.']);
        }

        if ($role->role_key === 'ADMIN') {
            unset($data['permissions']);
        } else {
            $data['permissions'] = $data['permissions'] ?? [];
        }
        $role->update($data);

        return back()->with('success', 'Role updated. Access changes apply to all users assigned to this role.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            throw ValidationException::withMessages(['role' => 'Built-in roles cannot be deleted.']);
        }

        if ($role->users()->exists()) {
            throw ValidationException::withMessages(['role' => 'Reassign this role’s users before deleting it.']);
        }

        $role->delete();

        return back()->with('success', 'Role deleted.');
    }

    public function assign(Request $request, User $user, UserRoleAssignmentService $roleAssignment): RedirectResponse
    {
        $data = $request->validate([
            'role_key' => ['required', 'string', 'max:50'],
        ]);

        $roleAssignment->assign($user, $data['role_key'], $request->user());

        return back()->with('success', 'User role updated.');
    }
}

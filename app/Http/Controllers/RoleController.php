<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'permissions.*' => ['string', Rule::in(['olts', 'lcps', 'naps', 'subscribers'])],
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
            'permissions.*' => ['string', Rule::in(['olts', 'lcps', 'naps', 'subscribers'])],
        ]);

        if ($role->is_system && ! $data['is_active']) {
            throw ValidationException::withMessages(['is_active' => 'Built-in roles must remain active.']);
        }

        if (! $data['is_active'] && $role->users()->exists()) {
            throw ValidationException::withMessages(['is_active' => 'Reassign this role’s users before deactivating it.']);
        }

        if (! $role->is_system) {
            $data['permissions'] = $data['permissions'] ?? [];
        } else {
            unset($data['permissions']);
        }
        $role->update($data);

        return back()->with('success', 'Role updated.');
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

    public function assign(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'SUBSCRIBER') {
            throw ValidationException::withMessages(['role_key' => 'Subscriber portal accounts cannot be assigned a staff role.']);
        }

        $data = $request->validate([
            'role_key' => ['required', 'string', Rule::exists('roles', 'role_key')->where('is_active', true)->where('role_key', '<>', 'SUBSCRIBER')],
        ]);

        if ($user->is($request->user()) && $data['role_key'] !== 'ADMIN') {
            throw ValidationException::withMessages(['role_key' => 'You cannot remove your own administrator access.']);
        }

        DB::transaction(function () use ($data, $user): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($lockedUser->role === 'ADMIN' && $data['role_key'] !== 'ADMIN') {
                $activeAdministrators = User::query()->where('role', 'ADMIN')->where('is_active', true)->lockForUpdate()->get();
                if ($activeAdministrators->count() <= 1) {
                    throw ValidationException::withMessages(['role_key' => 'At least one active administrator must remain.']);
                }
            }

            $departmentId = Department::query()
                ->where('code', $data['role_key'])
                ->where('status', 'ACTIVE')
                ->value('department_id');
            $lockedUser->update(['role' => $data['role_key'], 'department_id' => $departmentId]);
        });

        return back()->with('success', 'User role updated.');
    }
}

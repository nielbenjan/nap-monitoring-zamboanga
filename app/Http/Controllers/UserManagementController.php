<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::query()->where('role_key', '<>', 'SUBSCRIBER')->orderBy('name')->get();
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in($roles->pluck('role_key')->push('all')->all())],
            'status' => ['nullable', Rule::in(['all', 'active', 'inactive'])],
        ]);
        $search = trim($filters['search'] ?? '');
        $roleFilter = $filters['role'] ?? 'all';
        $statusFilter = $filters['status'] ?? 'all';
        $users = User::query()->where('role', '<>', 'SUBSCRIBER')->with(['roleDefinition', 'department']);

        if ($search !== '') {
            $searchTerm = '%'.$search.'%';
            $users->where(function ($query) use ($searchTerm): void {
                $query->where('name', 'like', $searchTerm)
                    ->orWhere('email', 'like', $searchTerm)
                    ->orWhereHas('department', fn ($departmentQuery) => $departmentQuery->where('name', 'like', $searchTerm))
                    ->orWhereHas('roleDefinition', fn ($roleQuery) => $roleQuery->where('name', 'like', $searchTerm));
            });
        }

        if ($roleFilter !== 'all') {
            $users->where('role', $roleFilter);
        }

        if ($statusFilter === 'active') {
            $users->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $users->where('is_active', false);
        }

        return view('users', [
            'users' => $users->orderBy('name')->paginate(15)->withQueryString(),
            'passwordPolicyDescription' => app(PasswordPolicy::class)->description(),
            'roles' => $roles,
            'assignableRoles' => $roles->where('is_active', true)->where('is_system', true)->where('role_key', '<>', 'ADMIN'),
            'filters' => [
                'search' => $search,
                'role' => $roleFilter,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function store(Request $request, PasswordPolicy $passwordPolicy): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'middle_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', 'string', Rule::exists('roles', 'role_key')->where('is_active', true)->where('is_system', true)->whereNotIn('role_key', ['ADMIN', 'SUBSCRIBER'])],
            'password' => ['required', 'string', $passwordPolicy->rules(), 'confirmed'],
        ]);
        abort_if($data['role'] === 'ADMIN', 403);

        $role = Role::query()->findOrFail($data['role']);
        $department = Department::query()->where('code', $role->role_key)->where('status', 'ACTIVE')->firstOrFail();

        User::query()->create([
            'name' => User::formatStructuredName($data),
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'],
            'name_suffix' => $data['name_suffix'] ?? null,
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $role->role_key,
            'department_id' => $department?->department_id,
            'is_active' => true,
        ]);

        return back()->with('success', 'User account created. Share the temporary password securely.');
    }

    public function update(Request $request, User $user, PasswordPolicy $passwordPolicy): RedirectResponse
    {
        if ($user->role === 'SUBSCRIBER') {
            throw ValidationException::withMessages(['user' => 'Subscriber portal accounts are managed through their subscriber records.']);
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'middle_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'role' => ['required', 'string', Rule::exists('roles', 'role_key')->where('is_active', true)->where('is_system', true)->whereNotIn('role_key', ['ADMIN', 'SUBSCRIBER'])],
            'password' => ['nullable', 'string', $passwordPolicy->rules(), 'confirmed'],
        ]);

        if ($user->role === 'ADMIN') {
            throw ValidationException::withMessages(['role' => 'Administrator accounts cannot be changed from this screen.']);
        }
        abort_if($data['role'] === 'ADMIN', 403);

        $role = Role::query()->findOrFail($data['role']);
        $department = Department::query()->where('code', $role->role_key)->where('status', 'ACTIVE')->firstOrFail();
        $updates = [
            'name' => User::formatStructuredName($data),
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'],
            'name_suffix' => $data['name_suffix'] ?? null,
            'email' => $data['email'],
            'role' => $role->role_key,
            'department_id' => $department?->department_id,
        ];
        if (! empty($data['password'])) {
            $updates['password'] = $data['password'];
        }
        $user->update($updates);

        return back()->with('success', 'User account updated.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->role === 'SUBSCRIBER') {
            throw ValidationException::withMessages(['user' => 'Subscriber portal accounts are managed through their subscriber records.']);
        }

        if ($user->role === 'ADMIN') {
            throw ValidationException::withMessages(['user' => 'Administrator accounts are managed separately.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'User account activated.' : 'User account deactivated.');
    }
}

<?php

namespace App\Services;

use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserRoleAssignmentService
{
    public function assign(User $user, string $roleKey, User $actor): void
    {
        abort_unless($actor->role === 'ADMIN' && $actor->is_active && $actor->roleDefinition?->is_active, 403);

        if ($user->role === 'SUBSCRIBER') {
            throw ValidationException::withMessages(['role_key' => 'Subscriber portal accounts cannot be assigned a staff role.']);
        }

        Validator::make(['role_key' => $roleKey], [
            'role_key' => ['required', 'string', Rule::exists('roles', 'role_key')->where('is_active', true)->whereNotIn('role_key', ['SUBSCRIBER'])],
        ])->validate();

        if ($user->is($actor) && $roleKey !== 'ADMIN') {
            throw ValidationException::withMessages(['role_key' => 'You cannot remove your own administrator access.']);
        }

        DB::transaction(function () use ($user, $roleKey, $actor): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($lockedUser->role === 'SUBSCRIBER') {
                throw ValidationException::withMessages(['role_key' => 'Subscriber portal accounts cannot be assigned a staff role.']);
            }

            if ($lockedUser->is($actor) && $roleKey !== 'ADMIN') {
                throw ValidationException::withMessages(['role_key' => 'You cannot remove your own administrator access.']);
            }

            if ($lockedUser->role === 'ADMIN' && $roleKey !== 'ADMIN' && $lockedUser->is_active) {
                $activeAdministrators = User::query()
                    ->where('role', 'ADMIN')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get();

                if ($activeAdministrators->count() <= 1) {
                    throw ValidationException::withMessages(['role_key' => 'At least one active administrator must remain.']);
                }
            }

            $departmentId = Department::query()
                ->where('code', $roleKey)
                ->where('status', 'ACTIVE')
                ->value('department_id');

            $lockedUser->update([
                'role' => $roleKey,
                'department_id' => $departmentId,
            ]);
        });
    }
}

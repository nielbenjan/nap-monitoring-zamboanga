<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoginAttemptPolicy
{
    public function isManagedAccount(User $user): bool
    {
        return $user->role !== 'ADMIN';
    }

    public function canAttempt(User $user): bool
    {
        if (! $this->isManagedAccount($user)) {
            return true;
        }

        if ($user->is_locked) {
            return false;
        }

        if ($user->login_failed_attempts >= 3 && $user->login_locked_until && now()->lt($user->login_locked_until)) {
            return false;
        }

        return true;
    }

    public function recordFailure(?User $user): void
    {
        if (! $user || ! $this->isManagedAccount($user)) {
            return;
        }

        DB::transaction(function () use ($user): void {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->first();

            if (! $lockedUser || $lockedUser->is_locked) {
                return;
            }

            $lockedUser->login_failed_attempts = min(5, $lockedUser->login_failed_attempts + 1);

            if ($lockedUser->login_failed_attempts === 3) {
                $lockedUser->login_locked_until = now()->addSeconds(60);
            } elseif ($lockedUser->login_failed_attempts >= 5) {
                $lockedUser->is_locked = true;
                $lockedUser->login_locked_until = null;
            }

            $lockedUser->save();
        });
    }

    public function recordSuccess(User $user): void
    {
        if (! $this->isManagedAccount($user) || $user->is_locked) {
            return;
        }

        $user->forceFill([
            'login_failed_attempts' => 0,
            'login_locked_until' => null,
        ])->save();
    }

    public function lockStatus(User $user): ?string
    {
        if ($user->is_locked) {
            return 'This account is locked. Contact an administrator to unlock it.';
        }

        if ($user->login_locked_until && Carbon::parse($user->login_locked_until)->isFuture()) {
            $seconds = max(1, (int) now()->diffInSeconds($user->login_locked_until));

            return "Too many login attempts. Try again in {$seconds} seconds.";
        }

        return null;
    }
}

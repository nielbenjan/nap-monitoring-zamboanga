<?php

namespace App\Services;

use App\Models\Subscriber;
use App\Models\User;

class PasswordResetAccountResolver
{
    public function findUser(string $email): ?User
    {
        $normalizedEmail = mb_strtolower(trim($email));

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
            ->first();

        if ($user) {
            return $user;
        }

        return Subscriber::query()
            ->whereRaw('LOWER(subscriber_email) = ?', [$normalizedEmail])
            ->with('portalAccount')
            ->first()
            ?->portalAccount;
    }
}

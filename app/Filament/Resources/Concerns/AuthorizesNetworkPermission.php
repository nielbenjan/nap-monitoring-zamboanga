<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Database\Eloquent\Model;

trait AuthorizesNetworkPermission
{
    public static function canViewAny(): bool
    {
        return static::userCanAccessResource();
    }

    public static function canCreate(): bool
    {
        return static::userCanAccessResource();
    }

    public static function canEdit(Model $record): bool
    {
        return static::userCanAccessResource();
    }

    public static function canDelete(Model $record): bool
    {
        return static::userCanAccessResource();
    }

    public static function canDeleteAny(): bool
    {
        return static::userCanAccessResource();
    }

    public static function canRestore(Model $record): bool
    {
        return static::userCanAccessResource();
    }

    public static function canRestoreAny(): bool
    {
        return static::userCanAccessResource();
    }

    protected static function userCanAccessResource(): bool
    {
        $user = auth()->user();

        if (! $user?->is_active || ! $user->roleDefinition?->is_active) {
            return false;
        }

        if ($user->role === 'ADMIN') {
            return true;
        }

        if (static::$requiredPermission === 'ADMIN') {
            return false;
        }

        return collect(explode('|', static::$requiredPermission))
            ->contains(fn (string $permission): bool => $user->hasPermission($permission));
    }
}

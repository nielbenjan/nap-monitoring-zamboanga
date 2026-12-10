<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'first_name', 'middle_name', 'last_name', 'name_suffix', 'email', 'password', 'department_id', 'subscriber_id', 'role', 'is_active', 'is_locked', 'login_failed_attempts', 'login_locked_until', 'phone', 'address', 'region', 'province', 'designation', 'profile_picture_path'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret'])]
class User extends Authenticatable implements FilamentUser, HasAvatar, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasUlids;
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_locked' => 'boolean',
            'login_locked_until' => 'datetime',
            'app_authentication_secret' => 'encrypted',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->roleDefinition?->name ?? 'Network user';
    }

    public function getDisplayNameAttribute(): string
    {
        $name = static::formatStructuredName($this->name_parts);
        $name = $name !== '' ? $name : (string) $this->name;

        return trim($name.' '.($this->name_suffix ?? ''));
    }

    /** @return array{first_name: string, middle_name: string, last_name: string} */
    public function getNamePartsAttribute(): array
    {
        $storedParts = [
            'first_name' => $this->attributes['first_name'] ?? null,
            'middle_name' => $this->attributes['middle_name'] ?? null,
            'last_name' => $this->attributes['last_name'] ?? null,
        ];

        if (collect($storedParts)->contains(fn (?string $part): bool => $part !== null)) {
            return array_map(static fn (?string $part): string => $part ?? '', $storedParts);
        }

        $parts = preg_split('/\s+/', trim((string) ($this->attributes['name'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return [
            'first_name' => $parts[0] ?? '',
            'middle_name' => count($parts) > 2 ? implode(' ', array_slice($parts, 1, -1)) : '',
            'last_name' => count($parts) > 1 ? $parts[array_key_last($parts)] : '',
        ];
    }

    public function getFirstNameAttribute(?string $value): string
    {
        return $value ?? $this->name_parts['first_name'];
    }

    public function getMiddleNameAttribute(?string $value): string
    {
        return $value ?? $this->name_parts['middle_name'];
    }

    public function getLastNameAttribute(?string $value): string
    {
        return $value ?? $this->name_parts['last_name'];
    }

    /** @param array<string, mixed> $parts */
    public static function formatStructuredName(array $parts): string
    {
        return collect([$parts['first_name'] ?? null, $parts['middle_name'] ?? null, $parts['last_name'] ?? null])
            ->map(static fn (?string $part): string => trim((string) $part))
            ->filter()
            ->implode(' ');
    }

    public function getFilamentName(): string
    {
        return $this->display_name;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->profile_picture_path
            ? asset('storage/'.$this->profile_picture_path)
            : null;
    }

    public function roleDefinition(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'role_key');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class, 'subscriber_id', 'subscriber_id');
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->role === 'ADMIN') {
            return true;
        }

        return in_array($permission, $this->roleDefinition?->permissions ?? [], true);
    }

    public function isStaff(): bool
    {
        return $this->is_active
            && $this->role !== 'ADMIN'
            && $this->role !== 'SUBSCRIBER'
            && (bool) $this->roleDefinition?->is_active
            && collect(['olts', 'lcps', 'naps', 'subscribers'])
                ->contains(fn (string $permission): bool => $this->hasPermission($permission));
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'ADMIN' => route('dashboard'),
            'SUBSCRIBER' => route('subscriber.dashboard'),
            default => route('staff.dashboard'),
        };
    }

    public function hasTwoFactorEnabled(): bool
    {
        return filled($this->app_authentication_secret);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active || $this->is_locked || ! $this->roleDefinition?->is_active) {
            return false;
        }

        if ($panel->getId() === 'admin') {
            return $this->role === 'ADMIN';
        }

        if ($panel->getId() === 'staff') {
            return $this->isStaff();
        }

        return false;
    }
}

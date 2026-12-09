<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'department_id', 'subscriber_id', 'role', 'is_active', 'phone', 'address', 'designation', 'profile_picture_path'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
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
            'app_authentication_secret' => 'encrypted',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->roleDefinition?->name ?? 'Network user';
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
        if (! $this->is_active || ! $this->roleDefinition?->is_active || $this->role === 'SUBSCRIBER') {
            return false;
        }

        if ($this->role === 'ADMIN') {
            return true;
        }

        return collect(['olts', 'lcps', 'naps', 'subscribers'])
            ->contains(fn (string $permission): bool => $this->hasPermission($permission));
    }
}

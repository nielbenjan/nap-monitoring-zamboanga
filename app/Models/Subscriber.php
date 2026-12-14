<?php

namespace App\Models;

use Database\Factories\SubscriberFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscriber extends Model
{
    /** @use HasFactory<SubscriberFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $primaryKey = 'subscriber_id';

    protected $fillable = ['account_no', 'serial_no', 'nap_id', 'nap_port', 'original_port', 'subscriber_name', 'first_name', 'middle_name', 'last_name', 'name_suffix', 'subscriber_phone', 'subscriber_email', 'subscriber_address', 'region', 'province', 'package_id', 'activation_date', 'status', 'coordinates', 'latitude', 'longitude', 'user_id', 'green_tag', 'modem_id', 'subscription_start_date', 'billing_frequency', 'next_billing_date', 'last_invoice_date', 'auto_invoice', 'outstanding_balance', 'credit_limit', 'payment_terms'];

    public function getDisplayNameAttribute(): string
    {
        $name = static::formatStructuredName($this->name_parts);
        $name = $name !== '' ? $name : (string) $this->subscriber_name;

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

        $parts = preg_split('/\s+/', trim((string) ($this->attributes['subscriber_name'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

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

    protected function casts(): array
    {
        return ['activation_date' => 'date', 'subscription_start_date' => 'date', 'next_billing_date' => 'date', 'last_invoice_date' => 'date', 'auto_invoice' => 'boolean', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'outstanding_balance' => 'decimal:2', 'credit_limit' => 'decimal:2'];
    }

    public function nap(): BelongsTo
    {
        return $this->belongsTo(Nap::class, 'nap_id', 'nap_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id', 'package_id');
    }

    public function modem(): BelongsTo
    {
        return $this->belongsTo(Modem::class, 'modem_id', 'id');
    }

    public function modemAssignments(): HasMany
    {
        return $this->hasMany(SubscriberModemAssignment::class, 'subscriber_id', 'subscriber_id');
    }

    public function packageAssignments(): HasMany
    {
        return $this->hasMany(SubscriberPackageAssignment::class, 'subscriber_id', 'subscriber_id');
    }

    public function packageChangeRequests(): HasMany
    {
        return $this->hasMany(SubscriberPackageChangeRequest::class, 'subscriber_id', 'subscriber_id');
    }

    public function portalAccount(): HasOne
    {
        return $this->hasOne(User::class, 'subscriber_id', 'subscriber_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

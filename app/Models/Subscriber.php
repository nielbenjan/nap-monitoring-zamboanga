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

    protected $fillable = ['account_no', 'serial_no', 'nap_id', 'nap_port', 'original_port', 'subscriber_name', 'subscriber_phone', 'subscriber_email', 'subscriber_address', 'package_id', 'activation_date', 'status', 'coordinates', 'latitude', 'longitude', 'user_id', 'green_tag', 'modem_id', 'subscription_start_date', 'billing_frequency', 'next_billing_date', 'last_invoice_date', 'auto_invoice', 'outstanding_balance', 'credit_limit', 'payment_terms'];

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

    public function portalAccount(): HasOne
    {
        return $this->hasOne(User::class, 'subscriber_id', 'subscriber_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriberPackageAssignment extends Model
{
    use HasUlids;

    protected $fillable = ['subscriber_id', 'package_id', 'modem_id'];

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class, 'subscriber_id', 'subscriber_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id', 'package_id');
    }

    public function modem(): BelongsTo
    {
        return $this->belongsTo(Modem::class, 'modem_id', 'id');
    }
}

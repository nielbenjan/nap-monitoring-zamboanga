<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriberModemAssignment extends Model
{
    use HasUlids;

    protected $fillable = ['subscriber_id', 'modem_id', 'released_at'];

    protected function casts(): array
    {
        return ['released_at' => 'datetime'];
    }

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class, 'subscriber_id', 'subscriber_id');
    }

    public function modem(): BelongsTo
    {
        return $this->belongsTo(Modem::class, 'modem_id', 'id');
    }
}

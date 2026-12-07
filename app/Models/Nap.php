<?php

namespace App\Models;

use Database\Factories\NapFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nap extends Model
{
    /** @use HasFactory<NapFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $primaryKey = 'nap_id';

    protected $fillable = ['lcp_id', 'nap_number', 'nap_name', 'lcp_port', 'address', 'latitude', 'longitude', 'max_subscribers', 'status', 'user_id', 'updated_by'];

    protected function casts(): array
    {
        return ['nap_number' => 'integer', 'lcp_port' => 'integer', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'max_subscribers' => 'integer'];
    }

    public function lcp(): BelongsTo
    {
        return $this->belongsTo(Lcp::class, 'lcp_id', 'lcp_id');
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(Subscriber::class, 'nap_id', 'nap_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}

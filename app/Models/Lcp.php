<?php

namespace App\Models;

use Database\Factories\LcpFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lcp extends Model
{
    /** @use HasFactory<LcpFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $primaryKey = 'lcp_id';

    protected $fillable = ['olt_id', 'frame', 'slot', 'port', 'lcp_name', 'address', 'latitude', 'longitude', 'max_naps', 'status', 'user_id', 'updated_by'];

    protected function casts(): array
    {
        return ['frame' => 'integer', 'slot' => 'integer', 'port' => 'integer', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'max_naps' => 'integer'];
    }

    public function olt(): BelongsTo
    {
        return $this->belongsTo(Olt::class, 'olt_id', 'olt_id');
    }

    public function naps(): HasMany
    {
        return $this->hasMany(Nap::class, 'lcp_id', 'lcp_id');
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

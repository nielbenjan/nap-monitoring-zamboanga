<?php

namespace App\Models;

use Database\Factories\OltFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Olt extends Model
{
    /** @use HasFactory<OltFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $primaryKey = 'olt_id';

    protected $fillable = ['olt_name', 'device_id', 'olt_ip', 'location', 'latitude', 'longitude', 'total_frames', 'slots_per_frame', 'ports_per_slot', 'total_ports', 'status', 'user_id', 'updated_by'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'total_frames' => 'integer', 'slots_per_frame' => 'integer', 'ports_per_slot' => 'integer', 'total_ports' => 'integer'];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'device_id', 'device_id');
    }

    public function lcps(): HasMany
    {
        return $this->hasMany(Lcp::class, 'olt_id', 'olt_id');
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

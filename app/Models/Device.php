<?php

namespace App\Models;

use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;

    use HasUlids;

    protected $primaryKey = 'device_id';

    protected $fillable = ['device_code', 'manufacturer', 'device_model', 'description', 'default_total_frames', 'default_slots_per_frame', 'default_ports_per_slot', 'slot_numbering', 'status'];

    public function olts(): HasMany
    {
        return $this->hasMany(Olt::class, 'device_id', 'device_id');
    }
}

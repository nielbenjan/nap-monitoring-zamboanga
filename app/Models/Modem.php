<?php

namespace App\Models;

use Database\Factories\ModemFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modem extends Model
{
    /** @use HasFactory<ModemFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $fillable = ['serial_number', 'model', 'mac_address', 'ip_address', 'status', 'current_location', 'notes'];

    public function subscribers(): HasMany
    {
        return $this->hasMany(Subscriber::class, 'modem_id', 'id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(SubscriberModemAssignment::class, 'modem_id', 'id');
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'modem_package', 'modem_id', 'package_id', 'id', 'package_id');
    }
}

<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    use HasUlids;
    use SoftDeletes;

    protected $primaryKey = 'package_id';

    protected $fillable = ['name', 'speed', 'price', 'description', 'status', 'user_id', 'updated_by'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'status' => 'boolean'];
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(SubscriberPackageAssignment::class, 'package_id', 'package_id');
    }
}

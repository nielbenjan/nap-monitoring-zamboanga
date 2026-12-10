<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'numeric_captcha_enabled',
    'session_timeout_minutes',
    'password_min_length',
    'password_require_uppercase',
    'password_require_lowercase',
    'password_require_number',
    'password_require_symbol',
    'two_factor_available',
])]
class SecuritySetting extends Model
{
    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    protected function casts(): array
    {
        return [
            'numeric_captcha_enabled' => 'boolean',
            'password_require_uppercase' => 'boolean',
            'password_require_lowercase' => 'boolean',
            'password_require_number' => 'boolean',
            'password_require_symbol' => 'boolean',
            'two_factor_available' => 'boolean',
        ];
    }
}

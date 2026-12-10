<?php

namespace App\Services;

use App\Models\SecuritySetting;
use Illuminate\Validation\Rules\Password;

class PasswordPolicy
{
    public function rules(): Password
    {
        $settings = SecuritySetting::current();
        $rule = Password::min($settings->password_min_length);
        $additionalRules = [];

        if ($settings->password_require_uppercase) {
            $additionalRules[] = 'regex:/[A-Z]/';
        }

        if ($settings->password_require_lowercase) {
            $additionalRules[] = 'regex:/[a-z]/';
        }

        if ($settings->password_require_number) {
            $rule->numbers();
        }

        if ($settings->password_require_symbol) {
            $rule->symbols();
        }

        return $rule->rules($additionalRules);
    }

    public function description(): string
    {
        $settings = SecuritySetting::current();
        $requirements = ["At least {$settings->password_min_length} characters"];

        foreach ([
            'password_require_uppercase' => 'one uppercase letter',
            'password_require_lowercase' => 'one lowercase letter',
            'password_require_number' => 'one number',
            'password_require_symbol' => 'one special symbol',
        ] as $setting => $label) {
            if ($settings->{$setting}) {
                $requirements[] = $label;
            }
        }

        return implode(', ', $requirements).'.';
    }
}

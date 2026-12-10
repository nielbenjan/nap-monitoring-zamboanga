<?php

namespace App\Services;

use App\Models\SecuritySetting;
use Illuminate\Http\Request;

class NumericCaptcha
{
    public function issue(Request $request): ?string
    {
        if (! SecuritySetting::current()->numeric_captcha_enabled) {
            return null;
        }

        $firstNumber = random_int(1, 9);
        $secondNumber = random_int(1, 9);
        $answer = (string) ($firstNumber + $secondNumber);
        $request->session()->put('security.numeric_captcha', hash('sha256', $answer));

        return "{$firstNumber} + {$secondNumber} = ?";
    }

    public function verify(Request $request, mixed $answer): bool
    {
        if (! SecuritySetting::current()->numeric_captcha_enabled) {
            return true;
        }

        $expected = $request->session()->pull('security.numeric_captcha');

        return is_string($answer)
            && preg_match('/^[0-9]{1,2}$/', $answer) === 1
            && is_string($expected)
            && hash_equals($expected, hash('sha256', $answer));
    }
}

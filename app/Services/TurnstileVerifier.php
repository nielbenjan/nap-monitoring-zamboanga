<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TurnstileVerifier
{
    public function verify(mixed $token, string $action, ?string $ipAddress = null): bool
    {
        if (! config('services.turnstile.enabled')) {
            return true;
        }

        $secretKey = config('services.turnstile.secret_key');

        if (! is_string($secretKey) || $secretKey === '' || ! is_string($token) || $token === '' || strlen($token) > 2048) {
            return false;
        }

        $payload = [
            'secret' => $secretKey,
            'response' => $token,
            'idempotency_key' => (string) Str::uuid(),
        ];

        if ($ipAddress !== null) {
            $payload['remoteip'] = $ipAddress;
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(3)
                ->timeout(5)
                ->post(config('services.turnstile.siteverify_url'), $payload);
        } catch (ConnectionException) {
            return false;
        }

        return $response->successful()
            && $response->json('success') === true
            && $response->json('action') === $action;
    }
}

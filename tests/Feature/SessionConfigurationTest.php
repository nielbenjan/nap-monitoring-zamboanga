<?php

namespace Tests\Feature;

use Tests\TestCase;

class SessionConfigurationTest extends TestCase
{
    public function test_production_session_cookie_is_secure_by_default(): void
    {
        $serverAppEnv = $_SERVER['APP_ENV'] ?? null;
        $environmentAppEnv = $_ENV['APP_ENV'] ?? null;
        $serverSecureCookie = $_SERVER['SESSION_SECURE_COOKIE'] ?? null;
        $environmentSecureCookie = $_ENV['SESSION_SECURE_COOKIE'] ?? null;

        try {
            $_SERVER['APP_ENV'] = 'production';
            $_ENV['APP_ENV'] = 'production';
            unset($_SERVER['SESSION_SECURE_COOKIE'], $_ENV['SESSION_SECURE_COOKIE']);

            $configuration = require dirname(__DIR__, 2).'/config/session.php';

            $this->assertTrue($configuration['secure']);
        } finally {
            $this->restoreEnvironmentValue($_SERVER, 'APP_ENV', $serverAppEnv);
            $this->restoreEnvironmentValue($_ENV, 'APP_ENV', $environmentAppEnv);
            $this->restoreEnvironmentValue($_SERVER, 'SESSION_SECURE_COOKIE', $serverSecureCookie);
            $this->restoreEnvironmentValue($_ENV, 'SESSION_SECURE_COOKIE', $environmentSecureCookie);
        }
    }

    /** @param array<string, mixed> $environment */
    private function restoreEnvironmentValue(array &$environment, string $key, mixed $value): void
    {
        if ($value === null) {
            unset($environment[$key]);

            return;
        }

        $environment[$key] = $value;
    }
}

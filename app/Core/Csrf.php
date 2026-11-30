<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Per session CSRF token with hash equals comparison. Tokens rotate on login
 * through Session::regenerate().
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }

    public static function verify(?string $token): bool
    {
        return is_string($token)
            && $token !== ''
            && hash_equals(self::token(), $token);
    }

    /**
     * Verifies the posted token and terminates the request on failure.
     */
    public static function requireValid(): void
    {
        if (!self::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'Invalid request. Please go back, refresh the page and try again.';
            exit;
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Keeps the last submitted POST body so forms can be repopulated after a
 * validation error.
 */
final class OldInput
{
    public static function keep(): void
    {
        $_SESSION['old'] = $_POST;
        unset($_SESSION['old']['csrf_token'], $_SESSION['old']['password'], $_SESSION['old']['password_confirm']);
    }

    public static function clear(): void
    {
        unset($_SESSION['old']);
    }

    public static function get(string $key): ?string
    {
        return isset($_SESSION['old'][$key]) && is_scalar($_SESSION['old'][$key])
            ? (string) $_SESSION['old'][$key]
            : null;
    }
}

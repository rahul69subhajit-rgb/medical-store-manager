<?php

declare(strict_types=1);

/**
 * Global helper functions used across controllers and views.
 */

if (!function_exists('e')) {
    /**
     * Escapes a value for safe HTML output.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('base_path_url')) {
    /**
     * Base URL path of the app, for example /MedicalStoreManagement.
     * Derived from the front controller location so it works both under htdocs
     * and when a virtual host points directly at /public.
     */
    function base_path_url(): string
    {
        return rtrim(\App\Core\Session::basePath(), '/');
    }
}

if (!function_exists('url')) {
    /**
     * Builds an absolute path URL from an app relative path.
     */
    function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');
        return base_path_url() . ($path === '/' ? '/' : $path);
    }
}

if (!function_exists('asset')) {
    /**
     * Builds a URL to a public asset with a cache busting filemtime suffix.
     */
    function asset(string $path): string
    {
        $file = dirname(__DIR__, 2) . '/public/' . ltrim($path, '/');
        $version = is_file($file) ? (string) filemtime($file) : '';
        return url('/' . ltrim($path, '/')) . ($version !== '' ? '?v=' . $version : '');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('money')) {
    /**
     * Formats a numeric amount as INR currency without decimals when whole.
     */
    function money(mixed $amount, bool $withSymbol = true): string
    {
        $value = (float) ($amount ?? 0);
        $formatted = number_format($value, 2);
        return ($withSymbol ? "\u{20B9}" : '') . $formatted;
    }
}

if (!function_exists('old')) {
    /**
     * Returns the previous POST value for a field after a validation error.
     */
    function old(string $key, mixed $default = ''): string
    {
        $value = \App\Core\OldInput::get($key);
        return $value ?? (string) $default;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return \App\Core\Csrf::field();
    }
}

if (!function_exists('current_user')) {
    /**
     * @return array{id: int, name: string, email: string, role: string}|null
     */
    function current_user(): ?array
    {
        return \App\Core\Auth::user();
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'd M Y'): string
    {
        if ($date === null || $date === '') {
            return '-';
        }
        $timestamp = strtotime($date);
        return $timestamp === false ? '-' : date($format, $timestamp);
    }
}

if (!function_exists('days_until')) {
    function days_until(?string $date): ?int
    {
        if ($date === null || $date === '') {
            return null;
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return null;
        }
        $midnightToday = strtotime('today');
        return (int) floor(($timestamp - $midnightToday) / 86400);
    }
}

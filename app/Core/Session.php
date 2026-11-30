<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Central session bootstrap with hardening flags applied before the session
 * starts. Cookie flags are HttpOnly, SameSite=Lax and Secure when the request
 * arrived over https.
 */
final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $https = self::isHttps();
        $name = Env::get('SESSION_NAME', 'medistock_session');

        session_name($name);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => self::cookiePath(),
            'domain' => '',
            'secure' => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.gc_maxlifetime', (string) Env::get('SESSION_LIFETIME', '7200'));
        ini_set('session.use_strict_mode', '1');

        session_start();

        if (!isset($_SESSION['created_at'])) {
            $_SESSION['created_at'] = time();
        } elseif (time() - (int) $_SESSION['created_at'] > (int) Env::get('SESSION_LIFETIME', '7200')) {
            self::destroy();
            session_start();
            $_SESSION['created_at'] = time();
        }
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['created_at'] = time();
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }
        session_destroy();
    }

    public static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    }

    /**
     * Cookie path is the detected base path so sessions survive clean URLs.
     */
    private static function cookiePath(): string
    {
        $base = rtrim(self::basePath(), '/');
        return ($base === '' ? '/' : $base . '/');
    }

    public static function basePath(): string
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/public/index.php';
        $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
        return preg_replace('~(/public)?$~', '', $dir) ?? '';
    }
}

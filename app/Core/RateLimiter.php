<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Database backed login rate limiter. Allows five failed attempts per email
 * or client IP within a fifteen minute window, then enforces a cooldown.
 */
final class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900;
    private const COOLDOWN_SECONDS = 900;

    public static function tooManyAttempts(string $email, string $ip): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE (email = :email OR ip_address = :ip)
               AND successful = false
               AND attempted_at > NOW() - (:window_seconds * INTERVAL \'1 second\')'
        );
        $stmt->execute([
            'email' => $email,
            'ip' => $ip,
            'window_seconds' => self::WINDOW_SECONDS,
        ]);
        return (int) $stmt->fetchColumn() >= self::MAX_ATTEMPTS;
    }

    public static function recordAttempt(string $email, string $ip, bool $successful): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO login_attempts (email, ip_address, successful, attempted_at)
             VALUES (:email, :ip, :successful, NOW())'
        );
        $stmt->execute([
            'email' => $email,
            'ip' => $ip,
            'successful' => $successful ? 1 : 0,
        ]);
        self::prune($pdo);
    }

    /**
     * Seconds remaining until the client may retry, zero when not blocked.
     */
    public static function retryAfterSeconds(string $email, string $ip): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT EXTRACT(EPOCH FROM (MAX(attempted_at) + (:cooldown * INTERVAL \'1 second\') - NOW()))
             FROM login_attempts
             WHERE (email = :email OR ip_address = :ip)
               AND successful = false
               AND attempted_at > NOW() - (:window_seconds * INTERVAL \'1 second\')'
        );
        $stmt->execute([
            'email' => $email,
            'ip' => $ip,
            'cooldown' => self::COOLDOWN_SECONDS,
            'window_seconds' => self::WINDOW_SECONDS,
        ]);
        $seconds = (int) ceil((float) $stmt->fetchColumn());
        return max(0, $seconds);
    }

    private static function prune(\PDO $pdo): void
    {
        $pdo->exec(
            "DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL '24 hours'"
        );
    }
}

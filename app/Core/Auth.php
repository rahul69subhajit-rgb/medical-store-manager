<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Session backed user context plus role permission checks. The actual
 * credential verification lives in App\Repositories\UserRepository.
 */
final class Auth
{
    private const PERMISSIONS = [
        'admin' => [
            'users.manage',
            'activity.view',
            'settings.manage',
            'medicines.manage',
            'inventory.manage',
            'suppliers.manage',
            'customers.manage',
            'billing.use',
            'sales.view',
            'reports.view',
            'purchases.manage',
        ],
        'staff' => [
            'medicines.manage',
            'inventory.manage',
            'customers.manage',
            'billing.use',
            'sales.view',
            'reports.view',
            'purchases.manage',
            'suppliers.manage',
        ],
    ];

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return ($_SESSION['user_role'] ?? '') === 'admin';
    }

    /**
     * @return array{id: int, name: string, email: string, role: string}|null
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        return [
            'id' => (int) $_SESSION['user_id'],
            'name' => (string) ($_SESSION['user_name'] ?? ''),
            'email' => (string) ($_SESSION['user_email'] ?? ''),
            'role' => (string) ($_SESSION['user_role'] ?? 'staff'),
        ];
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Csrf::token();
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = (string) $user['name'];
        $_SESSION['user_email'] = (string) $user['email'];
        $_SESSION['user_role'] = (string) $user['role'];
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function can(string $permission): bool
    {
        $role = (string) ($_SESSION['user_role'] ?? 'staff');
        return in_array($permission, self::PERMISSIONS[$role] ?? [], true);
    }

    public static function requireUser(): void
    {
        if (!self::check()) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? null;
            redirect('/login');
        }
    }

    public static function requirePermission(string $permission): void
    {
        self::requireUser();
        if (!self::can($permission)) {
            Flash::error('You do not have access to that section.');
            redirect('/dashboard');
        }
    }

    /**
     * Guard for POST handlers that must not be reachable from a stale session.
     */
    public static function requireFreshSession(): void
    {
        if (self::check() && !isset($_SESSION['authenticated_at'])) {
            self::logout();
            redirect('/login');
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\RateLimiter;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\UserRepository;
use App\Support\Validate;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        View::render('auth.login', ['pageTitle' => 'Sign in'], 'auth');
    }

    public function login(): void
    {
        Csrf::requireValid();
        OldInput::keep();

        $email = strtolower(Validate::str($_POST, 'email'));
        $password = Validate::str($_POST, 'password');
        $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);

        if ($email === '' || $password === '') {
            Flash::error('Enter your email and password.');
            redirect('/login');
        }
        if (RateLimiter::tooManyAttempts($email, $ip)) {
            $retry = RateLimiter::retryAfterSeconds($email, $ip);
            Flash::error("Too many failed attempts. Try again in {$retry} seconds.");
            redirect('/login');
        }

        $user = UserRepository::findByEmail($email);
        $valid = $user !== null
            && (bool) $user['is_active']
            && password_verify($password, (string) $user['password_hash']);

        if (!$valid || $user === null) {
            RateLimiter::recordAttempt($email, $ip, false);
            Flash::error('Those credentials did not match our records.');
            redirect('/login');
        }

        RateLimiter::recordAttempt($email, $ip, true);
        Auth::login($user);
        $_SESSION['authenticated_at'] = time();
        $_SESSION['animations_enabled'] = (bool) ($user['animations_enabled'] ?? true);
        UserRepository::touchLogin((int) $user['id']);
        ActivityRepository::log((int) $user['id'], 'user.login', 'user', (int) $user['id']);
        OldInput::clear();
        Flash::success('Welcome back, ' . (string) $user['name'] . '.');

        $intended = $_SESSION['intended_url'] ?? null;
        unset($_SESSION['intended_url']);
        redirect(is_string($intended) && str_starts_with($intended, url('/')) ? $intended : '/dashboard');
    }

    public function logout(): void
    {
        Csrf::requireValid();
        $user = current_user();
        if ($user !== null) {
            ActivityRepository::log((int) $user['id'], 'user.logout', 'user', (int) $user['id']);
        }
        Auth::logout();
        redirect('/login');
    }
}

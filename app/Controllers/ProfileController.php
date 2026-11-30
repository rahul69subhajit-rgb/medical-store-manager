<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\UserRepository;
use App\Support\Validate;

final class ProfileController
{
    public function index(): void
    {
        $user = UserRepository::find((int) current_user()['id']) ?? current_user();
        View::render('profile.index', [
            'pageTitle' => 'My profile',
            'active' => 'profile',
            'profile' => $user,
            'animationsOn' => (bool) ($user['animations_enabled'] ?? true),
        ], 'app');
    }

    public function updatePassword(): void
    {
        Csrf::requireValid();
        $user = UserRepository::find((int) current_user()['id']);
        $current = Validate::str($_POST, 'current_password');
        $next = Validate::str($_POST, 'password');
        $confirm = Validate::str($_POST, 'password_confirm');

        if ($user === null || !password_verify($current, (string) $user['password_hash'])) {
            Flash::error('Your current password is incorrect.');
            redirect('/profile');
        }
        if (mb_strlen($next) < 8 || $next !== $confirm) {
            Flash::error('Use at least 8 characters and make sure the new passwords match.');
            redirect('/profile');
        }
        UserRepository::updatePassword((int) $user['id'], password_hash($next, PASSWORD_BCRYPT));
        ActivityRepository::log((int) $user['id'], 'user.password_changed', 'user', (int) $user['id']);
        Flash::success('Password updated successfully.');
        redirect('/profile');
    }

    public function updateAnimations(): void
    {
        Csrf::requireValid();
        $enabled = isset($_POST['animations']) && $_POST['animations'] === '1';
        UserRepository::setAnimations((int) current_user()['id'], $enabled);
        $_SESSION['animations_enabled'] = $enabled;
        redirect('/profile');
    }
}

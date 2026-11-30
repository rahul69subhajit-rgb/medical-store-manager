<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\UserRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class UserController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = UserRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('users.index', [
            'pageTitle' => 'Users and roles',
            'active' => 'users',
            'users' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
            'editing' => isset($_GET['edit']) ? UserRepository::find((int) $_GET['edit']) : null,
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $data = self::data();
        $error = Validate::check($_POST, [
            'name' => 'required|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,staff',
        ]);
        if ($error !== []) {
            Flash::error(reset($error));
            redirect('/users');
        }
        if (UserRepository::findByEmail($data['email']) !== null) {
            Flash::error('That email address is already in use.');
            redirect('/users');
        }
        $id = UserRepository::create($data['name'], $data['email'], $data['password'], $data['role']);
        ActivityRepository::log(current_user()['id'], 'user.created', 'user', $id, ['email' => $data['email']]);
        OldInput::clear();
        Flash::success('User created successfully.');
        redirect('/users');
    }

    public function update(string $id): void
    {
        Csrf::requireValid();
        $user = UserRepository::find((int) $id);
        if ($user === null) {
            Flash::error('User not found.');
            redirect('/users');
        }
        $data = self::data();
        $error = Validate::check($_POST, [
            'name' => 'required|max:100',
            'email' => 'required|email|max:150',
            'role' => 'required|in:admin,staff',
        ]);
        if (!empty($_POST['password'])) {
            $error = array_merge($error, Validate::check($_POST, ['password' => 'min:8']));
        }
        if ($error !== []) {
            Flash::error(reset($error));
            redirect('/users?edit=' . $id);
        }
        $lastAdmin = $user['role'] === 'admin' && UserRepository::countAdmins() <= 1;
        if ($lastAdmin && ($data['role'] !== 'admin' || !$data['is_active'])) {
            Flash::error('At least one active admin must remain.');
            redirect('/users?edit=' . $id);
        }
        $data['is_active'] = isset($_POST['is_active']);
        UserRepository::update((int) $id, $data);
        ActivityRepository::log(current_user()['id'], 'user.updated', 'user', (int) $id);
        Flash::success('User updated successfully.');
        redirect('/users');
    }

    public function destroy(string $id): void
    {
        Csrf::requireValid();
        $user = UserRepository::find((int) $id);
        if ($user === null) {
            Flash::error('User not found.');
            redirect('/users');
        }
        if ((int) $user['id'] === (int) current_user()['id']) {
            Flash::error('You cannot delete your own account.');
            redirect('/users');
        }
        if ($user['role'] === 'admin' && UserRepository::countAdmins() <= 1) {
            Flash::error('At least one active admin must remain.');
            redirect('/users');
        }
        UserRepository::delete((int) $id);
        ActivityRepository::log(current_user()['id'], 'user.deleted', 'user', (int) $id);
        Flash::success('User deleted.');
        redirect('/users');
    }

    /** @return array<string, mixed> */
    private static function data(): array
    {
        return [
            'name' => Validate::str($_POST, 'name'),
            'email' => strtolower(Validate::str($_POST, 'email')),
            'password' => Validate::str($_POST, 'password'),
            'role' => Validate::str($_POST, 'role'),
            'is_active' => isset($_POST['is_active']),
        ];
    }
}

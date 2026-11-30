<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\CategoryRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class CategoryController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = CategoryRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('categories.index', [
            'pageTitle' => 'Categories',
            'active' => 'medicines',
            'categories' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
            'editing' => isset($_GET['edit']) ? CategoryRepository::find((int) $_GET['edit']) : null,
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $name = Validate::str($_POST, 'name');
        if ($name === '') {
            Flash::error('Category name is required.');
            redirect('/categories');
        }
        try {
            $id = CategoryRepository::create($name, Validate::str($_POST, 'description'));
        } catch (\PDOException $e) {
            Flash::error('That category already exists.');
            redirect('/categories');
        }
        ActivityRepository::log(current_user()['id'], 'category.created', 'category', $id, ['name' => $name]);
        OldInput::clear();
        Flash::success('Category added successfully.');
        redirect('/categories');
    }

    public function update(string $id): void
    {
        Csrf::requireValid();
        if (CategoryRepository::find((int) $id) === null) {
            Flash::error('Category not found.');
            redirect('/categories');
        }
        $name = Validate::str($_POST, 'name');
        if ($name === '') {
            Flash::error('Category name is required.');
            redirect('/categories?edit=' . $id);
        }
        $data = [
            'name' => $name,
            'description' => Validate::str($_POST, 'description'),
            'is_active' => isset($_POST['is_active']),
        ];
        try {
            CategoryRepository::update((int) $id, $data['name'], $data['description'], $data['is_active']);
        } catch (\PDOException $e) {
            Flash::error('That category already exists.');
            redirect('/categories?edit=' . $id);
        }
        ActivityRepository::log(current_user()['id'], 'category.updated', 'category', (int) $id);
        Flash::success('Category updated successfully.');
        redirect('/categories');
    }

    public function destroy(string $id): void
    {
        Csrf::requireValid();
        CategoryRepository::deactivate((int) $id);
        ActivityRepository::log(current_user()['id'], 'category.archived', 'category', (int) $id);
        Flash::success('Category archived.');
        redirect('/categories');
    }
}

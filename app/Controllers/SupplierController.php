<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\SupplierRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class SupplierController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = SupplierRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('suppliers.index', [
            'pageTitle' => 'Suppliers',
            'active' => 'suppliers',
            'suppliers' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
            'editing' => isset($_GET['edit']) ? SupplierRepository::find((int) $_GET['edit']) : null,
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $data = self::data();
        if ($data['name'] === '') {
            Flash::error('Supplier name is required.');
            redirect('/suppliers');
        }
        $id = SupplierRepository::create($data);
        ActivityRepository::log(current_user()['id'], 'supplier.created', 'supplier', $id, ['name' => $data['name']]);
        OldInput::clear();
        Flash::success('Supplier added successfully.');
        redirect('/suppliers');
    }

    public function update(string $id): void
    {
        Csrf::requireValid();
        if (SupplierRepository::find((int) $id) === null) {
            Flash::error('Supplier not found.');
            redirect('/suppliers');
        }
        $data = self::data();
        if ($data['name'] === '') {
            Flash::error('Supplier name is required.');
            redirect('/suppliers?edit=' . $id);
        }
        $data['is_active'] = isset($_POST['is_active']);
        SupplierRepository::update((int) $id, $data);
        ActivityRepository::log(current_user()['id'], 'supplier.updated', 'supplier', (int) $id);
        OldInput::clear();
        Flash::success('Supplier updated successfully.');
        redirect('/suppliers');
    }

    public function destroy(string $id): void
    {
        Csrf::requireValid();
        SupplierRepository::deactivate((int) $id);
        ActivityRepository::log(current_user()['id'], 'supplier.archived', 'supplier', (int) $id);
        Flash::success('Supplier archived.');
        redirect('/suppliers');
    }

    /** @return array<string, string> */
    private static function data(): array
    {
        return [
            'name' => Validate::str($_POST, 'name'),
            'company_name' => Validate::str($_POST, 'company_name'),
            'phone' => Validate::str($_POST, 'phone'),
            'email' => Validate::str($_POST, 'email'),
            'address' => Validate::str($_POST, 'address'),
            'gst_number' => Validate::str($_POST, 'gst_number'),
        ];
    }
}

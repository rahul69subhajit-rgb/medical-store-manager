<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\CustomerRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class CustomerController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = CustomerRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('customers.index', [
            'pageTitle' => 'Customers',
            'active' => 'customers',
            'customers' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
            'editing' => isset($_GET['edit']) ? CustomerRepository::find((int) $_GET['edit']) : null,
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $data = self::data();
        if ($data['name'] === '') {
            Flash::error('Customer name is required.');
            redirect('/customers');
        }
        $id = CustomerRepository::create($data);
        ActivityRepository::log(current_user()['id'], 'customer.created', 'customer', $id, ['name' => $data['name']]);
        OldInput::clear();
        Flash::success('Customer added successfully.');
        redirect('/customers');
    }

    public function update(string $id): void
    {
        Csrf::requireValid();
        if (CustomerRepository::find((int) $id) === null) {
            Flash::error('Customer not found.');
            redirect('/customers');
        }
        $data = self::data();
        if ($data['name'] === '') {
            Flash::error('Customer name is required.');
            redirect('/customers?edit=' . $id);
        }
        CustomerRepository::update((int) $id, $data);
        ActivityRepository::log(current_user()['id'], 'customer.updated', 'customer', (int) $id);
        OldInput::clear();
        Flash::success('Customer updated successfully.');
        redirect('/customers');
    }

    public function destroy(string $id): void
    {
        Csrf::requireValid();
        try {
            CustomerRepository::delete((int) $id);
            ActivityRepository::log(current_user()['id'], 'customer.deleted', 'customer', (int) $id);
            Flash::success('Customer deleted.');
        } catch (\PDOException $e) {
            Flash::error('This customer has sales history and cannot be deleted.');
        }
        redirect('/customers');
    }

    public function history(string $id): void
    {
        $customer = CustomerRepository::find((int) $id);
        if ($customer === null) {
            Flash::error('Customer not found.');
            redirect('/customers');
        }
        View::render('customers.history', [
            'pageTitle' => 'Customer history',
            'active' => 'customers',
            'customer' => $customer,
            'sales' => CustomerRepository::sales((int) $id),
        ], 'app');
    }

    /** @return array<string, string> */
    private static function data(): array
    {
        return [
            'name' => Validate::str($_POST, 'name'),
            'phone' => Validate::str($_POST, 'phone'),
            'email' => Validate::str($_POST, 'email'),
            'address' => Validate::str($_POST, 'address'),
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\InventoryRepository;
use App\Repositories\SaleRepository;
use App\Repositories\SettingRepository;
use App\Support\Validate;

final class BillingController
{
    public function index(): void
    {
        $products = [];
        foreach (InventoryRepository::sellable() as $product) {
            $product['batches'] = InventoryRepository::fefoBatches((int) $product['id']);
            $products[] = $product;
        }
        View::render('billing.index', [
            'pageTitle' => 'Billing',
            'active' => 'billing',
            'customers' => CustomerRepository::all(),
            'products' => $products,
            'settings' => SettingRepository::get(),
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $decoded = json_decode(Validate::str($_POST, 'items'), true);
        if (!is_array($decoded) || $decoded === []) {
            Flash::error('Add at least one medicine to the bill.');
            redirect('/billing');
        }
        $items = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $medicineId = (int) ($row['medicine_id'] ?? 0);
            $quantity = (int) ($row['quantity'] ?? 0);
            if ($medicineId <= 0 || $quantity <= 0) {
                Flash::error('Every bill line needs a medicine and a quantity.');
                redirect('/billing');
            }
            $items[] = ['medicine_id' => $medicineId, 'quantity' => $quantity];
        }
        $date = Validate::str($_POST, 'sale_date');
        if ($date === '') {
            $date = date('Y-m-d');
        }
        $header = [
            'customer_id' => Validate::int($_POST, 'customer_id'),
            'discount' => max(0, Validate::float($_POST, 'discount')),
            'payment_method' => Validate::str($_POST, 'payment_method'),
            'sale_date' => $date,
        ];
        if (!in_array($header['payment_method'], ['cash', 'card', 'upi'], true)) {
            $header['payment_method'] = 'cash';
        }
        $settings = SettingRepository::get();
        $prefix = strtoupper((string) ($settings['invoice_prefix'] ?? 'INV'));
        try {
            $saleId = SaleRepository::create(
                $header,
                $items,
                (int) current_user()['id'],
                $prefix === '' ? 'INV' : $prefix
            );
        } catch (\Throwable $e) {
            Flash::error('Bill could not be saved: ' . $e->getMessage());
            redirect('/billing');
        }
        ActivityRepository::log(current_user()['id'], 'sale.created', 'sale', $saleId, [
            'total' => Validate::float($_POST, 'grand_total'),
        ]);
        OldInput::clear();
        Flash::success('Bill saved. Stock was deducted using first expiry first out.');
        redirect('/sales/' . $saleId);
    }
}

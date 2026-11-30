<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\MedicineRepository;
use App\Repositories\PurchaseRepository;
use App\Repositories\SettingRepository;
use App\Repositories\SupplierRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class PurchaseController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = PurchaseRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('purchases.index', [
            'pageTitle' => 'Purchases',
            'active' => 'purchases',
            'purchases' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
        ], 'app');
    }

    public function create(): void
    {
        View::render('purchases.create', [
            'pageTitle' => 'New purchase',
            'active' => 'purchases',
            'suppliers' => SupplierRepository::active(),
            'medicines' => MedicineRepository::active(),
            'settings' => SettingRepository::get(),
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $supplierId = Validate::int($_POST, 'supplier_id');
        $date = Validate::str($_POST, 'purchase_date');
        if ($supplierId <= 0) {
            Flash::error('Choose a supplier.');
            redirect('/purchases/create');
        }
        if ($date === '') {
            $date = date('Y-m-d');
        }
        $decoded = json_decode(Validate::str($_POST, 'items'), true);
        if (!is_array($decoded) || $decoded === []) {
            Flash::error('Add at least one medicine to the purchase.');
            redirect('/purchases/create');
        }
        $items = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }
            $medicineId = (int) ($row['medicine_id'] ?? 0);
            $quantity = (int) ($row['quantity'] ?? 0);
            $cost = (float) ($row['unit_cost'] ?? 0);
            $batch = trim((string) ($row['batch_number'] ?? ''));
            $expiry = trim((string) ($row['expiry_date'] ?? ''));
            if ($medicineId <= 0 || $quantity <= 0 || $cost < 0 || $batch === '' || $expiry === '') {
                Flash::error('Every purchase line needs a medicine, batch, expiry, quantity and cost.');
                redirect('/purchases/create');
            }
            if (strtotime($expiry) === false) {
                Flash::error('One of the batch expiry dates is invalid.');
                redirect('/purchases/create');
            }
            $medicine = MedicineRepository::find($medicineId);
            $items[] = [
                'medicine_id' => $medicineId,
                'quantity' => $quantity,
                'unit_cost' => $cost,
                'batch_number' => substr($batch, 0, 60),
                'expiry_date' => date('Y-m-d', strtotime($expiry)),
                'gst_rate' => $medicine['gst_rate'] ?? 0,
            ];
        }
        $prefix = strtoupper(substr(Validate::str($_POST, 'invoice_prefix', 'MED'), 0, 10));
        try {
            $id = PurchaseRepository::create([
                'supplier_id' => $supplierId,
                'purchase_date' => $date,
                'notes' => Validate::str($_POST, 'notes'),
            ], $items, (int) current_user()['id'], $prefix === '' ? 'MED' : $prefix);
        } catch (\Throwable $e) {
            Flash::error('Purchase could not be saved: ' . $e->getMessage());
            redirect('/purchases/create');
        }
        ActivityRepository::log(current_user()['id'], 'purchase.created', 'purchase', $id);
        OldInput::clear();
        Flash::success('Purchase recorded and stock updated.');
        redirect('/purchases');
    }
}

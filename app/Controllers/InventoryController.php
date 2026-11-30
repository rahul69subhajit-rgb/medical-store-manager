<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\InventoryRepository;
use App\Repositories\MedicineRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class InventoryController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $page = Validate::int($_GET, 'page', 1);
        $result = InventoryRepository::batches($search, $status, 20, Pagination::make(0, $page)->offset());
        View::render('inventory.index', [
            'pageTitle' => 'Inventory',
            'active' => 'inventory',
            'batches' => $result['rows'],
            'search' => $search,
            'status' => $status,
            'pagination' => Pagination::make($result['total'], $page),
            'medicineCount' => count(MedicineRepository::active()),
        ], 'app');
    }

    public function adjustForm(): void
    {
        View::render('inventory.adjust', [
            'pageTitle' => 'Adjust stock',
            'active' => 'inventory',
            'batches' => InventoryRepository::batchOptions(),
            'reasons' => ['correction', 'damage', 'expiry', 'audit', 'return', 'other'],
        ], 'app');
    }

    public function adjust(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $type = Validate::str($_POST, 'adjustment_type');
        $quantity = Validate::int($_POST, 'quantity');
        if (!in_array($type, ['increase', 'decrease'], true) || $quantity <= 0) {
            Flash::error('Choose an adjustment type and a quantity greater than zero.');
            redirect('/inventory/adjust');
        }
        $data = [
            'adjustment_type' => $type,
            'quantity' => $quantity,
            'batch_id' => Validate::int($_POST, 'batch_id'),
            'reason_code' => Validate::str($_POST, 'reason_code'),
            'reason' => Validate::str($_POST, 'reason'),
        ];
        try {
            InventoryRepository::adjust($data, (int) current_user()['id']);
        } catch (\Throwable $e) {
            Flash::error($e->getMessage());
            redirect('/inventory/adjust');
        }
        ActivityRepository::log(
            current_user()['id'],
            'stock.adjusted',
            'stock_batch',
            $data['batch_id'],
            ['type' => $type, 'quantity' => $quantity, 'reason' => $data['reason_code']]
        );
        OldInput::clear();
        Flash::success('Stock adjustment recorded.');
        redirect('/inventory');
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\InventoryRepository;
use App\Repositories\MedicineRepository;
use App\Repositories\SaleRepository;
use App\Repositories\SettingRepository;

final class DashboardController
{
    public function index(): void
    {
        $pdo = Database::pdo();
        $todaySales = (float) $pdo->query(
            "SELECT COALESCE(SUM(grand_total), 0) FROM sales WHERE sale_date = CURRENT_DATE"
        )->fetchColumn();
        $todayProfit = (float) $pdo->query(
            "SELECT COALESCE(SUM(si.line_subtotal - si.quantity * COALESCE(b.purchase_price, m.purchase_price)), 0)
             FROM sale_items si
             JOIN sales s ON s.id = si.sale_id
             JOIN medicines m ON m.id = si.medicine_id
             LEFT JOIN stock_batches b ON b.id = si.batch_id
             WHERE s.sale_date = CURRENT_DATE"
        )->fetchColumn();
        $counts = $pdo->query(
            'SELECT
                (SELECT COUNT(*) FROM medicines WHERE is_active = true) AS medicines,
                (SELECT COUNT(*) FROM customers) AS customers,
                (SELECT COUNT(*) FROM suppliers WHERE is_active = true) AS suppliers,
                (SELECT COUNT(*) FROM sales) AS orders,
                (SELECT COUNT(*) FROM users WHERE is_active = true) AS users'
        )->fetch();

        View::render('dashboard.index', [
            'pageTitle' => 'Dashboard',
            'active' => 'dashboard',
            'todaySales' => $todaySales,
            'todayProfit' => $todayProfit,
            'counts' => $counts === false ? [] : $counts,
            'recentSales' => SaleRepository::paginate('', '', '', 6, 0)['rows'],
            'lowStock' => InventoryRepository::lowStock(),
            'expiring' => InventoryRepository::expiringSoon(),
            'settings' => SettingRepository::get(),
            'medicineCount' => count(MedicineRepository::active()),
        ], 'app');
    }
}

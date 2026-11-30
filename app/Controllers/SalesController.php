<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\SaleRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class SalesController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $from = Validate::str($_GET, 'from');
        $to = Validate::str($_GET, 'to');
        $page = Validate::int($_GET, 'page', 1);
        $result = SaleRepository::paginate($search, $from, $to, 20, Pagination::make(0, $page)->offset());
        View::render('sales.index', [
            'pageTitle' => 'Sales history',
            'active' => 'sales',
            'sales' => $result['rows'],
            'search' => $search,
            'from' => $from,
            'to' => $to,
            'pagination' => Pagination::make($result['total'], $page),
        ], 'app');
    }

    public function show(string $id): void
    {
        $sale = SaleRepository::find((int) $id);
        if ($sale === null) {
            View::render('errors.404', ['pageTitle' => 'Sale not found'], 'app');
            return;
        }
        View::render('sales.show', [
            'pageTitle' => 'Sale ' . $sale['invoice_number'],
            'active' => 'sales',
            'sale' => $sale,
            'items' => SaleRepository::items((int) $id),
        ], 'app');
    }

    public function printInvoice(string $id): void
    {
        $sale = SaleRepository::find((int) $id);
        if ($sale === null) {
            http_response_code(404);
            echo 'Invoice not found.';
            return;
        }
        View::render('sales.print', [
            'sale' => $sale,
            'items' => SaleRepository::items((int) $id),
        ]);
    }
}

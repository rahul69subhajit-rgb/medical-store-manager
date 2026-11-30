<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ReportRepository;
use App\Support\Validate;

final class ReportController
{
    public function index(): void
    {
        $type = (string) ($_GET['type'] ?? 'sales');
        if (!in_array($type, ReportRepository::types(), true)) {
            $type = 'sales';
        }
        $from = Validate::str($_GET, 'from');
        $to = Validate::str($_GET, 'to');
        $report = ReportRepository::data($type, $from, $to);
        View::render('reports.index', [
            'pageTitle' => 'Reports',
            'active' => 'reports',
            'types' => ReportRepository::types(),
            'type' => $type,
            'from' => $from,
            'to' => $to,
            'report' => $report,
        ], 'app');
    }

    public function export(): void
    {
        $type = (string) ($_GET['type'] ?? 'sales');
        if (!in_array($type, ReportRepository::types(), true)) {
            $type = 'sales';
        }
        $from = Validate::str($_GET, 'from');
        $to = Validate::str($_GET, 'to');
        $report = ReportRepository::data($type, $from, $to);

        $filename = 'medistock-' . $type . '-' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        $handle = fopen('php://output', 'w');
        if ($handle === false) {
            return;
        }
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $report['columns']);
        foreach ($report['rows'] as $row) {
            $line = [];
            foreach (array_keys($report['columns']) as $index => $column) {
                $value = array_values($row)[$index] ?? '';
                $value = is_scalar($value) ? (string) $value : '';
                if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
                    $value = "'" . $value;
                }
                $line[] = $value;
            }
            fputcsv($handle, $line);
        }
        fclose($handle);
        exit;
    }
}

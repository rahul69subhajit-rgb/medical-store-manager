<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class ActivityController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = Validate::int($_GET, 'page', 1);
        $result = ActivityRepository::paginate($search, 20, Pagination::make(0, $page)->offset());
        View::render('activity.index', [
            'pageTitle' => 'Activity log',
            'active' => 'activity',
            'logs' => $result['rows'],
            'search' => $search,
            'pagination' => Pagination::make($result['total'], $page),
        ], 'app');
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\SettingRepository;

final class HomeController
{
    public function index(): void
    {
        View::render('home.index', [
            'pageTitle' => 'MediStock',
            'settings' => SettingRepository::get(),
        ], 'public');
    }
}

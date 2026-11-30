<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\SettingRepository;

final class PageController
{
    public function terms(): void
    {
        View::render('pages.terms', [
            'pageTitle' => 'Terms of service',
            'settings' => SettingRepository::get(),
        ], 'public');
    }

    public function privacy(): void
    {
        View::render('pages.privacy', [
            'pageTitle' => 'Privacy policy',
            'settings' => SettingRepository::get(),
        ], 'public');
    }
}

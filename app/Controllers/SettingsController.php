<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\SettingRepository;
use App\Support\Validate;

final class SettingsController
{
    public function index(): void
    {
        View::render('settings.index', [
            'pageTitle' => 'Settings',
            'active' => 'settings',
            'settings' => SettingRepository::get(),
        ], 'app');
    }

    public function update(): void
    {
        Csrf::requireValid();
        $error = Validate::check($_POST, [
            'store_name' => 'required|max:150',
            'store_email' => 'email',
            'default_gst_rate' => 'numeric',
        ]);
        if ($error !== []) {
            Flash::error(reset($error));
            redirect('/settings');
        }
        SettingRepository::update([
            'store_name' => Validate::str($_POST, 'store_name'),
            'store_address' => Validate::str($_POST, 'store_address'),
            'store_phone' => Validate::str($_POST, 'store_phone'),
            'store_email' => Validate::str($_POST, 'store_email'),
            'gst_number' => Validate::str($_POST, 'gst_number'),
            'drug_license_no' => Validate::str($_POST, 'drug_license_no'),
            'currency' => Validate::str($_POST, 'currency'),
            'default_gst_rate' => Validate::float($_POST, 'default_gst_rate'),
            'invoice_prefix' => strtoupper(Validate::str($_POST, 'invoice_prefix')),
        ]);
        ActivityRepository::log(current_user()['id'], 'settings.updated', 'settings', 1);
        Flash::success('Store settings saved.');
        redirect('/settings');
    }
}

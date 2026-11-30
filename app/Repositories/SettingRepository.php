<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class SettingRepository
{
    /** @return array<string, mixed> */
    public static function get(): array
    {
        $row = Database::pdo()->query('SELECT * FROM settings WHERE id = 1')->fetch();
        return $row === false ? [] : $row;
    }

    /** @param array<string, mixed> $data */
    public static function update(array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE settings SET store_name = :name, store_address = :address, store_phone = :phone,
                store_email = :email, gst_number = :gst, drug_license_no = :license,
                currency = :currency, default_gst_rate = :gst_rate, invoice_prefix = :prefix
             WHERE id = 1'
        );
        $stmt->execute([
            'name' => $data['store_name'],
            'address' => $data['store_address'],
            'phone' => $data['store_phone'],
            'email' => $data['store_email'],
            'gst' => $data['gst_number'],
            'license' => $data['drug_license_no'],
            'currency' => $data['currency'],
            'gst_rate' => (float) $data['default_gst_rate'],
            'prefix' => $data['invoice_prefix'],
        ]);
    }
}

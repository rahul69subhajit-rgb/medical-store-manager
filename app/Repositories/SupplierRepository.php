<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class SupplierRepository
{
    /** @return array<int, array<string, mixed>> */
    public static function active(): array
    {
        return Database::pdo()->query(
            'SELECT id, name, company_name FROM suppliers WHERE is_active = true ORDER BY name'
        )->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM suppliers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== ''
            ? 'WHERE name ILIKE :search OR company_name ILIKE :search2 OR phone ILIKE :search3'
            : '';
        $params = [];
        if ($search !== '') {
            $params = ['search' => '%' . $search . '%', 'search2' => '%' . $search . '%', 'search3' => '%' . $search . '%'];
        }
        $count = $pdo->prepare("SELECT COUNT(*) FROM suppliers {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare("SELECT * FROM suppliers {$where} ORDER BY name LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO suppliers (name, company_name, phone, email, address, gst_number)
             VALUES (:name, :company, :phone, :email, :address, :gst) RETURNING id'
        );
        $stmt->execute([
            'name' => $data['name'],
            'company' => $data['company_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'gst' => $data['gst_number'],
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE suppliers SET name = :name, company_name = :company, phone = :phone,
                email = :email, address = :address, gst_number = :gst, is_active = :active
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'company' => $data['company_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'gst' => $data['gst_number'],
            'active' => $data['is_active'] ? 1 : 0,
        ]);
    }

    public static function deactivate(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE suppliers SET is_active = false WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}

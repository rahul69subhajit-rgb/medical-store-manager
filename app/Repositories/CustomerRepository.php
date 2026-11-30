<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CustomerRepository
{
    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::pdo()->query('SELECT id, name, phone FROM customers ORDER BY name')->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM customers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== '' ? 'WHERE name ILIKE :search OR phone ILIKE :search2 OR email ILIKE :search3' : '';
        $params = [];
        if ($search !== '') {
            $params = ['search' => '%' . $search . '%', 'search2' => '%' . $search . '%', 'search3' => '%' . $search . '%'];
        }
        $count = $pdo->prepare("SELECT COUNT(*) FROM customers {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $sql = "SELECT c.*,
                    (SELECT COUNT(*) FROM sales s WHERE s.customer_id = c.id) AS order_count,
                    (SELECT COALESCE(SUM(s.grand_total), 0) FROM sales s WHERE s.customer_id = c.id) AS total_spent
                FROM customers c {$where} ORDER BY c.name LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /** @return array<int, array<string, mixed>> */
    public static function sales(int $customerId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, invoice_number, grand_total, payment_method, sale_date
             FROM sales WHERE customer_id = :id ORDER BY sale_date DESC, id DESC'
        );
        $stmt->execute(['id' => $customerId]);
        return $stmt->fetchAll();
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO customers (name, phone, email, address) VALUES (:name, :phone, :email, :address) RETURNING id'
        );
        $stmt->execute([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE customers SET name = :name, phone = :phone, email = :email, address = :address WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}

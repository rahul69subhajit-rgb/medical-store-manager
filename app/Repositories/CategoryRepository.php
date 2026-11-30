<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CategoryRepository
{
    /** @return array<int, array<string, mixed>> */
    public static function active(): array
    {
        return Database::pdo()->query(
            'SELECT id, name FROM categories WHERE is_active = true ORDER BY name'
        )->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== '' ? 'WHERE name ILIKE :search' : '';
        $params = $search !== '' ? ['search' => '%' . $search . '%'] : [];
        $count = $pdo->prepare("SELECT COUNT(*) FROM categories {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $sql = "SELECT c.*, (SELECT COUNT(*) FROM medicines m WHERE m.category_id = c.id) AS medicine_count
                FROM categories c {$where} ORDER BY c.name LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function create(string $name, string $description): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO categories (name, description) VALUES (:name, :description) RETURNING id'
        );
        $stmt->execute(['name' => $name, 'description' => $description]);
        return (int) $stmt->fetchColumn();
    }

    public static function update(int $id, string $name, string $description, bool $active): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE categories SET name = :name, description = :description, is_active = :active WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description,
            'active' => $active ? 1 : 0,
        ]);
    }

    public static function deactivate(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE categories SET is_active = false WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}

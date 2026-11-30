<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class UserRepository
{
    /** @return array<string, mixed>|null */
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT id, name, email, role, is_active, animations_enabled, last_login_at, created_at
             FROM users ORDER BY name'
        )->fetchAll();
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== '' ? 'WHERE name ILIKE :search OR email ILIKE :search2' : '';
        $params = [];
        if ($search !== '') {
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }
        $count = $pdo->prepare("SELECT COUNT(*) FROM users {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT id, name, email, role, is_active, last_login_at, created_at
             FROM users {$where} ORDER BY name LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function create(string $name, string $email, string $password, string $role): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :hash, :role) RETURNING id'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'hash' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $sql = 'UPDATE users SET name = :name, email = :email, role = :role, is_active = :active';
        $params = [
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'active' => $data['is_active'] ? 1 : 0,
        ];
        if (!empty($data['password'])) {
            $sql .= ', password_hash = :hash';
            $params['hash'] = password_hash((string) $data['password'], PASSWORD_BCRYPT);
        }
        $sql .= ' WHERE id = :id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
    }

    public static function updatePassword(int $id, string $hash): void
    {
        $stmt = Database::pdo()->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $stmt->execute(['hash' => $hash, 'id' => $id]);
    }

    public static function setAnimations(int $id, bool $enabled): void
    {
        $stmt = Database::pdo()->prepare('UPDATE users SET animations_enabled = :enabled WHERE id = :id');
        $stmt->execute(['enabled' => $enabled ? 1 : 0, 'id' => $id]);
    }

    public static function touchLogin(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countAdmins(): int
    {
        return (int) Database::pdo()->query(
            "SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = true"
        )->fetchColumn();
    }
}

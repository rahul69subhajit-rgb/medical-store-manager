<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ActivityRepository
{
    /**
     * @param array<string, mixed>|null $details
     */
    public static function log(
        ?int $userId,
        string $action,
        string $entityType = '',
        ?int $entityId = null,
        ?array $details = null
    ): void {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, ip_address)
             VALUES (:user, :action, :entity, :entity_id, :details, :ip)'
        );
        $stmt->execute([
            'user' => $userId,
            'action' => $action,
            'entity' => $entityType,
            'entity_id' => $entityId,
            'details' => $details === null ? null : json_encode($details, JSON_THROW_ON_ERROR),
            'ip' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
        ]);
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== '' ? 'WHERE a.action ILIKE :search OR u.name ILIKE :search2' : '';
        $params = [];
        if ($search !== '') {
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }
        $count = $pdo->prepare(
            "SELECT COUNT(*) FROM activity_logs a LEFT JOIN users u ON u.id = a.user_id {$where}"
        );
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT a.id, a.action, a.entity_type, a.entity_id, a.details, a.ip_address,
                    a.created_at, u.name AS user_name
             FROM activity_logs a LEFT JOIN users u ON u.id = a.user_id
             {$where} ORDER BY a.created_at DESC, a.id DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }
}

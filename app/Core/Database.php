<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Singleton PDO connection to NeonDB (serverless PostgreSQL).
 *
 * The DSN always requests TLS (sslmode=require) and, when DB_ENDPOINT_ID is
 * set, passes options=--endpoint=<id> so SNI routing works with older libpq
 * builds such as the one bundled with XAMPP.
 */
final class Database
{
    private static ?PDO $pdo = null;

    private function __construct()
    {
    }

    /**
     * @throws PDOException when the connection fails
     */
    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = Env::get('DB_HOST');
        $db = Env::get('DB_NAME');
        $user = Env::get('DB_USER');
        $password = Env::get('DB_PASSWORD');

        if ($host === null || $db === null || $user === null || $password === null) {
            throw new RuntimeException('Database credentials are missing from the environment.');
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
            $host,
            Env::get('DB_PORT', '5432'),
            $db,
            Env::get('DB_SSLMODE', 'require')
        );

        $endpoint = Env::get('DB_ENDPOINT_ID');
        if ($endpoint !== null && $endpoint !== '') {
            // Plain endpoint= form: the --endpoint= form is not recognised when
            // passed through PDO pgsql, and URL encoding breaks the parser.
            $dsn .= sprintf(';options=endpoint=%s', $endpoint);
        }

        self::$pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);

        self::$pdo->exec("SET TIME ZONE 'UTC'");

        return self::$pdo;
    }

    /**
     * Runs a callback inside a database transaction, rolling back on any
     * exception and rethrowing afterwards.
     *
     * @template T
     * @param callable(PDO): T $callback
     * @return T
     */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function disconnect(): void
    {
        self::$pdo = null;
    }
}

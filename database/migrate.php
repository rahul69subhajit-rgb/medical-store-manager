<?php

declare(strict_types=1);

/**
 * MediStock setup script.
 *
 * Creates the PostgreSQL schema on NeonDB and, on a fresh database, loads the
 * seed data including the default admin account.
 *
 * Usage (from the project root):
 *   php database/migrate.php          create schema if missing, seed if empty
 *   php database/migrate.php --fresh  drop everything, recreate, reseed
 */

use App\Core\Database;
use App\Core\Env;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script may only be run from the command line.\n");
}

require dirname(__DIR__) . '/app/bootstrap.php';

$fresh = in_array('--fresh', $argv, true);

try {
    $pdo = Database::pdo();
} catch (Throwable $e) {
    fwrite(STDERR, "Connection failed: {$e->getMessage()}\n");
    fwrite(STDERR, "Check your .env DB_HOST, DB_USER, DB_PASSWORD and DB_ENDPOINT_ID values.\n");
    exit(1);
}

$host = Env::get('DB_HOST', '?');
echo "Connected to NeonDB: {$host}\n";

$usersExists = (bool) $pdo->query("SELECT to_regclass('public.users') IS NOT NULL")->fetchColumn();

if ($usersExists && !$fresh) {
    echo "Schema already present, skipping schema creation.\n";
} else {
    if (!$usersExists) {
        echo "No schema found, creating it now (pass --fresh to force a rebuild).\n";
    } else {
        echo "--fresh given, dropping and recreating schema.\n";
    }
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    if ($schemaSql === false || trim($schemaSql) === '') {
        fwrite(STDERR, "schema.sql is missing or empty.\n");
        exit(1);
    }
    $pdo->exec($schemaSql);
    echo "Schema created: 14 tables, indexes, triggers.\n";
}

$animationColumnExists = (bool) $pdo->query(
    "SELECT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_schema = 'public' AND table_name = 'users'
          AND column_name = 'animations_enabled'
    )"
)->fetchColumn();
if (!$animationColumnExists) {
    $pdo->exec('ALTER TABLE users ADD COLUMN animations_enabled BOOLEAN NOT NULL DEFAULT TRUE');
    echo "Added animations_enabled column to users.\n";
}

$userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

if ($userCount > 0) {
    echo "Users already exist ({$userCount} found), skipping seed.\n";
    echo "Run with --fresh to rebuild everything from scratch.\n";
    exit(0);
}

$seedSql = file_get_contents(__DIR__ . '/seed.sql');
if ($seedSql === false || trim($seedSql) === '') {
    fwrite(STDERR, "seed.sql is missing or empty.\n");
    exit(1);
}

$pdo->exec($seedSql);
echo "Seed data loaded.\n\n";

$tables = [
    'users', 'settings', 'categories', 'suppliers', 'customers', 'medicines',
    'purchases', 'purchase_items', 'stock_batches', 'sales', 'sale_items',
    'stock_adjustments', 'activity_logs', 'login_attempts',
];

echo "Row counts:\n";
foreach ($tables as $table) {
    $count = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    printf("  %-18s %d\n", $table, $count);
}

echo "\nDefault admin login:\n";
echo "  Email:    admin@medistock.com\n";
echo "  Password: admin@123\n";
echo "  (stored as a bcrypt hash, change it after first login)\n";
echo "Setup complete.\n";

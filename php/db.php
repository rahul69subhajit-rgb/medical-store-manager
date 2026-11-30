<?php
$host = '127.0.0.1';
$dbName = 'medical_store';
$dbUser = 'root';
$dbPass = '';

function ensureDatabaseReady(): PDO {
    global $host, $dbName, $dbUser, $dbPass;

    $serverDsn = "mysql:host={$host};charset=utf8mb4";
    $serverPdo = new PDO($serverDsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host={$host};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if ($tableExists === false) {
        $sqlFile = __DIR__ . '/../database/database.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            $statements = preg_split('/;\s*(?:\r?\n|$)/', $sql);
            foreach ($statements as $statement) {
                $trimmed = trim($statement);
                if ($trimmed === '') {
                    continue;
                }
                $pdo->exec($trimmed);
            }
        }
    }

    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount === 0) {
        $defaultUsers = [
            ['admin', 'Admin@123', 'Admin User', 'admin@medicalstore.com', '9876543210', 'Admin'],
            ['pharmacist', 'Pharma@123', 'Pharmacist User', 'pharmacist@medicalstore.com', '9988776655', 'Pharmacist'],
            ['sales', 'Sales@123', 'Sales User', 'sales@medicalstore.com', '9898989898', 'Sales Staff'],
        ];

        $insert = $pdo->prepare('INSERT INTO users (username, password, full_name, email, phone, role, status) VALUES (?, ?, ?, ?, ?, ?, "Active")');
        foreach ($defaultUsers as $user) {
            $insert->execute([$user[0], password_hash($user[1], PASSWORD_DEFAULT), $user[2], $user[3], $user[4], $user[5]]);
        }
    }

    return $pdo;
}

try {
    $pdo = ensureDatabaseReady();
} catch (PDOException $e) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['error'] = 'Database is not ready. Please start MySQL in XAMPP and reload this page.';
    header('Location: /MedicalStoreManagement/index.php');
    exit();
}

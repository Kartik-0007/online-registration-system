<?php
declare(strict_types=1);
/*
 * Local setup: copy config/database.example.php to config/database.php
 * and set your MySQL credentials. Never commit real production credentials.
 */
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'Registration';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'MYSQLPUTTUR@2026';
$charset = 'utf8mb4';
$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', 'submit.php')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>false,'message'=>'Database connection failed. Check config/database.php.']);
    } else {
        echo 'Database connection failed. Check config/database.php and import database/Registration.sql.';
    }
    exit;
}

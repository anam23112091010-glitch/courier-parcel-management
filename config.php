<?php
/**
 * Courier & Parcel Management System
 * Main configuration file
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Dhaka');

// Helper to read environment variables reliably
$env = static function (string $key, string $default = ''): string {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return trim((string)$val);
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return trim((string)$_ENV[$key]);
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return trim((string)$_SERVER[$key]);
    }
    return $default;
};

// ---------- Database settings ----------
$host = $env('MYSQLHOST') ?: $env('DB_HOST') ?: 'localhost';
$port = $env('MYSQLPORT') ?: $env('DB_PORT') ?: '3306';
$db   = $env('MYSQLDATABASE') ?: $env('DB_NAME') ?: 'courier_db';
$user = $env('MYSQLUSER') ?: $env('DB_USER') ?: 'root';
$pass = $env('MYSQLPASSWORD') ?: $env('DB_PASSWORD') ?: '';

$conn = mysqli_connect($host, $user, $pass, $db, (int)$port);

if (!$conn) {
    error_log("Database connection error: " . mysqli_connect_error());
    die("Database connection failed. Please check server configuration.");
}

mysqli_set_charset($conn, "utf8mb4");

// ---------- Auto-detect base URL ----------
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$appRoot = str_replace('\\', '/', __DIR__);
define('BASE_URL', rtrim(str_replace($docRoot, '', $appRoot), '/'));

// ---------- PDO connection ----------
try {
    $pdo = new PDO(
        'mysql:host=' . $host . ';port=' . (int)$port . ';dbname=' . $db . ';charset=utf8mb4',
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $ex) {
    error_log('PDO database connection error: ' . $ex->getMessage());
    die('<h3 style="font-family:sans-serif;color:#b91c1c">Database connection failed.</h3>'
      . '<p style="font-family:sans-serif">Please check the database service and environment variables.</p>');
}

require_once __DIR__ . '/includes/functions.php';

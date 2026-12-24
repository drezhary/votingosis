<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

/** @var array<string, mixed> $config */
$config = require BASE_PATH . '/config/app.php';

if (!empty($config['debug'])) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED);
}

$dbConfigFile = BASE_PATH . '/config/database.php';
if (!file_exists($dbConfigFile)) {
    http_response_code(500);
    exit('File config/database.php belum dibuat. Salin dari config/database.example.php terlebih dahulu.');
}
$dbConfig = require $dbConfigFile;

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once BASE_PATH . '/app/helpers/url.php';
require_once BASE_PATH . '/app/helpers/view.php';
require_once BASE_PATH . '/app/helpers/flash.php';
require_once BASE_PATH . '/app/helpers/csrf.php';
require_once BASE_PATH . '/app/helpers/auth.php';
require_once BASE_PATH . '/app/helpers/upload.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(
        $dbConfig['host'],
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['database'],
        (int) $dbConfig['port']
    );
    mysqli_set_charset($conn, $dbConfig['charset'] ?? 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    if (!empty($config['debug'])) {
        exit('Koneksi database gagal: ' . $e->getMessage());
    }
    exit('Koneksi database gagal. Silakan hubungi administrator.');
}

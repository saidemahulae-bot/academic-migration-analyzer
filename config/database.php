<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

$localConfigFile = __DIR__ . '/local.php';
$dbConfig = is_file($localConfigFile) ? require $localConfigFile : [
    'host' => '127.0.0.1',
    'dbname' => 'academic_migration',
    'username' => 'root',
    'password' => '',
];

try {
    $pdo = new PDO(
        "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset=utf8mb4",
        $dbConfig['username'],
        $dbConfig['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/local.php dan pastikan database sudah diimpor.');
}

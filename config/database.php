<?php
// config/database.php
// =====================================================
// KONFIGURASI DATABASE — Membaca dari file .env
// =====================================================

// Baca .env file
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $_ENV[trim($parts[0])] = trim($parts[1]);
        }
    }
}

$host   = $_ENV['DB_HOST']   ?? '127.0.0.1';
$port   = $_ENV['DB_PORT']   ?? '3306';
$dbname = $_ENV['DB_NAME']   ?? 'coffee_catalog';
$user   = $_ENV['DB_USER']   ?? 'root';
$pass   = $_ENV['DB_PASS']   ?? '';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// SSL hanya jika diperlukan (untuk Aiven/cloud)
$sslCa = $_ENV['DB_SSL_CA'] ?? '';
if (!empty($sslCa) && file_exists(__DIR__ . '/../' . $sslCa)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . '/../' . $sslCa;
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Database connection failed: ' . $e->getMessage());
    echo json_encode([
        'status'  => 'error',
        'message' => 'Koneksi database gagal. Hubungi administrator.'
    ]);
    exit;
}
?>

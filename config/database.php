<?php
// config/database.php

// Membaca kredensial dari environment variable (Vercel env)
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$ssl_ca = getenv('DB_SSL_CA'); // Sertifikat CA untuk Aiven

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Opsi SSL (Wajib untuk Aiven MySQL)
if (!empty($ssl_ca)) {
    // Pada Vercel, kita bisa mengatur path ini agar mengarah ke file ca.pem
    // Pastikan path sesuai dengan tempat Anda menaruh file ca.pem di repo
    $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . '/../' . $ssl_ca;
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Koneksi database gagal',
        'message' => 'Cek konfigurasi DB Aiven dan pastikan environment variables ter-set dengan benar.',
        'detail_error' => $e->getMessage()
    ]);
    exit;
}
?>

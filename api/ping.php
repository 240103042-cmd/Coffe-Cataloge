<?php
// api/ping.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Menyertakan file konfigurasi database
require_once __DIR__ . '/../config/database.php';

try {
    // Mengeksekusi query ringan untuk test koneksi
    $stmt = $pdo->query("SELECT 1 as is_alive");
    $result = $stmt->fetch();
    
    if ($result['is_alive'] == 1) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Berhasil terkoneksi ke Aiven MySQL dengan SSL!',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    } else {
        throw new Exception("Query test gagal dieksekusi.");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal: ' . $e->getMessage()
    ]);
}
?>

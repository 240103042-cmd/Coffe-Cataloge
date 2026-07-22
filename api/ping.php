<?php
// api/ping.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT 1 as is_alive");
    $result = $stmt->fetch();
    
    if ($result['is_alive'] == 1) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Database terkoneksi!',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    } else {
        throw new Exception("Query test gagal.");
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log('Ping failed: ' . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal.'
    ]);
}
?>

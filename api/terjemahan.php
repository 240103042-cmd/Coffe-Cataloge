<?php
// api/terjemahan.php
// Endpoint: GET /api/terjemahan.php          -> list semua terjemahan kopi
// Endpoint: GET /api/terjemahan.php?id=X     -> ambil 1 terjemahan berdasarkan id_api

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Method Not Allowed. Endpoint ini hanya menerima GET.',
        'data'    => null
    ]);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    // --- GET by id_api ---
    if (isset($_GET['id'])) {
        $id_api = $_GET['id'];

        // Validasi: id harus numerik
        if (!is_numeric($id_api) || intval($id_api) <= 0) {
            http_response_code(400);
            echo json_encode([
                'status'  => 'error',
                'message' => 'Parameter id tidak valid. Harus berupa angka positif.',
                'data'    => null
            ]);
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM terjemahan_kopi WHERE id_api = ?");
        $stmt->execute([intval($id_api)]);
        $data = $stmt->fetch();

        if ($data) {
            echo json_encode([
                'status'  => 'success',
                'message' => 'Data terjemahan berhasil ditemukan.',
                'data'    => $data
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'status'  => 'error',
                'message' => 'Terjemahan untuk id_api=' . intval($id_api) . ' tidak ditemukan.',
                'data'    => null
            ]);
        }

    // --- GET semua ---
    } else {
        $stmt = $pdo->query("SELECT * FROM terjemahan_kopi ORDER BY id_api ASC");
        $data = $stmt->fetchAll();

        echo json_encode([
            'status'  => 'success',
            'message' => 'Berhasil mengambil semua data terjemahan.',
            'data'    => $data
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    error_log('Terjemahan error: ' . $e->getMessage());
    echo json_encode([
        'status'  => 'error',
        'message' => 'Terjadi kesalahan pada server. Silakan coba lagi nanti.',
        'data'    => null
    ]);
}
?>

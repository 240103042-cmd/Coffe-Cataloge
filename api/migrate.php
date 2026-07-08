<?php
// api/migrate.php
// Script untuk membuat tabel secara otomatis di database Aiven

require_once __DIR__ . '/../config/database.php';

try {
    // Membaca isi file schema.sql
    $sql = file_get_contents(__DIR__ . '/../sql/schema.sql');
    
    // Mengeksekusi query
    $pdo->exec($sql);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Database berhasil di-setup! Tabel terjemahan_kopi dan favorit telah dibuat.'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal setup database: ' . $e->getMessage()
    ]);
}
?>

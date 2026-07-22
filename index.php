<?php
// index.php - Halaman informasi API Coffee Catalog
header("Content-Type: application/json; charset=UTF-8");

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];

echo json_encode([
    'name'    => 'Coffee Catalog API',
    'version' => '1.0.0',
    'status'  => 'online',
    'author'  => 'Coffee Catalog Project - Universitas Duta Bangsa',
    'endpoints' => [
        'auth'       => "$base_url/api/auth.php?action=login  (POST)",
        'register'   => "$base_url/api/auth.php?action=register  (POST)",
        'terjemahan' => "$base_url/api/terjemahan.php  (GET)",
        'favorit'    => "$base_url/api/favorit.php  (GET/POST/PUT/DELETE)",
        'ping'       => "$base_url/api/ping.php  (GET)",
    ]
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

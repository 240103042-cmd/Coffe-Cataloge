<?php
// api/auth.php
// Endpoint untuk Login dan Register pengguna
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../config/database.php';

try {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    $data = json_decode(file_get_contents("php://input"));
    
    if (!$data || empty($data->username) || empty($data->password)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Username dan password harus diisi."]);
        exit();
    }

    $username = trim($data->username);
    $password = $data->password;

    if ($action === 'register') {
        // Cek apakah username sudah ada
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->rowCount() > 0) {
            http_response_code(409);
            echo json_encode(["status" => "error", "message" => "Username sudah digunakan."]);
            exit();
        }

        // Hash password dan simpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        
        if ($stmt->execute([$username, $hashed_password])) {
            $user_id = $pdo->lastInsertId();
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "Registrasi berhasil", "user_id" => (int)$user_id, "username" => $username]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal registrasi."]);
        }
    } 
    else if ($action === 'login') {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "Login berhasil", "user_id" => (int)$user['id'], "username" => $user['username']]);
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Username atau password salah."]);
        }
    } 
    else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Aksi tidak valid (gunakan action=login atau action=register)."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Auth error: ' . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Terjadi kesalahan pada server. Silakan coba lagi nanti."]);
}
?>

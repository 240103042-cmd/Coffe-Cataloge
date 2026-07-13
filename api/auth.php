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
    $db = new Database();
    $conn = $db->getConnection();
    
    // Pastikan tabel users ada
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $action = isset($_GET['action']) ? $_GET['action'] : '';
    $data = json_decode(file_get_contents("php://input"));
    
    if (!$data || empty($data->username) || empty($data->password)) {
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Username dan password harus diisi."]);
        exit();
    }

    $username = trim($data->username);
    $password = $data->password;

    if ($action === 'register') {
        // Cek apakah username sudah ada
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->rowCount() > 0) {
            http_response_code(409);
            echo json_encode(["status" => false, "message" => "Username sudah digunakan."]);
            exit();
        }

        // Hash password dan simpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        
        if ($stmt->execute([$username, $hashed_password])) {
            $user_id = $conn->lastInsertId();
            http_response_code(201);
            echo json_encode(["status" => true, "message" => "Registrasi berhasil", "user_id" => $user_id, "username" => $username]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => false, "message" => "Gagal registrasi."]);
        }
    } 
    else if ($action === 'login') {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            http_response_code(200);
            echo json_encode(["status" => true, "message" => "Login berhasil", "user_id" => $user['id'], "username" => $user['username']]);
        } else {
            http_response_code(401);
            echo json_encode(["status" => false, "message" => "Username atau password salah."]);
        }
    } 
    else {
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Aksi tidak valid (gunakan action=login atau action=register)."]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database error: " . $e->getMessage()]);
}
?>

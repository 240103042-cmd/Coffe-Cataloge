<?php
// api/favorit.php
// Endpoint: GET    /api/favorit.php          -> list semua favorit
// Endpoint: POST   /api/favorit.php          -> tambah favorit baru
// Endpoint: PUT    /api/favorit.php?id=X     -> update catatan & rating
// Endpoint: DELETE /api/favorit.php?id=X     -> hapus favorit berdasarkan id

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

// --- Helper: kirim response JSON ---
function respond(int $code, string $status, string $message, $data = null): void {
    http_response_code($code);
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data
    ]);
    exit;
}

// --- Helper: validasi id dari query string ---
function getValidatedId(): int {
    if (!isset($_GET['id'])) {
        respond(400, 'error', 'Parameter id wajib disertakan di URL. Contoh: ?id=1');
    }
    $id = $_GET['id'];
    if (!is_numeric($id) || intval($id) <= 0) {
        respond(400, 'error', 'Parameter id tidak valid. Harus berupa angka positif.');
    }
    return intval($id);
}

// Pastikan tabel favorit memiliki kolom user_id (Migration on the fly)
try {
    $pdo->exec("ALTER TABLE favorit ADD COLUMN user_id INT DEFAULT 0 AFTER id");
} catch (Exception $e) {
    // Abaikan error jika kolom sudah ada
}

// Helper: ambil user_id dari request (GET params atau POST/PUT body)
function getUserId($method, $input = null) {
    if ($method === 'GET') {
        return isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    }
    return isset($input['user_id']) ? intval($input['user_id']) : 0;
}

try {
    switch ($method) {

        // =============================================
        // GET - List semua favorit
        // =============================================
        case 'GET':
            $user_id = getUserId('GET');
            $stmt = $pdo->prepare("SELECT * FROM favorit WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user_id]);
            $data = $stmt->fetchAll();
            respond(200, 'success', 'Berhasil mengambil semua data favorit.', $data);
            break;

        // =============================================
        // POST - Tambah favorit baru
        // Body: { "id_api": int, "nama": string, "image": string (opsional) }
        // =============================================
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);

            // Validasi field wajib
            if (empty($input['id_api']) || empty($input['nama'])) {
                respond(400, 'error', 'Field id_api dan nama wajib diisi.');
            }
            if (!is_numeric($input['id_api']) || intval($input['id_api']) <= 0) {
                respond(400, 'error', 'Field id_api harus berupa angka positif.');
            }

            $id_api = intval($input['id_api']);
            $user_id = getUserId('POST', $input);
            $nama   = trim($input['nama']);
            $image  = isset($input['image']) ? trim($input['image']) : null;

            // Cek apakah id_api sudah ada di favorit untuk user ini
            $check = $pdo->prepare("SELECT id FROM favorit WHERE id_api = ? AND user_id = ?");
            $check->execute([$id_api, $user_id]);
            if ($check->fetch()) {
                respond(409, 'error', 'Kopi dengan id_api=' . $id_api . ' sudah ada di daftar favorit.');
            }

            $stmt = $pdo->prepare(
                "INSERT INTO favorit (user_id, id_api, nama, image) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$user_id, $id_api, $nama, $image]);
            $newId = $pdo->lastInsertId();

            respond(201, 'success', 'Favorit berhasil ditambahkan.', ['id' => $newId]);
            break;

        // =============================================
        // PUT - Update catatan & rating favorit
        // URL: /api/favorit.php?id=X
        // Body: { "catatan": string, "rating": int (1-5) }
        // =============================================
        case 'PUT':
            $id    = getValidatedId();
            $input = json_decode(file_get_contents('php://input'), true);

            // Validasi: setidaknya salah satu field harus ada
            if (!isset($input['catatan']) && !isset($input['rating'])) {
                respond(400, 'error', 'Minimal satu field harus diisi: catatan atau rating.');
            }

            // Validasi rating jika ada
            if (isset($input['rating'])) {
                $rating = intval($input['rating']);
                if ($rating < 1 || $rating > 5) {
                    respond(400, 'error', 'Rating harus berupa angka antara 1 sampai 5.');
                }
            } else {
                // Ambil nilai rating lama jika tidak diupdate
                $cur  = $pdo->prepare("SELECT rating, catatan FROM favorit WHERE id = ?");
                $cur->execute([$id]);
                $row  = $cur->fetch();
                if (!$row) {
                    respond(404, 'error', 'Data favorit dengan id=' . $id . ' tidak ditemukan.');
                }
                $rating = $row['rating'];
            }

            $catatan = isset($input['catatan']) ? trim($input['catatan']) : null;

            // Cek dulu apakah id ada
            $exists = $pdo->prepare("SELECT id FROM favorit WHERE id = ?");
            $exists->execute([$id]);
            if (!$exists->fetch()) {
                respond(404, 'error', 'Data favorit dengan id=' . $id . ' tidak ditemukan.');
            }

            $stmt = $pdo->prepare(
                "UPDATE favorit SET catatan = ?, rating = ? WHERE id = ?"
            );
            $stmt->execute([$catatan, $rating, $id]);

            respond(200, 'success', 'Data favorit dengan id=' . $id . ' berhasil diupdate.');
            break;

        // =============================================
        // DELETE - Hapus favorit berdasarkan id
        // URL: /api/favorit.php?id=X
        // =============================================
        case 'DELETE':
            $id = getValidatedId();

            // Cek dulu apakah id ada
            $exists = $pdo->prepare("SELECT id FROM favorit WHERE id = ?");
            $exists->execute([$id]);
            if (!$exists->fetch()) {
                respond(404, 'error', 'Data favorit dengan id=' . $id . ' tidak ditemukan.');
            }

            $stmt = $pdo->prepare("DELETE FROM favorit WHERE id = ?");
            $stmt->execute([$id]);

            respond(200, 'success', 'Data favorit dengan id=' . $id . ' berhasil dihapus.');
            break;

        default:
            respond(405, 'error', 'Method Not Allowed. Endpoint ini hanya menerima GET, POST, PUT, DELETE.');
    }

} catch (PDOException $e) {
    respond(500, 'error', 'Kesalahan pada server: ' . $e->getMessage());
}
?>

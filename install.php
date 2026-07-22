<?php
// Proteksi: hanya bisa diakses dari localhost
$allowed_ips = ['127.0.0.1', '::1'];
if (!in_array($_SERVER['REMOTE_ADDR'], $allowed_ips)) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya bisa diakses dari server.']);
    exit;
}
// install.php
// ============================================================
// SKRIP SETUP OTOMATIS DATABASE - JALANKAN SEKALI DI BROWSER
// ============================================================
// Akses via browser: http://ip-vps-anda/install.php
// HAPUS FILE INI setelah setup selesai untuk keamanan!
// ============================================================

header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Coffee Catalog - Setup Database</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; background: #f5f5f5; }
        h1   { color: #6F4E37; }
        .ok  { color: green; font-weight: bold; }
        .err { color: red;   font-weight: bold; }
        pre  { background: #222; color: #0f0; padding: 15px; border-radius: 8px; overflow-x: auto; }
        .box { background: white; padding: 20px; border-radius: 8px; margin: 15px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .warn{ background: #fff3cd; border-left: 5px solid #ffc107; padding: 12px 16px; margin: 15px 0; border-radius: 4px; }
    </style>
</head>
<body>
<h1>☕ Coffee Catalog - Setup Database</h1>
<div class="warn">⚠️ <strong>PENTING:</strong> Hapus file <code>install.php</code> ini setelah setup selesai!</div>

<?php
$steps = [];

// ---- Load konfigurasi database ----
require_once __DIR__ . '/config/database.php';

// ---- Buat tabel users ----
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        username   VARCHAR(50) UNIQUE NOT NULL,
        password   VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $steps[] = ['ok', 'Tabel <b>users</b> berhasil dibuat / sudah ada.'];
} catch (PDOException $e) {
    $steps[] = ['err', 'Gagal membuat tabel users: ' . $e->getMessage()];
}

// ---- Buat tabel terjemahan_kopi ----
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS terjemahan_kopi (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        id_api       INT NOT NULL,
        nama_asli    VARCHAR(255) NOT NULL,
        deskripsi_id TEXT,
        created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $steps[] = ['ok', 'Tabel <b>terjemahan_kopi</b> berhasil dibuat / sudah ada.'];
} catch (PDOException $e) {
    $steps[] = ['err', 'Gagal membuat tabel terjemahan_kopi: ' . $e->getMessage()];
}

// ---- Buat tabel favorit (dengan user_id) ----
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS favorit (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        user_id    INT NOT NULL DEFAULT 0,
        id_api     INT NOT NULL,
        nama       VARCHAR(255) NOT NULL,
        image      VARCHAR(500),
        catatan    TEXT NULL,
        rating     INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $steps[] = ['ok', 'Tabel <b>favorit</b> berhasil dibuat / sudah ada.'];
} catch (PDOException $e) {
    $steps[] = ['err', 'Gagal membuat tabel favorit: ' . $e->getMessage()];
}

// ---- Seed data terjemahan ----
$seeds = [
    [1,  'Black',           'Kopi hitam murni tanpa campuran susu atau pemanis tambahan.'],
    [2,  'Latte',           'Espresso dengan tambahan susu panas dan sedikit busa susu di atasnya.'],
    [3,  'Cappuccino',      'Kopi espresso yang dicampur susu panas dan busa susu tebal di bagian atas.'],
    [4,  'Americano',       'Espresso yang diencerkan dengan air panas, menghasilkan rasa lebih ringan.'],
    [5,  'Espresso',        'Kopi pekat yang diseduh dengan tekanan tinggi, disajikan dalam porsi kecil.'],
    [6,  'Flat White',      'Mirip latte tetapi dengan lapisan susu yang lebih tipis dan rasa espresso lebih kuat.'],
    [7,  'Mocha',           'Perpaduan espresso, susu panas, dan sirup cokelat yang manis dan kaya rasa.'],
    [8,  'Macchiato',       'Espresso dengan sedikit sentuhan susu berbusa di atasnya.'],
    [9,  'Irish',           'Kopi panas yang dicampur dengan whiskey Irlandia dan krim kocok di atasnya.'],
    [10, 'Iced Black',      'Kopi hitam pekat yang disajikan dingin di atas es batu.'],
    [11, 'Iced Latte',      'Espresso dan susu segar yang disajikan dingin dengan es batu.'],
    [12, 'Iced Cappuccino', 'Cappuccino versi dingin dengan es, susu, dan busa susu.'],
    [13, 'Iced Americano',  'Americano yang disajikan dingin dan menyegarkan.'],
    [14, 'Iced Espresso',   'Espresso kuat yang disajikan langsung di atas es batu.'],
    [15, 'Iced Flat White',  'Flat white versi dingin yang creamy dan smooth.'],
    [16, 'Iced Mocha',      'Mocha dingin yang manis dengan perpaduan cokelat dan kopi.'],
    [17, 'Iced Macchiato',  'Macchiato dingin dengan lapisan susu dan espresso yang indah.'],
    [18, 'Iced Irish',      'Irish coffee versi dingin yang menyegarkan.'],
];

$seeded = 0;
try {
    $stmt = $pdo->prepare("INSERT IGNORE INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES (?, ?, ?)");
    foreach ($seeds as $row) {
        $stmt->execute($row);
        $seeded += $stmt->rowCount();
    }
    $steps[] = ['ok', "Seeding terjemahan kopi: <b>$seeded baris baru</b> berhasil dimasukkan."];
} catch (PDOException $e) {
    $steps[] = ['err', 'Gagal seeding terjemahan: ' . $e->getMessage()];
}

// ---- Tampilkan hasil ----
echo '<div class="box"><h2>Hasil Setup</h2>';
foreach ($steps as $s) {
    echo '<p><span class="' . $s[0] . '">' . ($s[0] === 'ok' ? '✅' : '❌') . '</span> ' . $s[1] . '</p>';
}
echo '</div>';

// ---- Cek semua tabel ----
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo '<div class="box"><h2>Tabel di Database</h2><pre>' . implode("\n", $tables) . '</pre></div>';

echo '<div class="warn">✅ Setup selesai! Silakan hapus file <code>install.php</code> dari server sekarang untuk keamanan.</div>';
?>
</body>
</html>

<?php
// Proteksi: hanya bisa diakses dari localhost
$allowed_ips = ['127.0.0.1', '::1'];
if (!in_array($_SERVER['REMOTE_ADDR'], $allowed_ips)) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya bisa diakses dari server.']);
    exit;
}
// api/seed_terjemahan.php
// Script untuk menambahkan terjemahan bahasa Indonesia untuk SEMUA kopi
// ID disesuaikan dengan data ASLI dari sampleapis.com/coffee

require_once __DIR__ . '/../config/database.php';

try {
    // ============================================================
    // HOT COFFEE — ID berdasarkan data asli dari sampleapis.com
    // ============================================================
    $hotCoffees = [
        [2,    'Latte',             'Perpaduan lembut espresso dengan steamed milk yang creamy, ditutup lapisan microfoam tipis. Pilihan favorit bagi yang suka rasa kopi ringan dan halus.'],
        [3,    'Caramel Latte',     'Latte dengan siraman sirup karamel yang memberikan rasa manis alami dan creamy. Pilihan sempurna bagi pecinta kopi dengan sentuhan manis.'],
        [7,    'Macchiato',         'Espresso dengan sentuhan foam di atasnya. Namanya berarti "bertanda" dalam bahasa Italia, menggambarkan noda foam di permukaan kopi.'],
        [8,    'Classic Cappuccino','Ikon kopi asal Italia dengan komposisi seimbang antara espresso, steamed milk, dan foam tebal — creamy di setiap tegukan.'],
        [11,   'Matcha Latte',      'Minuman sehat berbahan dasar bubuk matcha pilihan yang dipadukan dengan susu segar. Rasa unik, sedikit pahit, dan segar alami.'],
        [13,   'Svart Te',          'Teh hitam klasik asal Tiongkok yang kaya aroma. Bisa disajikan polos atau dengan perasa buah — cocok menemani hari-hari santai.'],
        [14,   'Islatte',           'Latte versi dingin: espresso berpadu susu dingin dan es batu yang menyegarkan. Dikenal juga sebagai café latte iced.'],
        [15,   'Islatte Mocha',     'Perpaduan latte dan mocha dalam sajian dingin — kombinasi cokelat dan kopi yang memanjakan bagi pencinta minuman iced.'],
        [16,   'Frapino Caramel',   'Minuman kopi blended dengan topping whipped cream dan saus karamel. Sempurna dinikmati saat hari-hari panas yang terik.'],
        [17,   'Frapino Mocka',     'Versi blended mocha dengan whipped cream di atasnya — bayangkan milkshake cokelat bertemu kopi dalam satu gelas.'],
        [18,   'Affogato al Caffè', 'Dessert kopi khas Italia: satu scoop gelato vanilla yang disiram shot espresso panas. Perpaduan panas dan dingin yang terasa mewah.'],
        [19,   'Frozen Lemonade',   'Minuman segar musim panas: perpaduan air lemon segar, es, dan sedikit gula yang menghasilkan rasa asam-manis menyegarkan.'],
        [999,  'Flat White',        'Serupa latte namun dengan susu lebih sedikit dan tekstur microfoam yang lebih halus dan velvety, membuat rasa espresso lebih terasa.'],
        [1000, 'Caramel Macchiato', 'Susu kukus bercita rasa vanilla yang ditandai dengan shot espresso panas, lalu diselesaikan dengan drizzle karamel yang khas.'],
    ];

    // ============================================================
    // ICED COFFEE — ID dan nama sesuai data asli sampleapis.com/coffee/iced
    // ============================================================
    $icedCoffees = [
        [1, 'Iced Coffee',   'Kopi yang diseduh panas lalu didinginkan dengan es batu — segar, ringan, dan pas untuk cuaca panas. Bisa ditambah susu, krim, atau pemanis sesuai selera.'],
        [2, 'Iced Espresso', 'Shot espresso yang disajikan langsung di atas es batu. Bisa dinikmati polos atau dengan tambahan susu dan krim — sensasi dingin yang menyegarkan.'],
        [3, 'Cold Brew',     'Kopi yang direndam dalam air dingin selama 6–36 jam tergantung kekuatan yang diinginkan. Menghasilkan rasa halus, manis alami, dan rendah keasaman.'],
        [4, 'Frappuccino',   'Minuman kopi blended khas Starbucks yang disajikan dengan whipped cream dan sirup di atasnya. Manis, creamy, dan sangat menyegarkan.'],
        [5, 'Nitro',         'Cold brew yang diinfus dengan gelembung nitrogen, menghasilkan tekstur creamy menyerupai Guinness — disajikan langsung dari tap nitro.'],
        [6, 'Mazagran',      'Minuman kopi unik perpaduan espresso, lemon, gula, dan kadang rum. Kombinasi rasa yang tidak biasa namun sangat menyegarkan.'],
    ];

    // Hapus data terjemahan lama
    $pdo->exec("DELETE FROM terjemahan_kopi");

    $stmt = $pdo->prepare("INSERT INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES (?, ?, ?)");

    // Insert semua terjemahan HOT (id_api = id asli dari API)
    foreach ($hotCoffees as $coffee) {
        $stmt->execute($coffee);
    }

    // Insert semua terjemahan ICED
    // Karena hot dan iced BISA punya ID yang sama, iced menggunakan offset +10000
    // agar tidak bentrok di database, dan di Flutter kita lookup dengan offset yang sama
    foreach ($icedCoffees as $coffee) {
        $coffee[0] = $coffee[0] + 10000;
        $stmt->execute($coffee);
    }

    echo json_encode([
        'status'  => 'success',
        'message' => 'Berhasil menambahkan terjemahan untuk ' . count($hotCoffees) . ' kopi hot dan ' . count($icedCoffees) . ' kopi iced!',
        'total'   => count($hotCoffees) + count($icedCoffees),
        'hot_ids' => array_column($hotCoffees, 0),
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal seed terjemahan: ' . $e->getMessage()
    ]);
}
?>

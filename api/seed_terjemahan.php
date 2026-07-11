<?php
// api/seed_terjemahan.php
// Script untuk menambahkan terjemahan bahasa Indonesia untuk SEMUA kopi

require_once __DIR__ . '/../config/database.php';

try {
    // Data terjemahan lengkap untuk semua kopi HOT (id 1-20)
    $hotCoffees = [
        [1, 'Black', 'Kopi hitam murni yang diseduh tanpa campuran susu, krim, atau pemanis tambahan. Rasanya kuat dan khas.'],
        [2, 'Latte', 'Espresso dengan tambahan susu panas yang dikukus dan lapisan tipis busa susu di atasnya. Lembut dan creamy.'],
        [3, 'Cappuccino', 'Minuman espresso klasik Italia dengan proporsi seimbang antara espresso, susu kukus, dan busa susu yang tebal.'],
        [4, 'Americano', 'Espresso yang diencerkan dengan air panas, menghasilkan rasa yang mirip kopi saring namun dengan karakter espresso.'],
        [5, 'Espresso', 'Kopi pekat yang diseduh dengan tekanan tinggi. Menjadi dasar dari hampir semua minuman kopi modern.'],
        [6, 'Doppio', 'Dua shot espresso dalam satu sajian. Cocok untuk pecinta kopi yang menginginkan rasa lebih kuat dan intens.'],
        [7, 'Cortado', 'Espresso yang dicampur dengan susu kukus dalam proporsi seimbang 1:1, mengurangi keasaman tanpa menghilangkan rasa kopi.'],
        [8, 'Macchiato', 'Espresso yang diberi sedikit busa susu di atasnya. Nama macchiato berarti "bertanda" dalam bahasa Italia.'],
        [9, 'Mocha', 'Perpaduan espresso, susu kukus, dan cokelat. Cocok bagi yang menyukai rasa manis dengan sentuhan kopi.'],
        [10, 'Flat White', 'Mirip latte tetapi dengan proporsi susu lebih sedikit dan tekstur microfoam yang lebih halus dan velvety.'],
        [11, 'Lungo', 'Espresso yang diekstraksi lebih lama dengan air lebih banyak, menghasilkan rasa yang lebih ringan namun tetap aromatik.'],
        [12, 'Ristretto', 'Espresso yang diekstraksi dengan air lebih sedikit, menghasilkan shot yang sangat pekat, kaya, dan manis alami.'],
        [13, 'Irish Coffee', 'Kopi panas yang dicampur dengan wiski Irlandia, gula, dan lapisan krim kocok di atasnya. Minuman klasik dari Irlandia.'],
        [14, 'Affogato', 'Dessert kopi Italia: satu scoop es krim vanilla yang disiram dengan shot espresso panas. Sederhana tapi mewah.'],
        [15, 'Café au Lait', 'Kopi saring yang dicampur dengan susu panas dalam proporsi seimbang. Populer di Perancis sebagai minuman sarapan.'],
        [16, 'Turkish Coffee', 'Kopi yang diseduh dengan cara tradisional Turki menggunakan cezve. Bubutannya sangat halus dan disajikan tanpa disaring.'],
        [17, 'Vienna Coffee', 'Kopi hitam yang disajikan dengan whipped cream tebal di atasnya, berasal dari tradisi kedai kopi Wina, Austria.'],
        [18, 'Red Eye', 'Kopi saring biasa yang ditambahkan satu shot espresso untuk tambahan kafein ekstra. Cocok untuk yang butuh energi lebih.'],
        [19, 'Breve', 'Latte yang dibuat dengan half-and-half (campuran susu dan krim) sebagai pengganti susu biasa, menghasilkan tekstur lebih kaya.'],
        [20, 'Spiced Mocha', 'Mocha dengan tambahan rempah-rempah seperti kayu manis, pala, atau jahe. Hangat dan cocok untuk cuaca dingin.'],
    ];

    // Data terjemahan lengkap untuk semua kopi ICED (id 1-15)
    $icedCoffees = [
        [1, 'Iced Coffee', 'Kopi yang diseduh panas lalu didinginkan dengan es batu. Menyegarkan dan cocok untuk cuaca panas.'],
        [2, 'Iced Espresso', 'Shot espresso yang disajikan di atas es batu. Rasa kopi yang kuat dan menyegarkan sekaligus.'],
        [3, 'Cold Brew', 'Kopi yang diseduh dengan air dingin selama 12-24 jam. Menghasilkan rasa yang halus, manis alami, dan rendah asam.'],
        [4, 'Frappe', 'Minuman kopi dingin yang dicampur dengan es, susu, dan gula lalu diblender hingga berbusa. Populer di Yunani.'],
        [5, 'Iced Mocha', 'Perpaduan espresso, susu, cokelat, dan es batu. Minuman dingin yang manis dengan sentuhan kopi dan cokelat.'],
        [6, 'Iced Latte', 'Espresso yang dicampur dengan susu dingin dan es batu. Versi dingin dari latte klasik yang menyegarkan.'],
        [7, 'Iced Americano', 'Espresso yang diencerkan dengan air dingin dan es batu. Rasa kopi yang bersih dan tidak terlalu berat.'],
        [8, 'Iced Macchiato', 'Susu dingin dan es yang dituangi shot espresso dari atas, menciptakan efek gradasi warna yang cantik.'],
        [9, 'Iced Cappuccino', 'Cappuccino versi dingin dengan espresso, susu dingin, dan busa dingin di atasnya. Segar dan ringan.'],
        [10, 'Mazagran', 'Minuman kopi dingin bersejarah dari Aljazair yang dicampur dengan air lemon atau jeruk nipis. Unik dan menyegarkan.'],
        [11, 'Nitro Cold Brew', 'Cold brew yang diinfus dengan gas nitrogen, menghasilkan tekstur creamy seperti bir stout tanpa tambahan susu.'],
        [12, 'Japanese Iced Coffee', 'Kopi yang diseduh langsung di atas es batu menggunakan metode pour-over, mengunci aroma dan kesegaran secara instan.'],
        [13, 'Shakerato', 'Espresso yang dikocok dengan es dalam cocktail shaker hingga berbusa. Minuman kopi dingin khas Italia yang elegan.'],
        [14, 'Vietnamese Iced Coffee', 'Kopi Vietnam yang diseduh dengan phin filter, dicampur susu kental manis dan es. Manis, kuat, dan sangat nikmat.'],
        [15, 'Freddo Espresso', 'Espresso Yunani yang diblender dengan es hingga menghasilkan busa dingin yang lembut. Sangat populer di musim panas.'],
    ];

    // Hapus data terjemahan lama
    $pdo->exec("DELETE FROM terjemahan_kopi");

    // Insert semua terjemahan HOT
    $stmt = $pdo->prepare("INSERT INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES (?, ?, ?)");
    
    foreach ($hotCoffees as $coffee) {
        $stmt->execute($coffee);
    }

    // Insert semua terjemahan ICED (menggunakan id_api + 100 agar tidak bentrok dengan HOT)
    // Atau kita bisa pakai id_api yang sama karena nanti di Flutter kita lookup berdasarkan id
    foreach ($icedCoffees as $coffee) {
        // Iced coffee dari API menggunakan id yang sama (1-15)
        // Kita tambahkan offset 100 untuk membedakan dari hot coffee
        $coffee[0] = $coffee[0] + 100;
        $stmt->execute($coffee);
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Berhasil menambahkan terjemahan untuk ' . count($hotCoffees) . ' kopi hot dan ' . count($icedCoffees) . ' kopi iced!',
        'total' => count($hotCoffees) + count($icedCoffees)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal seed terjemahan: ' . $e->getMessage()
    ]);
}
?>

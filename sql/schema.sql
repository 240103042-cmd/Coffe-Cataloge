CREATE TABLE IF NOT EXISTS terjemahan_kopi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_api INT NOT NULL,
    nama_asli VARCHAR(255) NOT NULL,
    deskripsi_id TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS favorit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_api INT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    image VARCHAR(255),
    catatan TEXT NULL,
    rating INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert contoh data awal (Seeding)
INSERT INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES 
(1, 'Black', 'Kopi hitam murni tanpa campuran susu atau pemanis tambahan.'),
(2, 'Latte', 'Espresso dengan tambahan susu panas dan sedikit busa susu di atasnya.');

INSERT INTO favorit (id_api, nama, image, catatan, rating) VALUES 
(1, 'Black Coffee', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/A_small_cup_of_coffee.JPG/640px-A_small_cup_of_coffee.JPG', 'Sangat strong, cocok untuk pagi hari', 5);

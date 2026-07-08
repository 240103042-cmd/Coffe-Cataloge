# Coffee Catalog API

API Backend untuk aplikasi Coffee Catalog. Dibangun menggunakan PHP Native dan di-deploy ke Vercel dengan database MySQL dari Aiven Cloud.

## Struktur Direktori
- `/api/terjemahan.php` : Endpoint untuk data terjemahan kopi (GET).
- `/api/favorit.php`    : Endpoint untuk data favorit (GET, POST, PUT, DELETE).
- `/api/ping.php`       : Endpoint test koneksi database.
- `/config/database.php`: Skrip koneksi PDO ke MySQL dengan support SSL.
- `/sql/schema.sql`     : Skema database beserta data awal (seeding).

## Tech Stack
- **Backend:** PHP Native (versi 8.x)
- **Database:** Aiven MySQL (SSL Connection)
- **Hosting:** Vercel (vercel-php@0.6.2)

---

## Dokumentasi Endpoint

### 1. Test Koneksi Database

| Method | URL |
|--------|-----|
| `GET`  | `/api/ping.php` |

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Berhasil terkoneksi ke Aiven MySQL dengan SSL!",
  "timestamp": "2024-01-01 10:00:00"
}
```

---

### 2. GET Semua Terjemahan Kopi

| Method | URL |
|--------|-----|
| `GET`  | `/api/terjemahan.php` |

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Berhasil mengambil semua data terjemahan.",
  "data": [
    {
      "id": 1,
      "id_api": 1,
      "nama_asli": "Black",
      "deskripsi_id": "Kopi hitam murni tanpa campuran susu atau pemanis tambahan.",
      "created_at": "2024-01-01 10:00:00"
    }
  ]
}
```

---

### 3. GET Terjemahan Berdasarkan id_api

| Method | URL |
|--------|-----|
| `GET`  | `/api/terjemahan.php?id={id_api}` |

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|-----------|------|------------|
| `id`      | int  | id_api dari Sample APIs Coffee (misal 1=Black, 2=Latte) |

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Data terjemahan berhasil ditemukan.",
  "data": {
    "id": 1,
    "id_api": 1,
    "nama_asli": "Black",
    "deskripsi_id": "Kopi hitam murni tanpa campuran susu atau pemanis tambahan.",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

**Contoh Response (404 Not Found):**
```json
{
  "status": "error",
  "message": "Terjemahan untuk id_api=99 tidak ditemukan.",
  "data": null
}
```

---

### 4. GET Semua Favorit

| Method | URL |
|--------|-----|
| `GET`  | `/api/favorit.php` |

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Berhasil mengambil semua data favorit.",
  "data": [
    {
      "id": 1,
      "id_api": 1,
      "nama": "Black Coffee",
      "image": "https://...",
      "catatan": "Sangat strong, cocok untuk pagi hari",
      "rating": 5,
      "created_at": "2024-01-01 10:00:00"
    }
  ]
}
```

---

### 5. POST Tambah Favorit Baru

| Method | URL |
|--------|-----|
| `POST` | `/api/favorit.php` |

**Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "id_api": 3,
  "nama": "Cappuccino",
  "image": "https://url-gambar-kopi.jpg"
}
```

| Field    | Tipe   | Wajib | Keterangan |
|----------|--------|-------|------------|
| `id_api` | int    | Ya    | ID kopi dari Sample APIs Coffee |
| `nama`   | string | Ya    | Nama kopi |
| `image`  | string | Tidak | URL gambar kopi |

**Contoh Response (201 Created):**
```json
{
  "status": "success",
  "message": "Favorit berhasil ditambahkan.",
  "data": { "id": 2 }
}
```

**Contoh Response (409 Conflict):**
```json
{
  "status": "error",
  "message": "Kopi dengan id_api=3 sudah ada di daftar favorit.",
  "data": null
}
```

---

### 6. PUT Update Catatan & Rating Favorit

| Method | URL |
|--------|-----|
| `PUT`  | `/api/favorit.php?id={id}` |

**Headers:**
```
Content-Type: application/json
```

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|-----------|------|------------|
| `id`      | int  | id (primary key) dari tabel favorit |

**Request Body:**
```json
{
  "catatan": "Enak banget, cocok untuk sore hari!",
  "rating": 5
}
```

| Field     | Tipe   | Wajib | Keterangan |
|-----------|--------|-------|------------|
| `catatan` | string | Tidak | Catatan personal tentang kopi |
| `rating`  | int    | Tidak | Rating kopi, nilai 1 s.d. 5 |

> **Minimal salah satu field harus ada.**

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Data favorit dengan id=1 berhasil diupdate.",
  "data": null
}
```

---

### 7. DELETE Hapus Favorit

| Method   | URL |
|----------|-----|
| `DELETE` | `/api/favorit.php?id={id}` |

**Parameter URL:**

| Parameter | Tipe | Keterangan |
|-----------|------|------------|
| `id`      | int  | id (primary key) dari tabel favorit yang ingin dihapus |

**Contoh Response (200 OK):**
```json
{
  "status": "success",
  "message": "Data favorit dengan id=1 berhasil dihapus.",
  "data": null
}
```

**Contoh Response (404 Not Found):**
```json
{
  "status": "error",
  "message": "Data favorit dengan id=99 tidak ditemukan.",
  "data": null
}
```

---

## Cara Menjalankan secara Lokal
1. Buat file `.env` berdasarkan `.env.example` dan isi dengan kredensial Aiven.
2. Unduh sertifikat SSL (`ca.pem`) dari dashboard Aiven, simpan di root folder project.
3. Jalankan server lokal: `php -S localhost:8000`
4. Test endpoint: `http://localhost:8000/api/ping.php`

## Cara Import Postman Collection
1. Buka Postman.
2. Klik tombol **Import** di pojok kiri atas.
3. Pilih file `coffee_catalog_api.postman_collection.json` dari folder project ini.
4. Edit variabel `base_url` sesuai dengan URL Vercel Anda.

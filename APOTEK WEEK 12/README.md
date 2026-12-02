# APOTIK WEEK 12 — JWT Authentication + File Storage & File Upload

Project Apotek Sehat ini merupakan kelanjutan dari Week 11 (MVC + JWT HS256 Authentication) yang telah ditambahkan seluruh fitur **Pertemuan 12 (File Storage & File Upload)**:

1. **Task 01 — Add Image Field (`app/models/Product.php`)**: Menambahkan field/kolom `image` untuk menyimpan path relatif file (contoh: `programs/a1b2c3d4e5f6.jpg`) dan menyimpan data ke `data/products.json`.
2. **Task 02 — Build File Upload (`app/views/home.php` & `app/controllers/ProductController.php`)**: Form HTML menggunakan `enctype="multipart/form-data"` dengan input file `image`, serta dukungan upload via endpoint `POST /api/programs`.
3. **Task 03 — Add File Validation**: Validasi file setara aturan Laravel `'image' => 'required|image|max:2048'` (wajib diisi, format gambar valid JPG/PNG/GIF/WEBP, ukuran maksimal 2048 KB / 2 MB).
4. **Task 04 — Display Uploaded Image**: File fisik disimpan di `storage/app/public/programs/`, diakses melalui jalur publik `/storage/programs/<nama_file>`, dan ditampilkan langsung pada kartu produk di halaman utama.

## Cara Menjalankan
1. Ekstrak folder ZIP.
2. Pastikan PHP 8.0 atau lebih baru tersedia.
3. Buka terminal di dalam folder `APOTIK_WEEK12_FILE_UPLOAD`.
4. Jalankan server:
   ```bash
   php -S localhost:8000 router.php
   ```
5. Buka `http://localhost:8000` di browser, lalu gulir ke bagian **Tambah Produk & Upload Gambar** untuk menguji upload, validasi, dan tampilan gambar.

## Pengujian REST API (Postman)
Import `postman_collection.json` ke Postman:
- `POST /api/login` — Login menggunakan `user@example.com` / `password` untuk mendapatkan Bearer Token.
- `GET /api/programs` — Mengambil daftar produk beserta `image_url`.
- `POST /api/programs` — Mengunggah produk baru dengan `form-data` (field `name`, `category`, `price`, `description`, dan file `image`).

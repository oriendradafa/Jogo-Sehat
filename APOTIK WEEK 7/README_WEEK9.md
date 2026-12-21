# APOTEK SEHAT — Week 9 (Database + Model + CRUD)

Project ini melanjutkan website APOTIK WEEK 7. Fitur pencarian, keranjang berbasis session, tampilan, dan Fetch API Week 7 dipertahankan. Week 9 menambahkan database MySQL, model berbasis PDO, serta halaman CRUD produk.

> **Catatan kesesuaian materi:** ZIP Week 7 yang diberikan adalah aplikasi PHP MVC native, bukan project Laravel. Karena itu implementasi ini mempertahankan arsitektur PHP MVC yang sudah ada dan menerapkan konsep database + CRUD dengan PDO/MySQL. Ini bukan implementasi Laravel Migration/Eloquent. Untuk memenuhi persis penggunaan Laravel pada slide Week 9, project perlu dikonversi menjadi aplikasi Laravel.

## Fitur Week 9
- Read: menampilkan seluruh produk dari tabel `products`.
- Create: menambahkan produk baru.
- Update: mengubah data produk.
- Delete: menghapus produk.
- Validasi input, prepared statements, dan token CSRF untuk form.
- Pencarian produk di halaman utama mengambil data dari MySQL.

## Cara menjalankan (XAMPP)
1. Ekstrak folder `APOTIK WEEK 7` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `database/schema.sql` dari folder project.
5. Jika username/password MySQL berbeda, sesuaikan `config/database.php`.
6. Buka `http://localhost/APOTIK%20WEEK%207/` (atau ubah nama folder menjadi `apotek-week7` agar URL lebih sederhana).
7. Klik **Kelola Produk** di navbar untuk membuka fitur CRUD.

## Struktur tambahan
```text
config/database.php
app/core/Database.php
app/helpers.php
app/models/Product.php
app/controllers/AdminProductController.php
app/views/products/index.php
database/schema.sql
README_WEEK9.md
```

## Catatan
- Dibutuhkan PHP 8.0+ dengan ekstensi PDO MySQL aktif.
- Database awal dan empat data contoh dibuat oleh `database/schema.sql`.
- Tidak ada login/admin authentication di project Week 7, sehingga halaman Kelola Produk belum dibatasi akun. Jalankan hanya di lingkungan lokal untuk latihan.

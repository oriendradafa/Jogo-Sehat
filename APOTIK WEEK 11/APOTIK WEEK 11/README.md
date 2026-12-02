# APOTIK WEEK 7 — JWT Authentication

Project Apotek Sehat tetap menggunakan struktur MVC dan fitur awal (pencarian produk, keranjang, serta Fetch API). Pada versi ini ditambahkan REST API dengan autentikasi JWT HS256.

## Endpoint sesuai tugas

| Tahap | Method | Endpoint | Hasil |
|---|---|---|---|
| Login | POST | `/api/login` | `200 OK`, mengembalikan `access_token` |
| Akses data | GET | `/api/programs` | `200 OK` jika Bearer Token valid |
| Tanpa token | GET | `/api/programs` | `401 Unauthorized` |
| Token salah/kedaluwarsa | GET | `/api/programs` | `401 Unauthorized` |

### Akun demo
- Email: `user@example.com`
- Password: `password`

Token berlaku selama 1 jam. Endpoint `/api/programs` mengembalikan daftar produk Apotek Sehat yang sudah ada di Model.

## Cara menjalankan
1. Ekstrak folder ZIP.
2. Pastikan PHP 8.0 atau lebih baru tersedia.
3. Buka terminal di folder `APOTIK WEEK 7`.
4. Jalankan server:
   ```bash
   php -S localhost:8000 router.php
   ```
5. Buka website di `http://localhost:8000`.

`router.php` diperlukan agar PHP built-in server dapat meneruskan URL `/api/...` ke controller API. Untuk Apache/XAMPP, aturan rewrite tersedia pada `.htaccess`.

## Pengujian dengan Postman
1. Import file `postman_collection.json` ke Postman.
2. Jalankan server PHP.
3. Jalankan request **01 - Login**. Token otomatis disimpan ke collection variable `token`.
4. Jalankan **02 - Get Programs**. Pastikan respons `200 OK` dan data produk tampil.
5. Jalankan **03 - Remove Token**. Request tanpa header Authorization harus menghasilkan `401 Unauthorized`.
6. Jalankan **04 - Invalid Token**. Token palsu harus menghasilkan `401 Unauthorized`.

Base URL koleksi adalah `http://localhost:8000`. Ubah variable `base_url` jika server berjalan di alamat/port lain.

## Pengujian manual di Insomnia
- Buat request `POST http://localhost:8000/api/login`, pilih Body JSON, lalu kirim:
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
  ```
- Salin nilai `access_token` dari respons.
- Buat request `GET http://localhost:8000/api/programs` dan tambahkan header:
  `Authorization: Bearer <access_token>`
- Hapus header Authorization untuk pengujian tanpa token.
- Isi header dengan `Authorization: Bearer token_salah_123` untuk pengujian token tidak valid.

## Struktur tambahan
- `app/auth/JWT.php` — membuat dan memvalidasi JWT HS256.
- `app/controllers/ApiController.php` — menangani endpoint login dan programs.
- `router.php` — router untuk PHP built-in server.
- `.htaccess` — rewrite endpoint API untuk Apache.
- `postman_collection.json` — kumpulan request pengujian.

## Catatan keamanan
Kredensial di atas hanya akun demo untuk tugas. Secret JWT default di `app/auth/JWT.php` hanya untuk pengembangan. Untuk deployment, atur environment variable `JWT_SECRET` dengan nilai acak yang panjang dan rahasia, serta gunakan HTTPS. Jangan gunakan akun demo atau secret default pada aplikasi produksi.

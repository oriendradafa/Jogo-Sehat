# APOTEK SEHAT — WEEK 13: CORS & API INTEGRATION

Paket ini merupakan kelanjutan langsung dari **APOTIK WEEK 12** yang diberikan. Tampilan Apotek Sehat, struktur PHP MVC, penyimpanan JSON, upload gambar, dan JWT dipertahankan; Week 13 menambahkan integrasi frontend Fetch API dengan REST API milik aplikasi sendiri.

## Cakupan Week 13
1. **Task 01 — Configure CORS:** API mengirim header CORS untuk origin development `localhost:5500`, `127.0.0.1:5500`, `localhost:3000`, `127.0.0.1:3000`, serta origin lokal aplikasi.
2. **Task 02 — Consume API:** frontend menggunakan Fetch API untuk login dan mengambil `GET /api/programs`; respons JSON dirender menjadi kartu produk.
3. **Task 03 — Connect CRUD to Frontend:** form dan tombol frontend menjalankan Create, Read, Update, Delete melalui endpoint API. Token JWT disimpan di `localStorage` dan dikirim sebagai `Authorization: Bearer ...`.
4. Fitur Week 12 tetap tersedia: upload gambar JPG/PNG/GIF/WEBP maksimal 2 MB dan penyimpanan di `storage/app/public/programs/`.

## Menjalankan aplikasi
Persyaratan: PHP 8.0+ dengan ekstensi `fileinfo`.

```bash
cd APOTIK_WEEK13_INTEGRATION
php -S localhost:8000 router.php
```
Buka `http://localhost:8000`. Masuk ke bagian **Kelola Produk melalui REST API**, login, lalu coba muat data, tambah, edit, dan hapus produk.

Akun demo:
- Email: `user@example.com`
- Password: `password`

## Endpoint API
Semua endpoint kecuali login memerlukan JWT.

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/login` | Login dan memperoleh access token |
| GET | `/api/programs` | Daftar produk |
| POST | `/api/programs` | Tambah produk + upload gambar (multipart/form-data) |
| POST | `/api/programs/{id}` dengan `_method=PUT` | Update produk, gambar opsional |
| DELETE | `/api/programs/{id}` | Hapus produk dan file gambar |

Contoh header protected request:
```http
Authorization: Bearer TOKEN_HASIL_LOGIN
```

Contoh login JSON:
```json
{"email":"user@example.com","password":"password"}
```

## Pengujian yang disarankan
1. Buka aplikasi, login dengan akun demo.
2. Pastikan status login berhasil dan daftar produk tampil dari API.
3. Tambah produk dengan nama, kategori, harga, deskripsi, dan gambar valid (maksimal 2 MB).
4. Klik Edit pada kartu produk, ubah data, lalu simpan.
5. Klik Hapus dan konfirmasi.
6. Uji token tanpa login dengan menghapus `apotek_jwt` dari localStorage; protected endpoint harus mengembalikan HTTP 401.
7. Uji login salah; API harus mengembalikan HTTP 401.
8. Buka DevTools → Network untuk melihat request, status HTTP, dan JSON response.

## CORS
Konfigurasi CORS berada di `app/controllers/ApiController.php` pada method `cors()`. Jika frontend dijalankan dari origin lain, tambahkan origin lengkap (protocol + host + port) ke daftar `$allowed`. Contoh Live Server VS Code:
`http://127.0.0.1:5500`.

Untuk tugas ini, cara paling sederhana adalah menjalankan frontend dan API dari origin yang sama (`http://localhost:8000`); browser tidak perlu melakukan preflight CORS lintas origin pada request same-origin. Header CORS tetap disiapkan untuk pengujian lintas origin.

## Catatan teknis
- Data produk disimpan pada `data/products.json` (dibuat otomatis saat aplikasi pertama kali dijalankan).
- File gambar disimpan pada `storage/app/public/programs/`.
- JWT demo menggunakan secret development di `app/auth/JWT.php`. Ganti `JWT_SECRET` pada environment sebelum deployment; jangan gunakan secret demo di produksi.
- Ini aplikasi PHP native MVC sesuai paket Week 12, bukan Laravel.

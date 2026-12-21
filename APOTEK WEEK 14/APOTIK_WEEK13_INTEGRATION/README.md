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


# WEEK 14 — SEO & FRONTEND OPTIMIZATION

Week 14 melanjutkan langsung folder dan fitur Week 13. Integrasi REST API, JWT, Fetch API, CORS, CRUD, upload gambar, serta struktur MVC tetap dipertahankan.

## Perubahan Week 14
1. **SEO metadata:** judul halaman unik, meta description, robots meta, canonical URL, Open Graph, locale Indonesia, dan theme color.
2. **Semantic HTML:** navigasi diberi label, konten utama menggunakan `main`, section diberi `aria-labelledby`, dan heading diberi ID yang jelas.
3. **Image SEO/performance:** gambar produk memakai alt text deskriptif, `loading="lazy"`, `decoding="async"`, serta dimensi eksplisit untuk membantu mengurangi layout shift.
4. **Technical SEO:** endpoint `/robots.txt` dan `/sitemap.xml` tersedia melalui `router.php`; folder storage tidak diizinkan untuk crawling.
5. **Frontend loading:** JavaScript utama menggunakan `defer` agar parsing HTML tidak terblokir.
6. **URL deskriptif:** `/produk`, `/kategori`, `/tentang`, `/upload-produk`, dan `/api-data` diarahkan ke bagian halaman yang sesuai.
6. **URL/canonical:** canonical mengarah ke root domain aplikasi. Atur `APP_URL` ke domain HTTPS produksi sebelum deployment.

## Pengujian Week 14
Jalankan seperti Week 13:

```bash
php -S localhost:8000 router.php
```

Periksa URL berikut di browser:
- `http://localhost:8000/`
- `http://localhost:8000/robots.txt`
- `http://localhost:8000/sitemap.xml`

Gunakan View Page Source untuk memeriksa `title`, `description`, `canonical`, Open Graph, serta heading. DevTools → Network untuk memeriksa gambar dan `script.js`; pastikan gambar produk memiliki atribut lazy loading dan dimensi. Jalankan CRUD API Week 13 lagi untuk memastikan integrasi tidak rusak.

### Konfigurasi domain saat production
Atur environment variable `APP_URL` ke alamat HTTPS asli, misalnya `https://domain-apotek-milikmu.id` (ganti dengan domain sebenarnya). Jangan memakai `localhost` sebagai canonical saat situs sudah dipublikasikan. HTTPS harus disediakan oleh hosting/server; paket lokal ini tidak mengaktifkan sertifikat HTTPS dengan sendirinya.

## Checklist audit Week 14
- [x] Title halaman deskriptif dan unik.
- [x] Meta description tersedia.
- [x] Hierarki heading dan elemen semantic ditingkatkan.
- [x] URL canonical tersedia dan dapat dikonfigurasi.
- [x] Gambar produk memiliki alt text.
- [x] Gambar memakai lazy loading, async decoding, dan dimensi.
- [x] `robots.txt` dan `sitemap.xml` tersedia.
- [x] JavaScript utama menggunakan `defer`.
- [ ] Verifikasi HTTPS pada domain hosting setelah deployment.
- [ ] Ukur LCP, INP, dan CLS menggunakan PageSpeed Insights/Lighthouse setelah aplikasi dijalankan pada hosting yang dapat diakses.

Catatan: nilai Core Web Vitals dan HTTPS produksi tidak dapat dinyatakan lulus dari paket localhost saja; keduanya perlu diuji setelah deployment.

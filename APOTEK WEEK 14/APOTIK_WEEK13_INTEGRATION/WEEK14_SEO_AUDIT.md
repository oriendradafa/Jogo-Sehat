# Week 14 — Catatan Audit SEO & Frontend

## Cara audit
1. Jalankan `php -S localhost:8000 router.php`.
2. Buka halaman dan pilih View Page Source.
3. Pastikan title, description, canonical, Open Graph, dan robots meta muncul.
4. Buka `/robots.txt` dan `/sitemap.xml`.
5. Periksa struktur `header`, `nav`, `main`, `section`, `article`, dan `footer`.
6. DevTools → Network: pastikan `script.js` termuat dan gambar produk memiliki `loading=lazy`, `decoding=async`, `width`, dan `height`.
7. Uji ulang login, GET, POST, PUT, DELETE API Week 13.
8. Setelah deployment HTTPS, jalankan Lighthouse/PageSpeed Insights untuk LCP, INP, CLS.

## Batasan pengukuran
Core Web Vitals bergantung pada perangkat, jaringan, data pengguna, dan hosting. Tidak ada skor LCP/INP/CLS yang diklaim dari source code saja.

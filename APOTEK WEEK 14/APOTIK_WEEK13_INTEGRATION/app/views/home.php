<?php
// URL dasar dapat diubah melalui environment APP_URL saat deployment.
$siteUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
$pageTitle = $keyword !== ''
    ? 'Hasil pencarian ' . $keyword . ' | Apotek Sehat'
    : 'Apotek Sehat | Obat, Vitamin, dan Produk Kesehatan';
$pageDescription = 'Temukan obat, vitamin, perlengkapan P3K, dan alat kesehatan di Apotek Sehat. Cari produk dan kelola katalog dengan mudah.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="theme-color" content="#16865b">
<link rel="canonical" href="<?= htmlspecialchars($siteUrl . '/', ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="Apotek Sehat">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($siteUrl . '/', ENT_QUOTES, 'UTF-8') ?>">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<header><nav class="navbar" aria-label="Navigasi utama"><div class="logo"><div class="logo-icon">+</div><div><h2>Apotek Sehat</h2><p>Solusi Kesehatan Anda</p></div></div>
<ul class="menu"><li><a href="index.php">Beranda</a></li><li><a href="#produk">Produk</a></li><li><a href="#upload-produk">Upload Produk</a></li><li><a href="#kategori">Kategori</a></li><li><a href="#api-data">API</a></li><li><a href="#tentang">Tentang Kami</a></li></ul>
<a class="login-btn" href="#api-data">Login API</a></nav></header>

<?php if (!empty($notice)): ?><div class="container" style="padding-top:18px"><p class="notice"><?= $notice ?></p></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="container" style="padding-top:18px"><p class="notice error-notice"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p></div><?php endif; ?>

<section class="hero"><div class="hero-container"><div class="hero-text"><div class="small-title">💚 KESEHATAN ANDA PRIORITAS KAMI</div><h1>Temukan Kebutuhan <span>Kesehatan Anda</span></h1><p>Temukan berbagai macam obat, vitamin, dan produk kesehatan dengan mudah melalui Apotek Sehat.</p>
<form class="search-box" method="get" action="index.php"><input type="text" name="search" id="search" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari nama obat atau produk..."><button type="submit">🔍 Cari</button></form>
<div class="hero-buttons"><a href="#produk" class="btn-primary">Lihat Produk →</a><a href="#upload-produk" class="btn-secondary">+ Upload Gambar Produk</a></div></div>
<div class="hero-card"><div class="icon">💊</div><h2>Produk Kesehatan</h2><p>Obat, vitamin, dan kebutuhan kesehatan tersedia untuk Anda.</p><div class="statistics"><div><strong>500+</strong><small>Produk</small></div><div><strong>24/7</strong><small>Layanan</small></div><div><strong>100%</strong><small>Terpercaya</small></div></div><p style="margin-top:15px">Keranjang: <strong><?= $cartCount ?></strong> produk</p></div></div></section>

<main id="konten-utama">
<section id="kategori" aria-labelledby="judul-kategori"><div class="container"><div class="section-title"><small>KATEGORI</small><h2 id="judul-kategori">Pilih Kebutuhan Anda</h2></div><div class="category-list">
<div class="category"><div class="category-icon">💊</div><h3>Obat</h3><p>Berbagai macam kebutuhan obat.</p></div><div class="category"><div class="category-icon">🍊</div><h3>Vitamin</h3><p>Vitamin dan suplemen kesehatan.</p></div><div class="category"><div class="category-icon">🩹</div><h3>P3K</h3><p>Perlengkapan pertolongan pertama.</p></div><div class="category"><div class="category-icon">🩺</div><h3>Alat Kesehatan</h3><p>Berbagai alat kesehatan.</p></div></div></div></section>

<section id="produk" aria-labelledby="judul-produk"><div class="container"><div class="section-title"><small>PRODUK</small><h2 id="judul-produk">Produk Populer</h2><?php if ($keyword !== ''): ?><p>Hasil pencarian untuk: <strong><?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?></strong></p><?php endif; ?></div>
<div class="product-list"><?php if (count($products) > 0): foreach ($products as $product): ?><article class="product">
<div class="product-image">
<?php if (!empty($product['image'])): ?>
    <!-- Task 04: Display uploaded image dari storage/app/public/programs -->
    <img src="/storage/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="uploaded-thumb" loading="lazy" decoding="async" width="320" height="240">
<?php else: ?>
    <?= $product['icon'] ?>
<?php endif; ?>
</div>
<span class="product-category"><?= htmlspecialchars($product['category']) ?></span><h3><?= htmlspecialchars($product['name']) ?></h3><p><?= htmlspecialchars($product['description']) ?></p>
<?php if (!empty($product['image'])): ?><small class="path-badge">Path: <?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
<div class="product-bottom">
    <span class="price">Rp <?= number_format($product['price'],0,',','.') ?></span>
    <div class="product-actions">
        <form method="post">
            <input type="hidden" name="action" value="add_cart">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button class="cart-button" type="submit">+ Keranjang</button>
        </form>
        <form method="post" onsubmit="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars(addslashes($product['name']), ENT_QUOTES, 'UTF-8') ?>?');">
            <input type="hidden" name="action" value="delete_product">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button class="delete-button" type="submit" title="Hapus Produk">Hapus</button>
        </form>
    </div>
</div>
</article><?php endforeach; else: ?><p>Produk tidak ditemukan. Coba kata kunci lain.</p><?php endif; ?></div></div></section>

<!-- Task 02 & Task 03: Form File Upload & Validation (Week 12) -->
<section id="upload-produk" class="upload-section" aria-labelledby="judul-upload">
    <div class="container">
        <div class="section-title">
            <small>WEEK 12 · FILE STORAGE &amp; FILE UPLOAD</small>
            <h2 id="judul-upload">Tambah Produk &amp; Upload Gambar</h2>
            <p class="api-intro">File gambar divalidasi (<code>required | image | max:2048 KB</code>), disimpan ke <code>storage/app/public/programs/</code>, dan path-nya dicatat ke database.</p>
        </div>
        <form class="upload-form" method="post" action="index.php#produk" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload_product">
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama Produk *</label>
                    <input type="text" id="name" name="name" placeholder="Contoh: Amoxicillin 500mg" required>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select id="category" name="category">
                        <option value="OBAT">OBAT</option>
                        <option value="VITAMIN">VITAMIN</option>
                        <option value="KESEHATAN">KESEHATAN</option>
                        <option value="P3K">P3K</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" min="500" step="500" placeholder="15000" required>
                </div>
                <div class="form-group">
                    <label for="image">Pilih File Gambar * (Max 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                </div>
            </div>
            <div class="form-group" style="margin-top:14px">
                <label for="description">Deskripsi Produk</label>
                <textarea id="description" name="description" rows="2" placeholder="Deskripsi singkat manfaat produk..."></textarea>
            </div>
            <div style="margin-top:18px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                <small style="color:#666">Enctype: <code>multipart/form-data</code> · Storage disk: <code>public</code></small>
                <button type="submit" class="cart-button" style="padding:12px 22px; font-size:14px;">⬆ Upload &amp; Simpan Produk</button>
            </div>
        </form>
    </div>
</section>

<section id="api-data" class="api-section" aria-labelledby="judul-api"><div class="container">
<div class="section-title"><small>WEEK 13 · CORS &amp; API INTEGRATION</small><h2 id="judul-api">Kelola Produk melalui REST API</h2><p class="api-intro">Login untuk memperoleh JWT, lalu gunakan Fetch API untuk membaca, menambah, mengubah, dan menghapus produk dari backend.</p></div>
<div class="api-login-panel" style="background:#fff;padding:22px;border-radius:14px;margin-bottom:22px;box-shadow:0 4px 18px #0000000d">
<h3>Login API (JWT)</h3><form id="api-login-form" class="form-grid" style="margin-top:14px">
<div class="form-group"><label for="api-email">Email</label><input id="api-email" type="email" value="user@example.com" required></div>
<div class="form-group"><label for="api-password">Password</label><input id="api-password" type="password" value="password" required></div>
<div style="display:flex;align-items:end"><button class="cart-button" type="submit">Login &amp; Simpan Token</button></div>
</form><p id="auth-status" style="margin-top:12px">Belum login. Gunakan akun demo dari README.</p>
</div>
<div class="api-control"><div><strong>Status API:</strong> <span id="api-status">Menunggu login...</span></div><button id="api-load-btn" class="cart-button" type="button">Muat Ulang Produk</button></div>
<div id="api-error" class="api-state api-error hidden"><h3>Gagal</h3><p id="api-error-message"></p></div>
<div id="api-list" class="api-list"></div>
<div class="upload-form" style="margin-top:26px">
<h3 id="api-form-title">Tambah Produk melalui API</h3>
<form id="api-product-form" enctype="multipart/form-data">
<input type="hidden" id="api-product-id" value="">
<div class="form-grid">
<div class="form-group"><label for="api-name">Nama Produk *</label><input id="api-name" name="name" required></div>
<div class="form-group"><label for="api-category">Kategori</label><select id="api-category" name="category"><option>OBAT</option><option>VITAMIN</option><option>KESEHATAN</option><option>P3K</option></select></div>
<div class="form-group"><label for="api-price">Harga *</label><input id="api-price" name="price" type="number" min="1" required></div>
<div class="form-group"><label for="api-image">Gambar (wajib saat tambah, opsional saat edit)</label><input id="api-image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp"></div>
</div>
<div class="form-group" style="margin-top:14px"><label for="api-description">Deskripsi</label><textarea id="api-description" name="description" rows="2"></textarea></div>
<div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap"><button class="cart-button" type="submit" id="api-save-btn">Simpan Produk</button><button class="delete-button" type="button" id="api-cancel-edit">Batal Edit</button></div>
</form>
</div>
</div></section>
<section class="about" id="tentang" aria-labelledby="judul-tentang"><div class="about-container"><small class="small-title">TENTANG KAMI</small><h2 id="judul-tentang">Apotek Sehat untuk Kebutuhan Kesehatan Anda</h2><p>Apotek Sehat menyediakan berbagai kebutuhan kesehatan seperti obat, vitamin, alat kesehatan, dan produk perawatan dengan proses pemesanan yang mudah dan praktis.</p></div></section>
<footer id="kontak"><div class="footer-container"><div><h2>✚ Apotek Sehat</h2><p>Solusi mudah untuk kebutuhan kesehatan Anda.</p></div><div><h3>Kontak</h3><p>📍 Malang, Jawa Timur</p><p>📞 0812-3456-7890</p><p>✉️ info@apoteksehat.com</p></div></div><div class="copyright">© 2026 Apotek Sehat. Semua hak dilindungi.</div></footer>
</main>
<script src="/script.js" defer></script>
</body></html>

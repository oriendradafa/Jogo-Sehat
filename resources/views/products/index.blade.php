<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehat</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .crud-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #eef2f6;
        }
        .crud-btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .crud-btn-add {
            background: #10b981;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 12px;
        }
        .crud-btn-add:hover { background: #059669; }
        .crud-btn-edit {
            background: #0d6efd;
            color: #fff;
            flex: 1;
        }
        .crud-btn-edit:hover { background: #0b5ed7; }
        .crud-btn-delete {
            background: #dc3545;
            color: #fff;
            width: 100%;
        }
        .crud-btn-delete:hover { background: #bb2d3b; }
        .crud-actions form { flex: 1; margin: 0; }
    </style>
</head>
<body>
<header>
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">+</div>
            <div>
                <h2>Apotek Sehat</h2>
                <p>Solusi Kesehatan Anda</p>
            </div>
        </div>
        <ul class="menu">
            <li><a href="/">Beranda</a></li>
            <li><a href="#produk">Produk</a></li>
            <li><a href="#kategori">Kategori</a></li>
            <li><a href="#api-data">API</a></li>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
        <a class="login-btn" href="/products/create">+ Tambah Produk</a>
    </nav>
</header>

@if (session('notice'))
    <div class="container" style="padding-top:18px">
        <p class="notice">{{ session('notice') }}</p>
    </div>
@endif

<section class="hero">
    <div class="hero-container">
        <div class="hero-text">
            <div class="small-title">💚 KESEHATAN ANDA PRIORITAS KAMI</div>
            <h1>Temukan Kebutuhan <span>Kesehatan Anda</span></h1>
            <p>Temukan berbagai macam obat, vitamin, dan produk kesehatan dengan mudah melalui Apotek Sehat.</p>
            <form class="search-box" method="GET" action="/">
                <input type="text" name="search" id="search" value="{{ $keyword ?? '' }}" placeholder="Cari nama obat atau produk...">
                <button type="submit">🔍 Cari</button>
            </form>
            <div class="hero-buttons">
                <a href="#produk" class="btn-primary">Lihat Produk →</a>
                <a href="#tentang" class="btn-secondary">Tentang Kami</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="icon">💊</div>
            <h2>Produk Kesehatan</h2>
            <p>Obat, vitamin, dan kebutuhan kesehatan tersedia untuk Anda.</p>
            <div class="statistics">
                <div><strong>500+</strong><small>Produk</small></div>
                <div><strong>24/7</strong><small>Layanan</small></div>
                <div><strong>100%</strong><small>Terpercaya</small></div>
            </div>
            <p style="margin-top:15px">Keranjang: <strong>{{ session('cart_count', 0) }}</strong> produk</p>
        </div>
    </div>
</section>

<section id="kategori">
    <div class="container">
        <div class="section-title">
            <small>KATEGORI</small>
            <h2>Pilih Kebutuhan Anda</h2>
        </div>
        <div class="category-list">
            <div class="category"><div class="category-icon">💊</div><h3>Obat</h3><p>Berbagai macam kebutuhan obat.</p></div>
            <div class="category"><div class="category-icon">🍊</div><h3>Vitamin</h3><p>Vitamin dan suplemen kesehatan.</p></div>
            <div class="category"><div class="category-icon">🩹</div><h3>P3K</h3><p>Perlengkapan pertolongan pertama.</p></div>
            <div class="category"><div class="category-icon">🩺</div><h3>Alat Kesehatan</h3><p>Berbagai alat kesehatan.</p></div>
        </div>
    </div>
</section>

<section id="produk">
    <div class="container">
        <div class="section-title">
            <small>PRODUK</small>
            <h2>Produk Populer</h2>
            @if (!empty($keyword))
                <p>Hasil pencarian untuk: <strong>{{ $keyword }}</strong> (<a href="/">Reset</a>)</p>
            @endif
            <a href="/products/create" class="crud-btn-add">+ Tambah Produk Baru</a>
        </div>
        <div class="product-list">
            @forelse ($products as $product)
                <article class="product">
                    <div class="product-image">{{ $product->icon }}</div>
                    <span class="product-category">{{ $product->category }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <div class="product-bottom">
                        <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <form method="POST" action="/cart/add">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button class="cart-button" type="submit">+ Keranjang</button>
                        </form>
                    </div>
                    <div class="crud-actions">
                        <a href="/products/{{ $product->id }}/edit" class="crud-btn crud-btn-edit">Edit</a>
                        <form action="/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus {{ $product->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="crud-btn crud-btn-delete">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p>Produk tidak ditemukan. Coba kata kunci lain atau tambahkan produk baru.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="api-data" class="api-section">
    <div class="container">
        <div class="section-title">
            <small>REST API &amp; FETCH API</small>
            <h2>Data Kesehatan dari API</h2>
            <p class="api-intro">Data berikut diambil secara dinamis menggunakan Fetch API dan JSON.</p>
        </div>
        <div class="api-control">
            <div><strong>Status API:</strong> <span id="api-status">Siap mengambil data...</span></div>
            <button id="api-load-btn" class="cart-button">Ambil Data API</button>
        </div>
        <div id="api-loading" class="api-state api-loading hidden">
            <div class="api-spinner"></div>
            <p>Loading data dari API...</p>
        </div>
        <div id="api-error" class="api-state api-error hidden">
            <h3>Gagal mengambil data</h3>
            <p id="api-error-message"></p>
            <button id="api-retry-btn" class="cart-button">Coba Lagi</button>
        </div>
        <div id="api-success" class="hidden">
            <div id="api-list" class="api-list"></div>
        </div>
    </div>
</section>

<section class="about" id="tentang">
    <div class="about-container">
        <small class="small-title">TENTANG KAMI</small>
        <h2>Apotek Sehat untuk Kebutuhan Kesehatan Anda</h2>
        <p>Apotek Sehat menyediakan berbagai kebutuhan kesehatan seperti obat, vitamin, alat kesehatan, dan produk perawatan dengan proses pemesanan yang mudah dan praktis.</p>
    </div>
</section>

<footer id="kontak">
    <div class="footer-container">
        <div>
            <h2>✚ Apotek Sehat</h2>
            <p>Solusi mudah untuk kebutuhan kesehatan Anda.</p>
        </div>
        <div>
            <h3>Kontak</h3>
            <p>📍 Malang, Jawa Timur</p>
            <p>📞 0812-3456-7890</p>
            <p>✉️ info@apoteksehat.com</p>
        </div>
    </div>
    <div class="copyright">© 2026 Apotek Sehat. Semua hak dilindungi.</div>
</footer>

<script src="{{ asset('script.js') }}"></script>
</body>
</html>

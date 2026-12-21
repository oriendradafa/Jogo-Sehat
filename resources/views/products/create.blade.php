<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk — Apotek Sehat</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background: #f4f6f9; }
        .form-card { max-width: 520px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 9px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .actions { margin-top: 18px; display: flex; gap: 10px; align-items: center; }
        button { padding: 10px 18px; background: #10b981; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        a { color: #555; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Tambah Produk Apotek</h2>
        <form action="/products" method="POST">
            @csrf
            <label>Nama Produk</label>
            <input type="text" name="name" placeholder="Misal: Paracetamol 500mg" required>

            <label>Kategori</label>
            <select name="category" required>
                <option value="OBAT">OBAT</option>
                <option value="VITAMIN">VITAMIN</option>
                <option value="KESEHATAN">KESEHATAN</option>
                <option value="P3K">P3K</option>
            </select>

            <label>Deskripsi</label>
            <textarea name="description" rows="3" placeholder="Manfaat atau keterangan produk..." required></textarea>

            <label>Harga (Rp)</label>
            <input type="number" name="price" min="0" placeholder="10000" required>

            <label>Icon (Emoji)</label>
            <input type="text" name="icon" value="💊">

            <div class="actions">
                <button type="submit">Simpan</button>
                <a href="/#produk">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>

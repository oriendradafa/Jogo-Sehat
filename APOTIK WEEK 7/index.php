<?php
// Front Controller: halaman toko dan halaman manajemen produk.
require_once __DIR__ . '/app/helpers.php';
try {
    if (($_GET['page'] ?? '') === 'admin') {
        require_once __DIR__ . '/app/controllers/AdminProductController.php';
        $controller = new AdminProductController();
        $data = $controller->index(); extract($data, EXTR_SKIP);
        require __DIR__ . '/app/views/products/index.php';
    } else {
        require_once __DIR__ . '/app/controllers/ProductController.php';
        $controller = new ProductController();
        $data = $controller->index(); extract($data, EXTR_SKIP);
        require __DIR__ . '/app/views/home.php';
    }
} catch (PDOException $exception) {
    http_response_code(500);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Koneksi Database</title><body style="font-family:Arial;padding:35px;max-width:750px;margin:auto"><h1>Database belum terhubung</h1><p>Pastikan MySQL aktif, database <b>apotek_sehat</b> sudah dibuat, dan file <code>database/schema.sql</code> sudah diimpor melalui phpMyAdmin.</p><p>Periksa juga pengaturan pada <code>config/database.php</code>.</p><p>Detail: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></body></html>';
}

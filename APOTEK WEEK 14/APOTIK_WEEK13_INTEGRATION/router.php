<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// URL pendek dan deskriptif untuk navigasi ke bagian halaman.
$sectionRoutes = [
    '/produk' => '/#produk',
    '/kategori' => '/#kategori',
    '/tentang' => '/#tentang',
    '/upload-produk' => '/#upload-produk',
    '/api-data' => '/#api-data',
];
if (isset($sectionRoutes[$path])) {
    header('Location: ' . $sectionRoutes[$path], true, 301);
    exit;
}

// Endpoint teknis SEO dibuat dinamis agar URL mengikuti APP_URL saat deployment.
if ($path === '/robots.txt') {
    $base = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /storage/\n\nSitemap: {$base}/sitemap.xml\n";
    exit;
}
if ($path === '/sitemap.xml') {
    $base = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
    header('Content-Type: application/xml; charset=utf-8');
    $lastmod = date('Y-m-d');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>' . htmlspecialchars($base . '/', ENT_XML1, 'UTF-8') . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>weekly</changefreq><priority>1.0</priority></url></urlset>';
    exit;
}


// Simulasi Laravel symbolic link: /storage/... -> storage/app/public/...
if (str_starts_with($path, '/storage/')) {
    $relative = substr($path, strlen('/storage/'));
    $storageFile = __DIR__ . '/storage/app/public/' . $relative;
    if (is_file($storageFile)) {
        $mime = mime_content_type($storageFile) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        readfile($storageFile);
        exit;
    }
    http_response_code(404);
    echo 'File tidak ditemukan di storage.';
    exit;
}

if (str_starts_with($path, '/api/')) {
    require_once __DIR__ . '/app/controllers/ApiController.php';
    (new ApiController())->handle($path);
}

if ($path !== '/' && $path !== '/index.php') {
    $file = __DIR__ . $path;
    if (is_file($file)) return false;
}

require __DIR__ . '/index.php';

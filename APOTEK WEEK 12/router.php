<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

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

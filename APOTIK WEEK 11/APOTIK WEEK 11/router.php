<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
if (str_starts_with($path, '/api/')) {
    require_once __DIR__ . '/app/controllers/ApiController.php';
    (new ApiController())->handle($path);
}
if ($path !== '/' && $path !== '/index.php') {
    $file = __DIR__ . $path;
    if (is_file($file)) return false;
}
require __DIR__ . '/index.php';

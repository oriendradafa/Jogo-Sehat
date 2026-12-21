<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function verify_csrf(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['_csrf'] ?? '', $sent)) {
        http_response_code(419); exit('Sesi formulir tidak valid. Silakan kembali dan coba lagi.');
    }
}
function set_flash(string $type, string $message): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['_flash'] = ['type'=>$type, 'message'=>$message];
}
function get_flash(): ?array {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $flash = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $flash;
}

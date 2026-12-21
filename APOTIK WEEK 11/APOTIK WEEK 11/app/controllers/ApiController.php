<?php
require_once __DIR__ . '/../auth/JWT.php';
require_once __DIR__ . '/../models/Product.php';

class ApiController {
    private function respond(int $status, array $body): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    public function handle(string $path): never {
        if ($path === '/api/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) $input = $_POST;
            $email = trim((string)($input['email'] ?? ''));
            $password = (string)($input['password'] ?? '');
            // Kredensial demo untuk pengujian sesuai instruksi.
            if ($email !== 'user@example.com' || $password !== 'password') {
                $this->respond(401, ['message'=>'Email atau password salah']);
            }
            $now = time();
            $token = JWT::encode(['iss'=>'apotek-sehat','sub'=>$email,'iat'=>$now,'exp'=>$now+3600]);
            $this->respond(200, ['access_token'=>$token,'token_type'=>'Bearer','expires_in'=>3600]);
        }
        if ($path === '/api/programs' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $token = JWT::bearerToken();
            if (!$token) $this->respond(401, ['message'=>'Unauthorized']);
            if (JWT::decode($token) === false) $this->respond(401, ['message'=>'Token invalid or expired']);
            $this->respond(200, ['message'=>'Data produk berhasil diambil','data'=>(new Product())->getAll()]);
        }
        $this->respond(404, ['message'=>'Endpoint tidak ditemukan']);
    }
}

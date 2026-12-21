<?php
require_once __DIR__ . '/../auth/JWT.php';
require_once __DIR__ . '/../models/Product.php';

class ApiController {
    private function respond(int $status, array $body): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function requireAuth(): array {
        $token = JWT::bearerToken();
        if (!$token) $this->respond(401, ['message' => 'Unauthorized']);
        $payload = JWT::decode($token);
        if ($payload === false) $this->respond(401, ['message' => 'Token invalid or expired']);
        return $payload;
    }

    public function handle(string $path): never {
        if ($path === '/api/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) $input = $_POST;
            $email = trim((string)($input['email'] ?? ''));
            $password = (string)($input['password'] ?? '');
            if ($email !== 'user@example.com' || $password !== 'password') {
                $this->respond(401, ['message' => 'Email atau password salah']);
            }
            $now = time();
            $token = JWT::encode(['iss' => 'apotek-sehat', 'sub' => $email, 'iat' => $now, 'exp' => $now + 3600]);
            $this->respond(200, ['access_token' => $token, 'token_type' => 'Bearer', 'expires_in' => 3600]);
        }

        if ($path === '/api/programs' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->requireAuth();
            $products = (new Product())->getAll();
            foreach ($products as &$p) {
                $p['image_url'] = !empty($p['image']) ? '/storage/' . $p['image'] : null;
            }
            $this->respond(200, ['message' => 'Data produk berhasil diambil', 'data' => $products]);
        }

        if ($path === '/api/programs' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requireAuth();

            $name = trim((string)($_POST['name'] ?? $_POST['nama'] ?? ''));
            $description = trim((string)($_POST['description'] ?? $_POST['deskripsi'] ?? ''));
            $category = strtoupper(trim((string)($_POST['category'] ?? 'OBAT')));
            $price = (int)($_POST['price'] ?? 15000);

            if ($name === '') {
                $this->respond(422, ['message' => 'Validation error', 'errors' => ['name' => ['Field name/nama wajib diisi.']]]);
            }

            if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
                $this->respond(422, ['message' => 'Validation error', 'errors' => ['image' => ['File image wajib diunggah (required).']]]);
            }
            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $this->respond(422, ['message' => 'Upload error', 'errors' => ['image' => ['Gagal memproses file upload.']]]);
            }

            $file = $_FILES['image'];
            if ($file['size'] > 2048 * 1024) {
                $this->respond(422, ['message' => 'Validation error', 'errors' => ['image' => ['Ukuran file maksimal 2048 KB (max:2048).']]]);
            }

            $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowedMimes[$mime]) || @getimagesize($file['tmp_name']) === false) {
                $this->respond(422, ['message' => 'Validation error', 'errors' => ['image' => ['File harus berupa gambar (image).']]]);
            }

            $storageDir = __DIR__ . '/../../storage/app/public/programs';
            if (!is_dir($storageDir)) mkdir($storageDir, 0777, true);
            $filename = bin2hex(random_bytes(8)) . '.' . $allowedMimes[$mime];

            if (!move_uploaded_file($file['tmp_name'], $storageDir . '/' . $filename)) {
                $this->respond(500, ['message' => 'Gagal menyimpan file ke storage']);
            }

            $relativePath = 'programs/' . $filename;
            $created = (new Product())->create([
                'name' => $name,
                'category' => $category ?: 'OBAT',
                'description' => $description ?: 'Produk kesehatan Apotek Sehat.',
                'price' => $price > 0 ? $price : 15000,
                'image' => $relativePath,
            ]);
            $created['image_url'] = '/storage/' . $relativePath;

            $this->respond(201, ['message' => 'Produk dan file gambar berhasil disimpan', 'data' => $created]);
        }

        // Endpoint DELETE /api/programs/{id} untuk menghapus produk beserta file gambarnya
        if (preg_match('#^/api/programs/(\d+)$#', $path, $matches) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
            $this->requireAuth();
            $id = (int)$matches[1];
            $deleted = (new Product())->delete($id);
            if (!$deleted) {
                $this->respond(404, ['message' => 'Produk tidak ditemukan']);
            }
            if (!empty($deleted['image'])) {
                $storageRoot = realpath(__DIR__ . '/../../storage/app/public');
                $targetFile = realpath($storageRoot . '/' . $deleted['image']);
                if ($storageRoot && $targetFile && str_starts_with($targetFile, $storageRoot) && is_file($targetFile)) {
                    @unlink($targetFile);
                }
            }
            $this->respond(200, ['message' => 'Produk dan file gambar berhasil dihapus', 'data' => $deleted]);
        }

        $this->respond(404, ['message' => 'Endpoint tidak ditemukan']);
    }
}

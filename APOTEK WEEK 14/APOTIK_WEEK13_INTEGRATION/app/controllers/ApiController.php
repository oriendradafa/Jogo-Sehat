<?php
require_once __DIR__ . '/../auth/JWT.php';
require_once __DIR__ . '/../models/Product.php';

class ApiController {
    private function cors(): void {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $allowed = ['http://localhost:5500','http://127.0.0.1:5500','http://localhost:3000','http://127.0.0.1:3000','http://localhost:8000','http://127.0.0.1:8000'];
        if (in_array($origin, $allowed, true)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Vary: Origin');
        }
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Max-Age: 86400');
    }
    private function respond(int $status, array $body): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    private function requireAuth(): array {
        $token = JWT::bearerToken();
        if (!$token) $this->respond(401, ['message' => 'Unauthorized. Kirim Authorization: Bearer <token>.']);
        $payload = JWT::decode($token);
        if ($payload === false) $this->respond(401, ['message' => 'Token invalid or expired']);
        return $payload;
    }
    private function uploadImage(bool $required): array {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return $required ? ['ok'=>false,'error'=>'File image wajib diunggah.'] : ['ok'=>true,'path'=>null];
        }
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) return ['ok'=>false,'error'=>'Gagal memproses file upload.'];
        if ($file['size'] > 2048 * 1024) return ['ok'=>false,'error'=>'Ukuran file maksimal 2048 KB (2 MB).'];
        $types = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($types[$mime]) || @getimagesize($file['tmp_name']) === false) return ['ok'=>false,'error'=>'File harus berupa gambar JPG, PNG, GIF, atau WEBP.'];
        $dir = __DIR__ . '/../../storage/app/public/programs';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $filename = bin2hex(random_bytes(8)) . '.' . $types[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) return ['ok'=>false,'error'=>'Gagal menyimpan file ke storage.'];
        return ['ok'=>true,'path'=>'programs/' . $filename];
    }
    private function removeImage(?string $path): void {
        if (!$path) return;
        $root = realpath(__DIR__ . '/../../storage/app/public');
        if (!$root) return;
        $file = realpath($root . '/' . $path);
        if ($file && str_starts_with($file, $root) && is_file($file)) @unlink($file);
    }
    private function normalize(array $p): array {
        $p['image_url'] = !empty($p['image']) ? '/storage/' . $p['image'] : null;
        return $p;
    }
    public function handle(string $path): never {
        $this->cors();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') { http_response_code(204); exit; }
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($path === '/api/login' && $method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) $input = $_POST;
            $email = trim((string)($input['email'] ?? ''));
            $password = (string)($input['password'] ?? '');
            if ($email !== 'user@example.com' || $password !== 'password') $this->respond(401, ['message'=>'Email atau password salah']);
            $now = time();
            $token = JWT::encode(['iss'=>'apotek-sehat','sub'=>$email,'iat'=>$now,'exp'=>$now+3600]);
            $this->respond(200, ['access_token'=>$token,'token_type'=>'Bearer','expires_in'=>3600,'user'=>['email'=>$email]]);
        }
        if ($path === '/api/programs' && $method === 'GET') {
            $this->requireAuth();
            $items = array_map(fn($p)=>$this->normalize($p), (new Product())->getAll());
            $this->respond(200, ['message'=>'Data produk berhasil diambil','data'=>$items]);
        }
        if ($path === '/api/programs' && $method === 'POST') {
            $this->requireAuth();
            $name = trim((string)($_POST['name'] ?? $_POST['nama'] ?? ''));
            if ($name === '') $this->respond(422,['message'=>'Validation error','errors'=>['name'=>['Nama produk wajib diisi.']]]);
            $upload = $this->uploadImage(true);
            if (!$upload['ok']) $this->respond(422,['message'=>'Validation error','errors'=>['image'=>[$upload['error']]]]);
            $price = (int)($_POST['price'] ?? 0);
            if ($price <= 0) $this->respond(422,['message'=>'Validation error','errors'=>['price'=>['Harga harus lebih dari 0.']]]);
            $created = (new Product())->create(['name'=>$name,'category'=>strtoupper(trim((string)($_POST['category'] ?? 'OBAT'))),'description'=>trim((string)($_POST['description'] ?? '')),'price'=>$price,'image'=>$upload['path']]);
            $this->respond(201,['message'=>'Produk berhasil ditambahkan','data'=>$this->normalize($created)]);
        }
        if (preg_match('#^/api/programs/(\\d+)$#',$path,$m)) {
            $this->requireAuth();
            $id=(int)$m[1];
            $effective = $method;
            if ($method === 'POST' && ($_POST['_method'] ?? '') === 'PUT') $effective='PUT';
            $model = new Product();
            if ($effective === 'PUT' || $effective === 'PATCH') {
                $old=$model->findById($id);
                if (!$old) $this->respond(404,['message'=>'Produk tidak ditemukan']);
                $name=trim((string)($_POST['name'] ?? $old['name']));
                $price=(int)($_POST['price'] ?? $old['price']);
                if ($name==='' || $price<=0) $this->respond(422,['message'=>'Validation error','errors'=>['product'=>['Nama dan harga harus valid.']]]);
                $image=$old['image'];
                $upload=$this->uploadImage(false);
                if (!$upload['ok']) $this->respond(422,['message'=>'Validation error','errors'=>['image'=>[$upload['error']]]]);
                if ($upload['path']) { $this->removeImage($old['image']); $image=$upload['path']; }
                $updated=$model->update($id,['name'=>$name,'category'=>strtoupper(trim((string)($_POST['category'] ?? $old['category']))),'description'=>trim((string)($_POST['description'] ?? $old['description'])),'price'=>$price,'image'=>$image]);
                $this->respond(200,['message'=>'Produk berhasil diperbarui','data'=>$this->normalize($updated)]);
            }
            if ($method === 'DELETE') {
                $deleted=$model->delete($id);
                if (!$deleted) $this->respond(404,['message'=>'Produk tidak ditemukan']);
                $this->removeImage($deleted['image'] ?? null);
                $this->respond(200,['message'=>'Produk berhasil dihapus','data'=>$deleted]);
            }
        }
        $this->respond(404,['message'=>'Endpoint tidak ditemukan']);
    }
}

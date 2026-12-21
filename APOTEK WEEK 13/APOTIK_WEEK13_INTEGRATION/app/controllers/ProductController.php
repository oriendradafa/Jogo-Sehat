<?php
/** Controller: menerima request, memvalidasi file upload, menyimpan & menghapus dari storage, lalu menentukan View. */
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private Product $model;

    public function __construct() {
        $this->model = new Product();
    }

    private function validateAndStoreImage(array $files, string $field = 'image'): array {
        if (!isset($files[$field]) || $files[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'Validation error (required): File gambar wajib dipilih.'];
        }
        if ($files[$field]['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Terjadi kesalahan saat mengunggah file (Kode: ' . $files[$field]['error'] . ').'];
        }

        $file = $files[$field];
        $maxBytes = 2048 * 1024;
        if ($file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'Validation error (max:2048): Ukuran gambar melebihi batas maksimal 2048 KB (2 MB).'];
        }

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        ];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!isset($allowedMimes[$mime]) || @getimagesize($file['tmp_name']) === false) {
            return ['ok' => false, 'error' => 'Validation error (image): File yang diunggah harus berupa gambar (JPG, PNG, GIF, atau WEBP).'];
        }

        $storageDir = __DIR__ . '/../../storage/app/public/programs';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0777, true);
        }

        $filename = bin2hex(random_bytes(8)) . '.' . $allowedMimes[$mime];
        $destination = $storageDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['ok' => false, 'error' => 'Gagal menyimpan file fisik ke storage.'];
        }

        return ['ok' => true, 'path' => 'programs/' . $filename];
    }

    public function index(): array {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $keyword = trim($_GET['search'] ?? '');
        $notice = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'add_cart') {
                $product = $this->model->findById((int)($_POST['product_id'] ?? 0));
                if ($product) {
                    $_SESSION['cart_count'] = ($_SESSION['cart_count'] ?? 0) + 1;
                    $notice = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . ' berhasil ditambahkan ke keranjang.';
                }
            }

            if ($action === 'upload_product') {
                $name = trim($_POST['name'] ?? '');
                $category = strtoupper(trim($_POST['category'] ?? 'OBAT'));
                $price = (int)($_POST['price'] ?? 0);
                $description = trim($_POST['description'] ?? '');

                if ($name === '' || $price <= 0) {
                    $error = 'Nama produk dan harga wajib diisi dengan benar.';
                } else {
                    $upload = $this->validateAndStoreImage($_FILES, 'image');
                    if (!$upload['ok']) {
                        $error = $upload['error'];
                    } else {
                        $this->model->create([
                            'name' => $name,
                            'category' => $category ?: 'OBAT',
                            'price' => $price,
                            'description' => $description ?: 'Produk kesehatan Apotek Sehat.',
                            'image' => $upload['path'],
                        ]);
                        $notice = 'Produk "' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" berhasil disimpan! Path file: ' . htmlspecialchars($upload['path'], ENT_QUOTES, 'UTF-8');
                    }
                }
            }

            // Hapus produk dari database JSON dan hapus file fisiknya di storage jika ada
            if ($action === 'delete_product') {
                $productId = (int)($_POST['product_id'] ?? 0);
                $deleted = $this->model->delete($productId);
                if ($deleted) {
                    if (!empty($deleted['image'])) {
                        $storageRoot = realpath(__DIR__ . '/../../storage/app/public');
                        $targetFile = realpath($storageRoot . '/' . $deleted['image']);
                        if ($storageRoot && $targetFile && str_starts_with($targetFile, $storageRoot) && is_file($targetFile)) {
                            @unlink($targetFile);
                        }
                    }
                    $notice = 'Produk "' . htmlspecialchars($deleted['name'], ENT_QUOTES, 'UTF-8') . '" berhasil dihapus.';
                } else {
                    $error = 'Produk tidak ditemukan atau sudah dihapus.';
                }
            }
        }

        if (isset($_GET['login'])) $notice = 'Fitur login akan dikembangkan pada tahap berikutnya.';

        return [
            'products' => $this->model->search($keyword),
            'keyword' => $keyword,
            'cartCount' => (int)($_SESSION['cart_count'] ?? 0),
            'notice' => $notice,
            'error' => $error,
        ];
    }
}

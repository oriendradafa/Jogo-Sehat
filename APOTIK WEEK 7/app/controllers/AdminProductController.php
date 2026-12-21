<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers.php';
class AdminProductController {
    private Product $model;
    public function __construct() { $this->model = new Product(); }
    private function validate(): array {
        $name = trim($_POST['name'] ?? ''); $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? ''); $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
        $icon = trim($_POST['icon'] ?? '💊');
        if ($name === '' || $category === '' || $description === '' || $price === false || $price < 0) {
            throw new InvalidArgumentException('Nama, kategori, deskripsi wajib diisi dan harga harus berupa angka nol atau lebih.');
        }
        return ['name'=>$name, 'category'=>$category, 'description'=>$description, 'price'=>$price, 'icon'=>$icon !== '' ? $icon : '💊'];
    }
    public function index(): array {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $action = $_GET['action'] ?? 'list'; $errors = []; $editing = null;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            verify_csrf(); $postAction = $_POST['action'] ?? '';
            try {
                if ($postAction === 'create') { $this->model->create($this->validate()); set_flash('success','Produk berhasil ditambahkan.'); }
                elseif ($postAction === 'update') { $this->model->update((int)($_POST['id'] ?? 0), $this->validate()); set_flash('success','Produk berhasil diperbarui.'); }
                elseif ($postAction === 'delete') { $this->model->delete((int)($_POST['id'] ?? 0)); set_flash('success','Produk berhasil dihapus.'); }
                header('Location: index.php?page=admin'); exit;
            } catch (InvalidArgumentException $ex) { $errors[] = $ex->getMessage(); $action = $postAction === 'create' ? 'create' : 'edit'; }
        }
        if ($action === 'edit') { $editing = $this->model->findById((int)($_GET['id'] ?? $_POST['id'] ?? 0)); if (!$editing) { set_flash('error','Produk tidak ditemukan.'); header('Location: index.php?page=admin'); exit; } }
        return ['products'=>$this->model->getAll(), 'editing'=>$editing, 'action'=>$action, 'errors'=>$errors, 'flash'=>get_flash(), 'csrf'=>csrf_token()];
    }
}

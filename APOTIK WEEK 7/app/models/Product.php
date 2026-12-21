<?php
require_once __DIR__ . '/../core/Database.php';
/** Model produk: seluruh operasi data menggunakan MySQL dan prepared statement. */
class Product {
    private PDO $db;
    public function __construct() { $this->db = Database::connection(); }
    public function getAll(): array {
        return $this->db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
    }
    public function search(string $keyword): array {
        if (trim($keyword) === '') return $this->getAll();
        $stmt = $this->db->prepare('SELECT * FROM products WHERE name LIKE :q OR category LIKE :q OR description LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => '%' . trim($keyword) . '%']); return $stmt->fetchAll();
    }
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = ?'); $stmt->execute([$id]);
        $row = $stmt->fetch(); return $row ?: null;
    }
    public function create(array $data): int {
        $stmt = $this->db->prepare('INSERT INTO products (name, category, description, price, icon, created_at, updated_at) VALUES (:name,:category,:description,:price,:icon,NOW(),NOW())');
        $stmt->execute($data); return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE products SET name=:name, category=:category, description=:description, price=:price, icon=:icon, updated_at=NOW() WHERE id=:id');
        return $stmt->execute($data);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?'); return $stmt->execute([$id]);
    }
}

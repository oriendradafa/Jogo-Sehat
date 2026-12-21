<?php
/** Model: sumber dan pengolahan data produk apotek (mendukung kolom/field image & hapus produk). */
class Product {
    private string $dataFile;
    private array $defaultProducts = [
        ['id'=>1,'name'=>'Paracetamol 500mg','category'=>'OBAT','description'=>'Membantu meredakan demam dan nyeri.','price'=>10000,'icon'=>'💊','image'=>null],
        ['id'=>2,'name'=>'Vitamin C 500mg','category'=>'VITAMIN','description'=>'Membantu memenuhi kebutuhan vitamin C.','price'=>25000,'icon'=>'🍊','image'=>null],
        ['id'=>3,'name'=>'Hand Sanitizer','category'=>'KESEHATAN','description'=>'Membersihkan tangan dari kuman.','price'=>15000,'icon'=>'🧴','image'=>null],
        ['id'=>4,'name'=>'Plester Luka','category'=>'P3K','description'=>'Perlengkapan untuk luka ringan.','price'=>8000,'icon'=>'🩹','image'=>null],
    ];

    public function __construct() {
        $this->dataFile = __DIR__ . '/../../data/products.json';
        if (!is_dir(dirname($this->dataFile))) {
            mkdir(dirname($this->dataFile), 0777, true);
        }
        if (!is_file($this->dataFile)) {
            $this->saveAll($this->defaultProducts);
        }
    }

    private function loadAll(): array {
        $json = file_get_contents($this->dataFile);
        $data = json_decode($json ?: '[]', true);
        return is_array($data) ? $data : $this->defaultProducts;
    }

    private function saveAll(array $products): void {
        file_put_contents($this->dataFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function getAll(): array {
        return $this->loadAll();
    }

    public function search(string $keyword): array {
        $products = $this->loadAll();
        // Gunakan mbstring bila tersedia; fallback menjaga pencarian tetap berjalan pada PHP minimal.
        $lower = static fn(string $value): string => function_exists('mb_strtolower')
            ? mb_strtolower($value, 'UTF-8')
            : strtolower($value);
        $keyword = $lower(trim($keyword));
        if ($keyword === '') return $products;
        return array_values(array_filter($products, function ($product) use ($keyword, $lower) {
            return str_contains($lower($product['name'].' '.$product['category'].' '.$product['description']), $keyword);
        }));
    }

    public function findById(int $id): ?array {
        foreach ($this->loadAll() as $product) {
            if ((int)$product['id'] === $id) return $product;
        }
        return null;
    }

    public function create(array $attributes): array {
        $products = $this->loadAll();
        $maxId = 0;
        foreach ($products as $p) {
            if ((int)$p['id'] > $maxId) $maxId = (int)$p['id'];
        }
        $newProduct = [
            'id' => $maxId + 1,
            'name' => $attributes['name'],
            'category' => $attributes['category'] ?? 'OBAT',
            'description' => $attributes['description'] ?? '',
            'price' => (int)($attributes['price'] ?? 0),
            'icon' => $attributes['icon'] ?? '💊',
            'image' => $attributes['image'] ?? null,
        ];
        $products[] = $newProduct;
        $this->saveAll($products);
        return $newProduct;
    }

    public function update(int $id, array $attributes): ?array {
        $products = $this->loadAll();
        $updated = null;
        foreach ($products as &$product) {
            if ((int)$product['id'] === $id) {
                foreach (['name','category','description','price','image'] as $field) {
                    if (array_key_exists($field, $attributes)) $product[$field] = $attributes[$field];
                }
                $product['price'] = (int)$product['price'];
                $updated = $product;
                break;
            }
        }
        unset($product);
        if ($updated !== null) $this->saveAll($products);
        return $updated;
    }

    public function delete(int $id): ?array {
        $products = $this->loadAll();
        $deleted = null;
        $remaining = [];
        foreach ($products as $product) {
            if ((int)$product['id'] === $id && $deleted === null) {
                $deleted = $product;
                continue;
            }
            $remaining[] = $product;
        }
        if ($deleted !== null) {
            $this->saveAll($remaining);
        }
        return $deleted;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Paracetamol 500mg', 'category' => 'OBAT', 'description' => 'Membantu meredakan demam dan nyeri.', 'price' => 10000, 'icon' => '💊'],
            ['name' => 'Vitamin C 500mg', 'category' => 'VITAMIN', 'description' => 'Membantu memenuhi kebutuhan vitamin C.', 'price' => 25000, 'icon' => '🍊'],
            ['name' => 'Hand Sanitizer', 'category' => 'KESEHATAN', 'description' => 'Membersihkan tangan dari kuman.', 'price' => 15000, 'icon' => '🧴'],
            ['name' => 'Plester Luka', 'category' => 'P3K', 'description' => 'Perlengkapan untuk luka ringan.', 'price' => 8000, 'icon' => '🩹'],
        ];

        foreach ($items as $item) {
            Product::create($item);
        }
    }
}

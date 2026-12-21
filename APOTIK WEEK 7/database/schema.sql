-- Week 9: struktur database untuk manajemen produk Apotek Sehat
CREATE DATABASE IF NOT EXISTS apotek_sehat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apotek_sehat;

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    price INT UNSIGNED NOT NULL DEFAULT 0,
    icon VARCHAR(20) NOT NULL DEFAULT '💊',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products (name, category, description, price, icon)
SELECT * FROM (
    SELECT 'Paracetamol 500mg','OBAT','Membantu meredakan demam dan nyeri.',10000,'💊' UNION ALL
    SELECT 'Vitamin C 500mg','VITAMIN','Membantu memenuhi kebutuhan vitamin C.',25000,'🍊' UNION ALL
    SELECT 'Hand Sanitizer','KESEHATAN','Membersihkan tangan dari kuman.',15000,'🧴' UNION ALL
    SELECT 'Plester Luka','P3K','Perlengkapan untuk luka ringan.',8000,'🩹'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM products LIMIT 1);

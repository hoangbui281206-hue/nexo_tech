-- =========================================================
-- DONG BO 9 SAN PHAM MOI CHO DATABASE hpc_phone
-- Them danh muc vivo, realme, HONOR neu chua co.
-- Them 9 san pham neu chua co theo ten.
-- Them 2 bien the mau cho moi san pham neu chua co.
-- Khong xoa/sua 25 san pham cu.
-- =========================================================

START TRANSACTION;

-- 1. Them 3 danh muc con thieu (khong tao trung slug)
INSERT INTO categories (name, slug, description, status)
SELECT x.name, x.slug, x.description, 1
FROM (
    SELECT 'vivo' AS name, 'vivo' AS slug, 'Dien thoai thuong hieu vivo' AS description
    UNION ALL
    SELECT 'realme', 'realme', 'Dien thoai thuong hieu realme'
    UNION ALL
    SELECT 'HONOR', 'honor', 'Dien thoai thuong hieu HONOR'
) AS x
WHERE NOT EXISTS (
    SELECT 1 FROM categories c WHERE c.slug = x.slug
);

-- 2. Them 9 san pham con thieu.
-- ID de AUTO_INCREMENT tu tao, khong chen ID thu cong.
-- Gia va gia khuyen mai theo du lieu da cap nhat truoc do.
INSERT INTO products
    (name, price, sale_price, image, description, category_id, stock, status, specifications)
SELECT
    d.name,
    d.price,
    d.sale_price,
    d.image,
    d.description,
    c.id,
    d.stock,
    1,
    d.specifications
FROM (
    SELECT
        'vivo V50 5G' AS name, 12990000.00 AS price, 11990000.00 AS sale_price,
        'https://placehold.co/600x450?text=vivo+V50' AS image,
        'Dien thoai vivo V50 5G, bo nho 256GB.' AS description,
        'vivo' AS category_slug, 10 AS stock,
        'RAM 12GB; Bo nho 256GB; Mau Hong, Den' AS specifications
    UNION ALL SELECT
        'vivo V40 5G', 11990000.00, 9990000.00,
        'https://placehold.co/600x450?text=vivo+V40',
        'Dien thoai vivo V40 5G, bo nho 256GB.',
        'vivo', 8, 'RAM 12GB; Bo nho 256GB; Mau Tim, Bac'
    UNION ALL SELECT
        'vivo Y29 5G', 6990000.00, 6490000.00,
        'https://placehold.co/600x450?text=vivo+Y29',
        'Dien thoai vivo Y29 5G, bo nho 128GB.',
        'vivo', 16, 'RAM 6GB; Bo nho 128GB; Mau Nau, Trang'
    UNION ALL SELECT
        'realme 14 Pro 5G', 10990000.00, 9990000.00,
        'https://placehold.co/600x450?text=realme+14+Pro',
        'Dien thoai realme 14 Pro 5G, bo nho 256GB.',
        'realme', 10, 'RAM 8GB; Bo nho 256GB; Mau Tim, Xam'
    UNION ALL SELECT
        'realme 13 Plus 5G', 8990000.00, 7990000.00,
        'https://placehold.co/600x450?text=realme+13+Plus',
        'Dien thoai realme 13 Plus 5G, bo nho 256GB.',
        'realme', 12, 'RAM 8GB; Bo nho 256GB; Mau Hong, Xanh'
    UNION ALL SELECT
        'realme C75', 6990000.00, 6290000.00,
        'https://placehold.co/600x450?text=realme+C75',
        'Dien thoai realme C75, bo nho 256GB.',
        'realme', 16, 'RAM 8GB; Bo nho 256GB; Mau Vang, Den'
    UNION ALL SELECT
        'HONOR Magic7 Pro', 27990000.00, 25990000.00,
        'https://placehold.co/600x450?text=HONOR+Magic7+Pro',
        'Dien thoai HONOR Magic7 Pro, bo nho 512GB.',
        'honor', 6, 'RAM 12GB; Bo nho 512GB; Mau Den, Xam'
    UNION ALL SELECT
        'HONOR 200 5G', 12990000.00, 11990000.00,
        'https://placehold.co/600x450?text=HONOR+200',
        'Dien thoai HONOR 200 5G, bo nho 256GB.',
        'honor', 8, 'RAM 12GB; Bo nho 256GB; Mau Den, Trang'
    UNION ALL SELECT
        'HONOR X9c 5G', 8990000.00, 8290000.00,
        'https://placehold.co/600x450?text=HONOR+X9c',
        'Dien thoai HONOR X9c 5G, bo nho 256GB.',
        'honor', 12, 'RAM 12GB; Bo nho 256GB; Mau Tim, Den'
) AS d
INNER JOIN categories c ON c.slug = d.category_slug
WHERE NOT EXISTS (
    SELECT 1 FROM products p WHERE p.name = d.name
);

-- 3. Them bien the mau cho 9 san pham.
-- Gia bien the lay tu gia san pham; ton kho theo tung mau.
-- Neu bien the da ton tai thi bo qua, khong tao trung.
INSERT INTO product_variants
-- Xóa bảng biến thể cũ và dán đoạn code sau vào SQL để tạo bảng product_variants và thêm dữ liệu mẫu

-- ==========================================
-- 1. TAO BANG PRODUCT_VARIANTS
-- ==========================================

CREATE TABLE IF NOT EXISTS product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    color VARCHAR(100) NOT NULL,
    ram VARCHAR(50) NOT NULL,
    storage VARCHAR(50) NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    sale_price DECIMAL(15,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_variant (
        product_id, color, ram, storage
    ),

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- =====================================================
-- TAO BIEN THE CHO 30 SAN PHAM - 7 THUONG HIEU
-- =====================================================

-- 1. BANG TAM LUU CAC MAU SAC
DROP TEMPORARY TABLE IF EXISTS tmp_variant_colors;

CREATE TEMPORARY TABLE tmp_variant_colors (
    product_name VARCHAR(255) NOT NULL,
    color VARCHAR(100) NOT NULL
);

INSERT INTO tmp_variant_colors (product_name, color) VALUES

-- APPLE
('iPhone 16', 'Đen'),
('iPhone 16', 'Trắng'),
('iPhone 16', 'Hồng'),
('iPhone 16', 'Xanh Mòng Két'),
('iPhone 16', 'Xanh Lưu Ly'),

('iPhone 16 Plus', 'Đen'),
('iPhone 16 Plus', 'Trắng'),
('iPhone 16 Plus', 'Hồng'),
('iPhone 16 Plus', 'Xanh Mòng Két'),
('iPhone 16 Plus', 'Xanh Lưu Ly'),

('iPhone 16 Pro', 'Titan Đen'),
('iPhone 16 Pro', 'Titan Trắng'),
('iPhone 16 Pro', 'Titan Tự Nhiên'),
('iPhone 16 Pro', 'Titan Sa Mạc'),

('iPhone 16 Pro Max', 'Titan Đen'),
('iPhone 16 Pro Max', 'Titan Trắng'),
('iPhone 16 Pro Max', 'Titan Tự Nhiên'),
('iPhone 16 Pro Max', 'Titan Sa Mạc'),

('iPhone 15 Plus', 'Đen'),
('iPhone 15 Plus', 'Xanh Dương'),
('iPhone 15 Plus', 'Xanh Lá'),
('iPhone 15 Plus', 'Vàng'),
('iPhone 15 Plus', 'Hồng'),

('iPhone 15 Pro Max', 'Titan Đen'),
('iPhone 15 Pro Max', 'Titan Trắng'),
('iPhone 15 Pro Max', 'Titan Xanh'),
('iPhone 15 Pro Max', 'Titan Tự Nhiên'),

-- SAMSUNG
('Samsung Galaxy S25', 'Xanh Navy'),
('Samsung Galaxy S25', 'Xanh Băng'),
('Samsung Galaxy S25', 'Bạc Mờ'),
('Samsung Galaxy S25', 'Xanh Mint'),

('Samsung Galaxy S25 Plus', 'Xanh Navy'),
('Samsung Galaxy S25 Plus', 'Xanh Băng'),
('Samsung Galaxy S25 Plus', 'Bạc Mờ'),
('Samsung Galaxy S25 Plus', 'Xanh Mint'),

('Samsung Galaxy S25 Ultra', 'Đen Titan'),
('Samsung Galaxy S25 Ultra', 'Xám Titan'),
('Samsung Galaxy S25 Ultra', 'Xanh Bạc Titan'),
('Samsung Galaxy S25 Ultra', 'Trắng Bạc Titan'),

('Samsung Galaxy A56 5G', 'Xám Marble'),
('Samsung Galaxy A56 5G', 'Đen Marble'),
('Samsung Galaxy A56 5G', 'Xanh Marble'),
('Samsung Galaxy A56 5G', 'Hồng Marble'),

('Samsung Galaxy A36 5G', 'Tím Hologram'),
('Samsung Galaxy A36 5G', 'Đen Hologram'),
('Samsung Galaxy A36 5G', 'Trắng Hologram'),
('Samsung Galaxy A36 5G', 'Xanh Hologram'),

('Samsung Galaxy Z Flip6', 'Bóng Bạc'),
('Samsung Galaxy Z Flip6', 'Vàng'),
('Samsung Galaxy Z Flip6', 'Xanh Dương'),
('Samsung Galaxy Z Flip6', 'Xanh Mint'),

-- XIAOMI
('Xiaomi 15', 'Đen'),
('Xiaomi 15', 'Trắng'),
('Xiaomi 15', 'Xanh Lá'),

('Xiaomi 14T Pro', 'Đen Titan'),
('Xiaomi 14T Pro', 'Xanh Titan'),
('Xiaomi 14T Pro', 'Xám Titan'),

('Redmi Note 14 Pro 5G', 'Đen Bán Dạ'),
('Redmi Note 14 Pro 5G', 'Xanh San Hô'),
('Redmi Note 14 Pro 5G', 'Tím Oải Hương'),

('Redmi Note 14', 'Đen Bán Dạ'),
('Redmi Note 14', 'Xanh Lime'),
('Redmi Note 14', 'Tím Sương Mai'),

('POCO X7 Pro', 'Đen'),
('POCO X7 Pro', 'Xanh Lá'),
('POCO X7 Pro', 'Vàng'),

-- OPPO
('OPPO Reno13 5G', 'Trắng Thanh Lịch'),
('OPPO Reno13 5G', 'Xanh Phá Cách'),

('OPPO Reno13 F 5G', 'Xám Sang Trọng'),
('OPPO Reno13 F 5G', 'Tím Thời Thượng'),

('OPPO A5 Pro 5G', 'Nâu Mocha'),
('OPPO A5 Pro 5G', 'Hồng Anh Đào'),

('OPPO Find X8', 'Đen Vũ Trụ'),
('OPPO Find X8', 'Xám Tinh Tú'),
('OPPO Find X8', 'Hồng Xà Cừ'),

-- VIVO
('vivo V50 5G', 'Đỏ'),
('vivo V50 5G', 'Xanh'),
('vivo V50 5G', 'Tím'),
('vivo V50 5G', 'Đen'),

('vivo V40 5G', 'Mai Anh Đào'),
('vivo V40 5G', 'Bạc Huyền Vũ'),

('vivo Y29 5G', 'Xanh Băng'),
('vivo Y29 5G', 'Vàng Titan'),
('vivo Y29 5G', 'Đen Kim Cương'),

-- REALME
('realme 14 Pro 5G', 'Trắng Ngọc Trai'),
('realme 14 Pro 5G', 'Xám Nhung'),

('realme 13 Plus 5G', 'Vàng Vinh Quang'),
('realme 13 Plus 5G', 'Tím Huyền Ảo'),

('realme C75', 'Vàng Tia Chớp'),
('realme C75', 'Đen Bão Đêm'),

-- HONOR
('HONOR Magic7 Pro', 'Xám Ánh Trăng'),
('HONOR Magic7 Pro', 'Đen'),

('HONOR 200 5G', 'Trắng Ánh Trăng'),
('HONOR 200 5G', 'Đen Huyền Thoại'),

('HONOR X9c 5G', 'Tím Titan'),
('HONOR X9c 5G', 'Đen Thiên Hà'),
('HONOR X9c 5G', 'Xanh Vân Lam');


-- =====================================================
-- 2. BANG TAM LUU RAM VA DUNG LUONG
-- =====================================================

DROP TEMPORARY TABLE IF EXISTS tmp_variant_configs;

CREATE TEMPORARY TABLE tmp_variant_configs (
    product_name VARCHAR(255) NOT NULL,
    ram VARCHAR(50) NOT NULL,
    storage VARCHAR(50) NOT NULL
);

INSERT INTO tmp_variant_configs
(product_name, ram, storage) VALUES

-- APPLE
('iPhone 16', '8GB', '128GB'),
('iPhone 16', '8GB', '256GB'),
('iPhone 16', '8GB', '512GB'),

('iPhone 16 Plus', '8GB', '128GB'),
('iPhone 16 Plus', '8GB', '256GB'),
('iPhone 16 Plus', '8GB', '512GB'),

('iPhone 16 Pro', '8GB', '128GB'),
('iPhone 16 Pro', '8GB', '256GB'),
('iPhone 16 Pro', '8GB', '512GB'),
('iPhone 16 Pro', '8GB', '1TB'),

('iPhone 16 Pro Max', '8GB', '256GB'),
('iPhone 16 Pro Max', '8GB', '512GB'),
('iPhone 16 Pro Max', '8GB', '1TB'),

('iPhone 15 Plus', '6GB', '128GB'),
('iPhone 15 Plus', '6GB', '256GB'),
('iPhone 15 Plus', '6GB', '512GB'),

('iPhone 15 Pro Max', '8GB', '256GB'),
('iPhone 15 Pro Max', '8GB', '512GB'),
('iPhone 15 Pro Max', '8GB', '1TB'),

-- SAMSUNG
('Samsung Galaxy S25', '12GB', '256GB'),
('Samsung Galaxy S25', '12GB', '512GB'),

('Samsung Galaxy S25 Plus', '12GB', '256GB'),
('Samsung Galaxy S25 Plus', '12GB', '512GB'),

('Samsung Galaxy S25 Ultra', '12GB', '256GB'),
('Samsung Galaxy S25 Ultra', '12GB', '512GB'),
('Samsung Galaxy S25 Ultra', '12GB', '1TB'),

('Samsung Galaxy A56 5G', '8GB', '128GB'),
('Samsung Galaxy A56 5G', '8GB', '256GB'),
('Samsung Galaxy A56 5G', '12GB', '256GB'),

('Samsung Galaxy A36 5G', '8GB', '128GB'),
('Samsung Galaxy A36 5G', '8GB', '256GB'),
('Samsung Galaxy A36 5G', '12GB', '256GB'),

('Samsung Galaxy Z Flip6', '12GB', '256GB'),
('Samsung Galaxy Z Flip6', '12GB', '512GB'),

-- XIAOMI
('Xiaomi 15', '12GB', '256GB'),
('Xiaomi 15', '12GB', '512GB'),

('Xiaomi 14T Pro', '12GB', '256GB'),
('Xiaomi 14T Pro', '12GB', '512GB'),
('Xiaomi 14T Pro', '12GB', '1TB'),

('Redmi Note 14 Pro 5G', '8GB', '256GB'),

('Redmi Note 14', '6GB', '128GB'),
('Redmi Note 14', '8GB', '128GB'),
('Redmi Note 14', '8GB', '256GB'),

('POCO X7 Pro', '8GB', '256GB'),
('POCO X7 Pro', '12GB', '256GB'),

-- OPPO
('OPPO Reno13 5G', '12GB', '256GB'),
('OPPO Reno13 5G', '12GB', '512GB'),

('OPPO Reno13 F 5G', '8GB', '256GB'),
('OPPO Reno13 F 5G', '12GB', '256GB'),
('OPPO Reno13 F 5G', '12GB', '512GB'),

('OPPO A5 Pro 5G', '8GB', '256GB'),

('OPPO Find X8', '12GB', '256GB'),
('OPPO Find X8', '16GB', '512GB'),

-- VIVO
('vivo V50 5G', '12GB', '256GB'),

('vivo V40 5G', '12GB', '256GB'),

('vivo Y29 5G', '6GB', '128GB'),
('vivo Y29 5G', '8GB', '128GB'),
('vivo Y29 5G', '8GB', '256GB'),

-- REALME
('realme 14 Pro 5G', '8GB', '256GB'),
('realme 14 Pro 5G', '12GB', '256GB'),

('realme 13 Plus 5G', '8GB', '256GB'),
('realme 13 Plus 5G', '12GB', '256GB'),

('realme C75', '8GB', '128GB'),
('realme C75', '8GB', '256GB'),

-- HONOR
('HONOR Magic7 Pro', '12GB', '512GB'),

('HONOR 200 5G', '12GB', '256GB'),
('HONOR 200 5G', '12GB', '512GB'),

('HONOR X9c 5G', '12GB', '256GB');


-- =====================================================
-- 3. KIEM TRA TEN SAN PHAM CO TON TAI KHONG
-- =====================================================

SELECT DISTINCT
    cfg.product_name AS product_chua_tim_thay
FROM tmp_variant_configs cfg
LEFT JOIN products p
    ON p.name = cfg.product_name
WHERE p.id IS NULL;


-- =====================================================
-- 5. THEM BIEN THE MOI
-- =====================================================

INSERT INTO product_variants
(
    product_id,
    color,
    ram,
    storage,
    price,
    sale_price,
    stock,
    status
)

SELECT
    p.id,
    c.color,
    cfg.ram,
    cfg.storage,
    p.price,
    COALESCE(p.sale_price, p.price),
    1,
    1

FROM products p

INNER JOIN tmp_variant_colors c
    ON c.product_name = p.name

INNER JOIN tmp_variant_configs cfg
    ON cfg.product_name = p.name;

COMMIT;


-- =====================================================
-- 6. KIEM TRA SO LUONG BIEN THE THEO SAN PHAM
-- =====================================================

SELECT
    p.id,
    p.name AS product_name,
    COUNT(pv.id) AS total_variants

FROM products p

LEFT JOIN product_variants pv
    ON pv.product_id = p.id

WHERE p.name IN (
    SELECT product_name
    FROM tmp_variant_configs
)

GROUP BY p.id, p.name

ORDER BY p.id;


-- =====================================================
-- 7. TONG SO BIEN THE
-- =====================================================

SELECT COUNT(*) AS total_variants
FROM product_variants;


-- =====================================================
-- 8. KIEM TRA SAN PHAM CHUA CO BIEN THE
-- =====================================================

SELECT
    p.id,
    p.name

FROM products p

LEFT JOIN product_variants pv
    ON pv.product_id = p.id

WHERE p.name IN (
    SELECT product_name
    FROM tmp_variant_configs
)

AND pv.id IS NULL;

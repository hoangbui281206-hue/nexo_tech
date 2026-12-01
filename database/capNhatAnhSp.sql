-- Thêm cột ảnh vào bảng biến thể
ALTER TABLE product_variants
ADD COLUMN image VARCHAR(255) NULL AFTER storage;


UPDATE products
SET image = CASE id
    WHEN 1 THEN '/assets/uploads/products/ip15.jpg'
    WHEN 2 THEN '/assets/uploads/products/ssglxs24.jpg'
    WHEN 3 THEN '/assets/uploads/products/xiaomi14t.jpg'
    WHEN 4 THEN '/assets/uploads/products/oppo_reno12_5G.jpg'
    WHEN 5 THEN '/assets/uploads/products/ip16.jpg'
    WHEN 6 THEN '/assets/uploads/products/ip16plus.jpg'
    WHEN 7 THEN '/assets/uploads/products/ip16pro.jpg'
    WHEN 8 THEN '/assets/uploads/products/ip16prm.jpg'
    WHEN 9 THEN '/assets/uploads/products/ip15plus.jpg'
    WHEN 10 THEN '/assets/uploads/products/ip15prm.jpg'

    WHEN 23 THEN '/assets/uploads/products/oppo_reno13F_5G.jpg'
    WHEN 24 THEN '/assets/uploads/products/oppo_a5_pro5G.jpg'
    WHEN 25 THEN '/assets/uploads/products/oppo_find_x8.jpg'

    WHEN 26 THEN '/assets/uploads/products/vivoV50_5G.jpg'
    WHEN 27 THEN '/assets/uploads/products/vivoV40_5G.jpg'
    WHEN 28 THEN '/assets/uploads/products/vivoY29_5G.jpg'

    WHEN 29 THEN '/assets/uploads/products/realme14pro5G.jpg'
    WHEN 30 THEN '/assets/uploads/products/realme13plus5G.jpg'
    WHEN 31 THEN '/assets/uploads/products/realmeC75.jpg'

    WHEN 32 THEN '/assets/uploads/products/hono_magic7pro.jpg'
    WHEN 33 THEN '/assets/uploads/products/hono200_5G.jpg'

    ELSE image
END
WHERE id IN (
    1,2,3,4,5,6,7,8,9,10,
    23,24,25,26,27,28,
    29,30,31,32,33
);

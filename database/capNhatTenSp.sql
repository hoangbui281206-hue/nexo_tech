-- Làm bước này trước rồi mới chạy cap_nhat_them_sp-danhmuc.sql
-- 1. Xóa dung lượng ở cuối tên sản phẩm
UPDATE products
SET name = REGEXP_REPLACE(
    name,
    ' (128GB|256GB|512GB|1TB)$',
    ''
)
WHERE name REGEXP ' (128GB|256GB|512GB|1TB)$';

-- 2. Thêm cột specifications nếu chưa tồn tại (MySQL 8.0+)
ALTER TABLE products
ADD COLUMN IF NOT EXISTS specifications TEXT NULL;
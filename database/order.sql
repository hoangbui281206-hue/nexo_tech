-- Thêm 2 cột payment_method và payment_status vào bảng orders
ALTER TABLE orders
ADD COLUMN payment_method VARCHAR(50) NOT NULL DEFAULT 'cod',
ADD COLUMN payment_status VARCHAR(50) NOT NULL DEFAULT 'unpaid';
ADD COLUMN transaction_id VARCHAR(100) NULL;
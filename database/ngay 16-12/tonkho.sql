ALTER TABLE order_items
ADD COLUMN variant_id INT NULL AFTER product_id;

ALTER TABLE order_items
ADD INDEX idx_order_items_variant_id (variant_id);
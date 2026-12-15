-- Thêm trạng thái mới 'cancel_requested' vào cột status của bảng orders
ALTER TABLE orders
MODIFY COLUMN status ENUM(
    'pending',
    'confirmed',
    'shipping',
    'completed',
    'cancelled',
    'cancel_requested'
) NOT NULL DEFAULT 'pending';
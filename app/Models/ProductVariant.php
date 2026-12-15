<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;

class ProductVariant extends BaseModel
{
    /**
     * Lấy các biến thể đang hoạt động của một sản phẩm
     */
    public function allByProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM product_variants
             WHERE product_id = :product_id
             AND status = 1
             ORDER BY id ASC"
        );

        $stmt->execute([
            'product_id' => $productId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Lấy tất cả biến thể của một sản phẩm dành cho Admin
     */
    public function allAdminByProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM product_variants
             WHERE product_id = :product_id
             ORDER BY id DESC"
        );

        $stmt->execute([
            'product_id' => $productId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Lấy toàn bộ biến thể dành cho Admin
     */
    public function allAdmin(): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                pv.*,
                p.name AS product_name
             FROM product_variants pv
             LEFT JOIN products p
                ON pv.product_id = p.id
             ORDER BY pv.id DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Tìm kiếm biến thể dành cho Admin
     */
    public function searchAdmin(string $keyword): array
    {
        $sql = "
            SELECT
                pv.*,
                p.name AS product_name
            FROM product_variants pv
            LEFT JOIN products p
                ON pv.product_id = p.id
            WHERE
                p.name LIKE :product_name
                OR pv.color LIKE :color
                OR pv.ram LIKE :ram
                OR pv.storage LIKE :storage
            ORDER BY pv.id DESC
        ";

        $search = '%' . trim($keyword) . '%';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'product_name' => $search,
            'color' => $search,
            'ram' => $search,
            'storage' => $search
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Tìm biến thể theo ID
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM product_variants
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $variant = $stmt->fetch();

        return $variant ?: null;
    }

    /**
     * Tìm biến thể đang hoạt động thuộc một sản phẩm
     */
    public function findByProduct(
        int $variantId,
        int $productId
    ): ?array {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM product_variants
             WHERE id = :variant_id
             AND product_id = :product_id
             AND status = 1
             LIMIT 1"
        );

        $stmt->execute([
            'variant_id' => $variantId,
            'product_id' => $productId
        ]);

        $variant = $stmt->fetch();

        return $variant ?: null;
    }

    /**
     * Thêm biến thể mới
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO product_variants
            (
                product_id,
                color,
                ram,
                storage,
                image,
                price,
                sale_price,
                stock,
                status
            )
            VALUES
            (
                :product_id,
                :color,
                :ram,
                :storage,
                :image,
                :price,
                :sale_price,
                :stock,
                :status
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'product_id' => (int) $data['product_id'],
            'color' => trim($data['color']),
            'ram' => trim($data['ram']),
            'storage' => trim($data['storage']),
            'image' => $data['image'] ?? null,
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'stock' => (int) ($data['stock'] ?? 0),
            'status' => (int) ($data['status'] ?? 1)
        ]);
    }

    /**
     * Cập nhật biến thể
     */
    public function update(
        int $id,
        array $data
    ): bool {
        $sql = "
            UPDATE product_variants
            SET
                color = :color,
                ram = :ram,
                storage = :storage,
                image = :image,
                price = :price,
                sale_price = :sale_price,
                stock = :stock,
                status = :status
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'color' => trim($data['color']),
            'ram' => trim($data['ram']),
            'storage' => trim($data['storage']),
            'image' => $data['image'] ?? null,
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'stock' => (int) ($data['stock'] ?? 0),
            'status' => (int) ($data['status'] ?? 1)
        ]);
    }

    /**
     * Xóa biến thể
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM product_variants
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }

    /**
     * Đếm số biến thể của sản phẩm
     */
    public function countByProduct(int $productId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM product_variants
             WHERE product_id = :product_id"
        );

        $stmt->execute([
            'product_id' => $productId
        ]);

        return (int) $stmt->fetchColumn();
    }

    
    /**
     * Thống kê tổng quan tồn kho
     */
    public function getInventoryStats(): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total_variants,
                COALESCE(SUM(stock), 0) AS total_stock,
                SUM(CASE WHEN stock BETWEEN 1 AND 10 THEN 1 ELSE 0 END) AS low_stock,
                SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) AS out_of_stock
            FROM product_variants
            WHERE status = 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch() ?: [];
    }

    /**
     * Lấy danh sách tồn kho
     */
    public function getInventoryList(
        string $keyword = '',
        string $filter = ''
    ): array {
        $sql = "
            SELECT
                pv.id,
                pv.product_id,
                pv.color,
                pv.ram,
                pv.storage,
                pv.stock,
                pv.status,
                p.name AS product_name
            FROM product_variants pv
            LEFT JOIN products p ON pv.product_id = p.id
            WHERE pv.status = 1
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (
                p.name LIKE :keyword
                OR pv.color LIKE :keyword
                OR pv.ram LIKE :keyword
                OR pv.storage LIKE :keyword
            )";

            $params['keyword'] = '%' . $keyword . '%';
        }

        if ($filter === 'low') {
            $sql .= " AND pv.stock BETWEEN 1 AND 10";
        } elseif ($filter === 'out') {
            $sql .= " AND pv.stock = 0";
        } elseif ($filter === 'available') {
            $sql .= " AND pv.stock > 10";
        }

        $sql .= " ORDER BY pv.stock ASC, pv.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

}

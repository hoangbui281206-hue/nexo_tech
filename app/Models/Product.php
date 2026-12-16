<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;

class Product extends BaseModel
{
    /**
     * Lấy tất cả sản phẩm đang hoạt động
     */
    public function all(): array
    {
        $stmt = $this->db->query(
            "SELECT *
             FROM products
             WHERE status = 1
             ORDER BY id DESC"
        );

        return $stmt->fetchAll();
    }

    
    /**
     * Tìm kiếm và lọc sản phẩm
     */
    public function filter(
        string $keyword = '',
        string $stock = '',
        ?float $minPrice = null,
        ?float $maxPrice = null
    ): array {

        // Tính tổng tồn kho thực tế của sản phẩm
        $totalStockSql = "
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM product_variants pv_check
                    WHERE pv_check.product_id = p.id
                )
                THEN COALESCE((
                    SELECT SUM(pv.stock)
                    FROM product_variants pv
                    WHERE pv.product_id = p.id
                    AND pv.status = 1
                ), 0)
                ELSE p.stock
            END
        ";

        $sql = "
            SELECT
                p.*,
                ($totalStockSql) AS total_stock
            FROM products p
            WHERE p.status = 1
        ";

        $params = [];

        // Tìm kiếm theo tên
        if ($keyword !== '') {
            $sql .= "
                AND p.name LIKE :keyword
            ";

            $params['keyword'] = '%' . $keyword . '%';
        }

        // Lọc sản phẩm còn hàng
        if ($stock === 'in_stock') {
            $sql .= "
                AND ($totalStockSql) > 0
            ";
        }

        // Lọc sản phẩm hết hàng
        if ($stock === 'out_of_stock') {
            $sql .= "
                AND ($totalStockSql) <= 0
            ";
        }

        // Lọc giá thấp nhất
        if ($minPrice !== null && $minPrice > 0) {
            $sql .= "
                AND p.price >= :min_price
            ";

            $params['min_price'] = $minPrice;
        }

        // Lọc giá cao nhất
        if ($maxPrice !== null && $maxPrice > 0) {
            $sql .= "
                AND p.price <= :max_price
            ";

            $params['max_price'] = $maxPrice;
        }

        $sql .= "
            ORDER BY p.id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    /**
     * Lấy tất cả sản phẩm dành cho Admin
     */
    public function allAdmin(): array
    {
        $stmt = $this->db->query(
            "SELECT *
             FROM products
             ORDER BY id DESC"
        );

        return $stmt->fetchAll();
    }

    /**
     * Tìm sản phẩm dành cho khách hàng
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM products
             WHERE id = :id
             AND status = 1
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $product = $stmt->fetch();

        return $product ?: null;
    }

    /**
     * Tìm sản phẩm dành cho Admin
     */
    public function findAdmin(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM products
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $product = $stmt->fetch();

        return $product ?: null;
    }

    /**
     * Thêm sản phẩm
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO products
            (
                name,
                price,
                sale_price,
                image,
                description,
                specifications,
                stock,
                status
            )
            VALUES
            (
                :name,
                :price,
                :sale_price,
                :image,
                :description,
                :specifications,
                :stock,
                :status
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'name' => $data['name'],
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'image' => $data['image'] ?? '',
            'description' => $data['description'] ?? '',
            'specifications' => $data['specifications'] ?? '',
            'stock' => (int) $data['stock'],
            'status' => (int) ($data['status'] ?? 1)
        ]);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE products
            SET
                name = :name,
                price = :price,
                sale_price = :sale_price,
                image = :image,
                description = :description,
                specifications = :specifications,
                stock = :stock,
                status = :status
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'image' => $data['image'] ?? '',
            'description' => $data['description'] ?? '',
            'specifications' => $data['specifications'] ?? '',
            'stock' => (int) $data['stock'],
            'status' => (int) ($data['status'] ?? 1)
        ]);
    }

    /**
     * Tìm kiếm sản phẩm dành cho Admin
     */
    public function search(string $keyword): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM products
             WHERE name LIKE :keyword
             ORDER BY id DESC"
        );

        $stmt->execute([
            'keyword' => '%' . $keyword . '%'
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Đếm tổng số sản phẩm
     */
    public function count(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*)
             FROM products"
        );

        return (int) $stmt->fetchColumn();
    }
}

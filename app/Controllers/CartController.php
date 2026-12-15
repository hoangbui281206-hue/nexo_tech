<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Product;
use App\Models\ProductVariant;


class CartController extends BaseController
{
    /**
     * Hiển thị giỏ hàng
     */
    public function index(): void
    {
        $this->requireLogin();

        $cart = $_SESSION['cart'] ?? [];

        $this->view('cart/index', compact('cart'));
    }

    
    public function add(): void
    {
        $this->requireLogin();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $variantId = (int) ($_POST['variant_id'] ?? 0);

        $productModel = new Product();
        $variantModel = new ProductVariant();

        $product = $productModel->find($productId);

        if (!$product) {
            $_SESSION['flash'] = 'Sản phẩm không tồn tại.';
            $this->redirect('/products');
            return;
        }

        // Kiểm tra sản phẩm có biến thể hay không
        $variantCount = $variantModel->countByProduct($productId);

        if ($variantCount > 0) {
            // Sản phẩm có biến thể nhưng khách chưa chọn
            if ($variantId <= 0) {
                $_SESSION['flash'] = 'Vui lòng chọn phiên bản sản phẩm.';
                $this->redirect('/products/' . $productId);
                return;
            }

            // Tìm biến thể đang kinh doanh thuộc sản phẩm
            $variant = $variantModel->findByProduct(
                $variantId,
                $productId
            );

            if (!$variant) {
                $_SESSION['flash'] = 'Biến thể không hợp lệ hoặc đã ngừng kinh doanh.';
                $this->redirect('/products/' . $productId);
                return;
            }

            if ((int) $variant['stock'] < 1) {
                $_SESSION['flash'] = 'Biến thể này đã hết hàng.';
                $this->redirect('/products/' . $productId);
                return;
            }

            // Tạo khóa riêng cho từng biến thể
            $cartId = 'variant_' . $variantId;

            $price = (float) (
                $variant['sale_price'] ?: $variant['price']
            );

            $image = !empty($variant['image'])
                ? $variant['image']
                : $product['image'];

            $name = $product['name']
                . ' - ' . $variant['color']
                . ' - ' . $variant['ram']
                . ' - ' . $variant['storage'];

            // Kiểm tra số lượng hiện tại trong giỏ
            $currentQuantity = (int) (
                $_SESSION['cart'][$cartId]['quantity'] ?? 0
            );

            if ($currentQuantity >= (int) $variant['stock']) {
                $_SESSION['flash'] = 'Số lượng trong giỏ đã đạt tồn kho hiện tại.';
                $this->redirect('/cart');
                return;
            }

            if (!isset($_SESSION['cart'][$cartId])) {
                $_SESSION['cart'][$cartId] = [
                    'id' => $productId,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'name' => $name,
                    'price' => $price,
                    'image' => $image,
                    'quantity' => 0
                ];
            }

            $_SESSION['cart'][$cartId]['quantity']++;

        } else {
            // Sản phẩm không có biến thể: giữ logic cũ
            if ((int) $product['stock'] < 1) {
                $_SESSION['flash'] = 'Sản phẩm đã hết hàng.';
                $this->redirect('/products');
                return;
            }

            $cartId = $productId;

            $currentQuantity = (int) (
                $_SESSION['cart'][$cartId]['quantity'] ?? 0
            );

            if ($currentQuantity >= (int) $product['stock']) {
                $_SESSION['flash'] = 'Số lượng trong giỏ đã đạt tồn kho hiện tại.';
                $this->redirect('/cart');
                return;
            }

            if (!isset($_SESSION['cart'][$cartId])) {
                $_SESSION['cart'][$cartId] = [
                    'id' => $productId,
                    'product_id' => $productId,
                    'variant_id' => null,
                    'name' => $product['name'],
                    'price' => (float) (
                        $product['sale_price'] ?: $product['price']
                    ),
                    'image' => $product['image'],
                    'quantity' => 0
                ];
            }

            $_SESSION['cart'][$cartId]['quantity']++;
        }

        $_SESSION['flash'] = 'Đã thêm sản phẩm vào giỏ hàng.';
        $this->redirect('/cart');
    }


    
    public function update(): void
    {
        $this->requireLogin();

        $cartId = $_POST['product_id'] ?? '';
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if (
            $cartId === ''
            || !isset($_SESSION['cart'][$cartId])
        ) {
            $_SESSION['flash'] = 'Sản phẩm không tồn tại trong giỏ hàng.';
            $this->redirect('/cart');
            return;
        }

        if ($quantity < 1) {
            $quantity = 1;
        }

        if ($quantity > 20) {
            $quantity = 20;
        }

        $item = $_SESSION['cart'][$cartId];

        // Kiểm tra tồn kho theo biến thể
        if (isset($item['variant_id']) &&
            $item['variant_id'] !== null
        ) {
            $variant = (new \App\Models\ProductVariant())
                ->findByProduct(
                    (int) $item['variant_id'],
                    (int) $item['product_id']
                );

            if (!$variant || (int) $variant['stock'] < 1) {
                $_SESSION['flash'] = 'Biến thể không còn kinh doanh hoặc đã hết hàng.';
                unset($_SESSION['cart'][$cartId]);
                $this->redirect('/cart');
                return;
            }

            $quantity = min($quantity, (int) $variant['stock']);
        } else {
            $product = (new Product())->find(
                (int) $item['product_id']
            );

            if (!$product || (int) $product['stock'] < 1) {
                $_SESSION['flash'] = 'Sản phẩm đã hết hàng.';
                unset($_SESSION['cart'][$cartId]);
                $this->redirect('/cart');
                return;
            }

            $quantity = min($quantity, (int) $product['stock']);
        }

        $_SESSION['cart'][$cartId]['quantity'] = $quantity;

        $_SESSION['flash'] = 'Đã cập nhật giỏ hàng.';
        $this->redirect('/cart');
    }


    
    public function remove(): void
    {
        $this->requireLogin();

        $cartId = $_POST['product_id'] ?? '';

        if (
            $cartId !== ''
            && isset($_SESSION['cart'][$cartId])
        ) {
            unset($_SESSION['cart'][$cartId]);
            $_SESSION['flash'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
        }

        $this->redirect('/cart');
    }

}

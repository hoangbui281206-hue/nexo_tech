<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Mailer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
class AdminController extends BaseController
{
    /**
     * Kiểm tra quyền Admin cho tất cả trang quản trị.
     */
    private function checkAdmin(): void
    {
        $this->requireAdmin();
    }

    /**
     * Dashboard quản trị
     */
    public function index(): void
    {
        $this->checkAdmin();

        $productModel = new Product();
        $orderModel = new Order();
        $userModel = new User();

        $totalProducts = $productModel->count();
        $totalOrders = $orderModel->count();
        $totalUsers = $userModel->count();
        $totalRevenue = $orderModel->totalRevenue();
        $latestOrders = $orderModel->latest(5);

        $this->view(
            'admin/index',
            compact(
                'totalProducts',
                'totalOrders',
                'totalUsers',
                'totalRevenue',
                'latestOrders'
            )
        );
    }

    /**
     * Danh sách và quản lý sản phẩm
     */
    public function products(): void
    {
        $this->checkAdmin();

        $productModel = new Product();

        $keyword = trim($_GET['keyword'] ?? '');
        $stockFilter = trim($_GET['stock'] ?? '');

        $minPriceInput = trim($_GET['min_price'] ?? '');
        $maxPriceInput = trim($_GET['max_price'] ?? '');

        $minPrice = $this->parsePrice($minPriceInput);
        $maxPrice = $this->parsePrice($maxPriceInput);

        if (
            $keyword !== ''
            || $stockFilter !== ''
            || $minPrice !== null
            || $maxPrice !== null
        ) {
            $products = $productModel->filter(
                $keyword,
                $stockFilter,
                $minPrice,
                $maxPrice
            );
        } else {
            $products = $productModel->allAdmin();
        }

        $this->view(
            'admin/products',
            compact(
                'products',
                'keyword',
                'stockFilter',
                'minPriceInput',
                'maxPriceInput'
            )
        );
    }

    /**
     * Hiển thị form thêm sản phẩm
     */
    public function createProductForm(): void
    {
        $this->checkAdmin();

        $this->view('admin/products-create');
    }

    /**
     * Thêm sản phẩm
     */
    public function createProduct(): void
    {
        $this->checkAdmin();

        $name = trim($_POST['name'] ?? '');
        $price = $this->parsePrice($_POST['price'] ?? '');
        $stock = (int) ($_POST['stock'] ?? 0);

        if (
            $name === ''
            || $price === null
            || $price <= 0
            || $stock < 0
        ) {
            $_SESSION['flash'] =
                'Vui lòng nhập tên, giá và số lượng tồn kho hợp lệ.';

            $this->redirect('/admin/products/create');
            return;
        }

        $salePrice = $this->parsePrice(
            $_POST['sale_price'] ?? ''
        );

        if (
            $salePrice !== null
            && $salePrice > 0
            && $salePrice >= $price
        ) {
            $_SESSION['flash'] =
                'Giá khuyến mãi phải nhỏ hơn giá gốc.';

            $this->redirect('/admin/products/create');
            return;
        }

        try {
            $created = (new Product())->create([
                'name' => $name,
                'price' => $price,
                'sale_price' => $salePrice,
                'image' => trim($_POST['image'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'specifications' => trim($_POST['specifications'] ?? ''),
                'stock' => $stock,
                'status' => (int) ($_POST['status'] ?? 1)
            ]);

            $_SESSION['flash'] = $created
                ? 'Thêm sản phẩm thành công.'
                : 'Không thể thêm sản phẩm.';

        } catch (\Throwable $e) {
            $_SESSION['flash'] =
                'Không thể thêm sản phẩm: ' . $e->getMessage();
        }

        $this->redirect('/admin/products');
    }

    /**
     * Hiển thị trang sửa sản phẩm
     */
    public function editProduct(): void
    {
        $this->checkAdmin();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash'] = 'ID sản phẩm không hợp lệ.';
            $this->redirect('/admin/products');
            return;
        }

        $productModel = new Product();
        $product = $productModel->findAdmin($id);

        if (!$product) {
            $_SESSION['flash'] = 'Không tìm thấy sản phẩm.';
            $this->redirect('/admin/products');
            return;
        }

        $this->view(
            'admin/edit-product',
            compact('product')
        );
    }

    /**
     * Cập nhật sản phẩm
     */
    public function updateProduct(): void
    {
        $this->checkAdmin();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = $this->parsePrice($_POST['price'] ?? '');
        $stock = (int) ($_POST['stock'] ?? 0);

        if (
            $id <= 0
            || $name === ''
            || $price === null
            || $price <= 0
            || $stock < 0
        ) {
            $_SESSION['flash'] =
                'Thông tin sản phẩm không hợp lệ.';

            $this->redirect('/admin/products');
            return;
        }

        $salePrice = $this->parsePrice(
            $_POST['sale_price'] ?? ''
        );

        if (
            $salePrice !== null
            && $salePrice > 0
            && $salePrice >= $price
        ) {
            $_SESSION['flash'] =
                'Giá khuyến mãi phải nhỏ hơn giá gốc.';

            $this->redirect(
                '/admin/products/edit?id=' . $id
            );
            return;
        }

        try {
            $updated = (new Product())->update($id, [
                'name' => $name,
                'price' => $price,
                'sale_price' => $salePrice,
                'image' => trim($_POST['image'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'specifications' => trim($_POST['specifications'] ?? ''),
                'stock' => $stock,
                'status' => (int) ($_POST['status'] ?? 1)
            ]);

            $_SESSION['flash'] = $updated
                ? 'Cập nhật sản phẩm thành công.'
                : 'Không thể cập nhật sản phẩm.';

        } catch (\Throwable $e) {
            $_SESSION['flash'] =
                'Lỗi cập nhật sản phẩm: ' . $e->getMessage();
        }

        $this->redirect('/admin/products');
    }

    /**
     * Xóa sản phẩm
     */
    public function deleteProduct(): void
    {
        $this->checkAdmin();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash'] = 'ID sản phẩm không hợp lệ.';
            $this->redirect('/admin/products');
            return;
        }

        try {
            $productModel = new Product();
            $deleted = $productModel->delete($id);

            $_SESSION['flash'] = $deleted
                ? 'Đã xóa sản phẩm thành công.'
                : 'Không thể xóa sản phẩm.';

        } catch (\Throwable $e) {
            $_SESSION['flash'] =
                'Không thể xóa sản phẩm này vì có thể đã tồn tại trong đơn hàng.';
        }

        $this->redirect('/admin/products');
    }

    /**
     * Danh sách đơn hàng
     */
    public function orders(): void
    {
        $this->checkAdmin();

        $orders = (new Order())->all();

        $this->view(
            'admin/orders',
            compact('orders')
        );
    }

    /**
     * Chi tiết đơn hàng
     */
    public function orderDetail(): void
    {
        $this->checkAdmin();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash'] =
                'ID đơn hàng không hợp lệ.';

            $this->redirect('/admin/orders');
            return;
        }

        $orderModel = new Order();
        $order = $orderModel->find($id);

        if (!$order) {
            $_SESSION['flash'] =
                'Không tìm thấy đơn hàng.';

            $this->redirect('/admin/orders');
            return;
        }

        $items = $orderModel->getItems($id);

        $this->view(
            'admin/order-detail',
            compact('order', 'items')
        );
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateOrderStatus(): void
    {
        $this->checkAdmin();

        $id = (int) ($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        $allowedStatus = [
            'pending',
            'confirmed',
            'shipping',
            'completed'
        ];

        if (
            $id <= 0
            || !in_array($status, $allowedStatus, true)
        ) {
            $_SESSION['flash'] =
                'Dữ liệu cập nhật không hợp lệ.';

            $this->redirect('/admin/orders');
            return;
        }

        $orderModel = new Order();

        // Lấy thông tin đơn hàng trước khi cập nhật
        $oldOrder = $orderModel->find($id);

        if (!$oldOrder) {
            $_SESSION['flash'] = 'Không tìm thấy đơn hàng.';
            $this->redirect('/admin/orders');
            return;
        }

        // Trạng thái hiện tại
        $oldStatus = $oldOrder['status'];

        $statusLabels = [
            'pending'   => 'Chờ xử lý',
            'confirmed' => 'Đã xác nhận',
            'shipping'  => 'Đang giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'cancel_requested' => 'Chờ duyệt hủy'
        ];

        // Quy định các trạng thái được phép chuyển
        $statusTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['shipping', 'cancelled'],
            'shipping' => ['completed'],
            'completed' => [],
            'cancelled' => [],
            'cancel_requested' => []
        ];

        // Kiểm tra quy trình chuyển trạng thái
        if (!in_array(
            $status,
            $statusTransitions[$oldStatus] ?? [],
            true
        )) {
            $_SESSION['flash'] =
                'Không thể chuyển đơn hàng từ trạng thái "'
                . ($statusLabels[$oldStatus] ?? $oldStatus)
                . '" sang trạng thái "'
                . ($statusLabels[$status] ?? $status)
                . '". Vui lòng thực hiện đúng quy trình.';

            $this->redirect('/admin/orders');
            return;
        }

        // Cập nhật trạng thái mới
        $updated = $orderModel->updateStatus($id, $status);

        if (!$updated) {
            $_SESSION['flash'] =
                'Không thể cập nhật trạng thái đơn hàng.';

            $this->redirect('/admin/orders');
            return;
        }

        // Chỉ gửi email khi chuyển từ pending sang confirmed
        if (
            $oldStatus === 'pending'
            && $status === 'confirmed'
        ) {
            try {
                $items = $orderModel->getItems($id);

                $sent = $this->sendOrderConfirmationEmail(
                    $oldOrder,
                    $items
                );

                $_SESSION['flash'] = $sent
                    ? 'Đã xác nhận đơn hàng và gửi email cho khách hàng.'
                    : 'Đã xác nhận đơn hàng nhưng gửi email thất bại.';

            } catch (\Throwable $e) {
                error_log(
                    'Lỗi gửi email xác nhận đơn hàng #'
                    . $id . ': '
                    . $e->getMessage()
                );

                $_SESSION['flash'] =
                    'Đã xác nhận đơn hàng nhưng không thể gửi email.';
            }

        } else {
            $_SESSION['flash'] =
                'Đã cập nhật trạng thái đơn hàng.';
        }

        $this->redirect('/admin/orders');
    }


    /**
     * Admin duyệt hoặc từ chối yêu cầu hủy đơn hàng
     */
    public function handleCancellationRequest(): void
    {
        $this->checkAdmin();

        $id = (int) ($_POST['id'] ?? 0);
        $action = trim($_POST['action'] ?? '');

        if (
            $id <= 0 ||
            !in_array($action, ['approve', 'reject'], true)
        ) {
            $_SESSION['flash'] = 'Dữ liệu không hợp lệ.';
            $this->redirect('/admin/orders');
            return;
        }

        try {

            $orderModel = new Order();

            $result = $orderModel->handleCancellationRequest(
                $id,
                $action
            );

            if ($result) {

                $_SESSION['flash'] = $action === 'approve'
                    ? 'Đã duyệt hủy đơn hàng #' . $id . ' và hoàn lại tồn kho.'
                    : 'Đã từ chối yêu cầu hủy đơn hàng #' . $id . '.';

            } else {

                $_SESSION['flash'] =
                    'Không thể xử lý. Đơn hàng không tồn tại hoặc không còn chờ duyệt.';
            }

        } catch (\Throwable $e) {

            error_log(
                'Lỗi xử lý yêu cầu hủy đơn hàng #' . $id
                . ': ' . $e->getMessage()
            );

            $_SESSION['flash'] =
                'Đã xảy ra lỗi khi xử lý yêu cầu hủy.';
        }

        $this->redirect('/admin/orders/detail?id=' . $id);
        return;
    }

    /**
     * Trang quản lý doanh thu
     */
    public function revenue(): void
    {
        $this->checkAdmin();

        $orderModel = new Order();

        // Nhận dữ liệu lọc từ URL
        $keyword = trim($_GET['keyword'] ?? '');
        $fromDate = trim($_GET['from_date'] ?? '');
        $toDate = trim($_GET['to_date'] ?? '');
        $sort = trim($_GET['sort'] ?? 'newest');

        // Kiểm tra định dạng ngày
        $datePattern = '/^\d{4}-\d{2}-\d{2}$/';

        if (
            $fromDate !== ''
            && !preg_match($datePattern, $fromDate)
        ) {
            $fromDate = '';
        }

        if (
            $toDate !== ''
            && !preg_match($datePattern, $toDate)
        ) {
            $toDate = '';
        }

        // Kiểm tra ngày hợp lệ
        if (
            $fromDate !== ''
            && !strtotime($fromDate)
        ) {
            $fromDate = '';
        }

        if (
            $toDate !== ''
            && !strtotime($toDate)
        ) {
            $toDate = '';
        }

        // Nếu ngày bắt đầu lớn hơn ngày kết thúc
        if (
            $fromDate !== ''
            && $toDate !== ''
            && $fromDate > $toDate
        ) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }

        // Chỉ cho phép các kiểu sắp xếp hợp lệ
        $allowedSort = [
            'newest',
            'oldest',
            'highest',
            'lowest'
        ];

        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'newest';
        }

        // Lấy danh sách đơn hàng theo bộ lọc
        $orders = $orderModel->completedOrdersFiltered(
            $keyword,
            $fromDate,
            $toDate,
            $sort
        );

        // Thống kê theo kết quả lọc
        $filteredStats = $orderModel->completedRevenueSummary(
            $keyword,
            $fromDate,
            $toDate
        );

        // Doanh thu hôm nay và tháng này vẫn là thống kê toàn hệ thống
        $revenueToday = $orderModel->todayRevenue();
        $revenueThisMonth = $orderModel->monthRevenue();

        // Tổng doanh thu và số đơn theo bộ lọc
        $totalRevenue = (float) $filteredStats['total_revenue'];
        $completedOrders = (int) $filteredStats['completed_orders'];

        $this->view(
            'admin/revenue',
            compact(
                'orders',
                'keyword',
                'fromDate',
                'toDate',
                'sort',
                'revenueToday',
                'revenueThisMonth',
                'totalRevenue',
                'completedOrders'
            )
        );
    }


    /**
     * Danh sách người dùng
     */
    public function users(): void
    {
        $this->checkAdmin();

        $users = (new User())->all();

        $this->view(
            'admin/users',
            compact('users')
        );
    }

    /**
     * Cập nhật quyền người dùng
     */
    public function updateUserRole(): void
    {
        $this->checkAdmin();

        $id = (int) ($_POST['id'] ?? 0);
        $role = trim($_POST['role'] ?? '');

        $allowedRoles = [
            'admin',
            'customer'
        ];

        if (
            $id <= 0
            || !in_array($role, $allowedRoles, true)
        ) {
            $_SESSION['flash'] =
                'Dữ liệu người dùng không hợp lệ.';

            $this->redirect('/admin/users');
            return;
        }

        $updated = (new User())->updateRole(
            $id,
            $role
        );

        $_SESSION['flash'] = $updated
            ? 'Đã cập nhật quyền người dùng.'
            : 'Không thể cập nhật quyền người dùng.';

        $this->redirect('/admin/users');
    }

    /**
     * Gửi email thông báo đơn hàng đã được xác nhận
     */
    private function sendOrderConfirmationEmail(
        array $order,
        array $items
    ): bool {
        $customerEmail = $order['email'] ?? '';

        // Kiểm tra email khách hàng
        if (
            !is_string($customerEmail)
            || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)
        ) {
            error_log(
                'Email khách hàng không hợp lệ cho đơn hàng #'
                . $order['id']
            );

            return false;
        }

        $safeName = htmlspecialchars(
            (string) ($order['customer_name'] ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );

        $orderId = (int) $order['id'];

        // Tạo danh sách sản phẩm
        $productRows = '';

        foreach ($items as $item) {
            $productName = htmlspecialchars(
                (string) ($item['product_name'] ?? $item['name'] ?? 'Sản phẩm'),
                ENT_QUOTES,
                'UTF-8'
            );

            $price = (float) ($item['price'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);
            $subtotal = $price * $quantity;

            $productRows .= '
                <tr>
                    <td style="padding:12px;border-bottom:1px solid #eee;">
                        ' . $productName . '
                    </td>

                    <td style="padding:12px;text-align:center;border-bottom:1px solid #eee;">
                        ' . $quantity . '
                    </td>

                    <td style="padding:12px;text-align:right;border-bottom:1px solid #eee;">
                        ' . number_format($price, 0, ',', '.') . ' đ
                    </td>

                    <td style="padding:12px;text-align:right;border-bottom:1px solid #eee;">
                        ' . number_format($subtotal, 0, ',', '.') . ' đ
                    </td>
                </tr>
            ';
        }

        $paymentText = 'Thanh toán khi nhận hàng (COD)';

        $paymentText = htmlspecialchars(
            $paymentText,
            ENT_QUOTES,
            'UTF-8'
        );
        $safePhone = htmlspecialchars(
            (string) ($order['phone'] ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );

        $safeAddress = htmlspecialchars(
            (string) ($order['address'] ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );

        $subject = 'Đơn hàng #' . $orderId
            . ' đã được xác nhận - NEXO TECH STORE';

        $body = '
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Đơn hàng đã được xác nhận</title>
        </head>

        <body style="
            margin:0;
            padding:20px;
            background:#f4f4f4;
            font-family:Arial,sans-serif;
            color:#333;
        ">

            <div style="
                max-width:700px;
                margin:0 auto;
                padding:25px;
                background:#fff;
                border-radius:10px;
            ">

                <div style="
                    padding:15px;
                    text-align:center;
                    background:#222831;
                    border-radius:8px;
                ">
                    <h1 style="color:#fff;margin:0;">
                        NEXO TECH STORE
                    </h1>
                </div>

                <h2 style="color:#16a34a;">
                    Đơn hàng đã được xác nhận!
                </h2>

                <p>
                    Xin chào <strong>' . $safeName . '</strong>,
                </p>

                <p>
                    Tin vui! Đơn hàng của bạn đã được Admin xác nhận.
                    Chúng tôi sẽ sớm tiến hành xử lý đơn hàng.
                </p>

                <div style="
                    padding:15px;
                    background:#f8f8f8;
                    border-radius:8px;
                    margin:20px 0;
                ">

                    <h3 style="color:#16a34a;">
                        Mã đơn hàng: #' . $orderId . '
                    </h3>

                    <p>
                        <strong>Người nhận:</strong>
                        ' . $safeName . '
                    </p>

                    <p>
                        <strong>Số điện thoại:</strong>
                        ' . $safePhone . '
                    </p>

                    <p>
                        <strong>Địa chỉ:</strong>
                        ' . $safeAddress . '
                    </p>

                    <p>
                        <strong>Thanh toán:</strong>
                        ' . $paymentText . '
                    </p>

                    <p>
                        <strong>Trạng thái:</strong>
                        Đã xác nhận
                    </p>

                </div>

                <h3>Chi tiết sản phẩm</h3>

                <table style="
                    width:100%;
                    border-collapse:collapse;
                ">

                    <thead>
                        <tr style="background:#f0f0f0;">
                            <th style="padding:12px;text-align:left;">
                                Sản phẩm
                            </th>

                            <th style="padding:12px;">
                                SL
                            </th>

                            <th style="padding:12px;text-align:right;">
                                Đơn giá
                            </th>

                            <th style="padding:12px;text-align:right;">
                                Thành tiền
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        ' . $productRows . '
                    </tbody>

                </table>

                <div style="text-align:right;margin-top:25px;">
                    <h2 style="color:#e91e63;">
                        Tổng tiền:
                        ' . number_format(
                            (float) $order['total'],
                            0,
                            ',',
                            '.'
                        ) . ' đ
                    </h2>
                </div>

                <hr style="border:0;border-top:1px solid #eee;">

                <p>
                    Cảm ơn bạn đã tin tưởng và mua sắm tại
                    <strong>NEXO TECH STORE</strong>.
                </p>

                <div style="
                    margin-top:25px;
                    text-align:center;
                    color:#888;
                    font-size:13px;
                ">
                    © NEXO TECH STORE
                </div>

            </div>

        </body>
        </html>
        ';

        return Mailer::send(
            $customerEmail,
            (string) ($order['customer_name'] ?? ''),
            $subject,
            $body
        );
    }


    /**
     * Chuyển giá tiền từ form sang số.
     *
     * Ví dụ:
     * 10.000.000
     * 10,000,000
     * 10000000
     */
    private function parsePrice(string $value): ?float
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $value = str_replace(
            ['.', ',', ' '],
            '',
            $value
        );

        if (!is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }
}

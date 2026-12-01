<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Order;

class PaymentController extends BaseController
{
    /**
     * Hiển thị trang thanh toán VietQR
     */
    public function index(string $id): void
    {
        $this->requireLogin();

        $orderId = (int) $id;

        if ($orderId <= 0) {
            $_SESSION['flash'] = 'Mã đơn hàng không hợp lệ.';
            $this->redirect('/my-orders');
            return;
        }

        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        if (!$order) {
            $_SESSION['flash'] = 'Không tìm thấy đơn hàng.';
            $this->redirect('/my-orders');
            return;
        }

        // Chỉ chủ đơn hàng được xem QR
        if ((int) $order['user_id'] !== (int) $_SESSION['user']['id']) {
            $_SESSION['flash'] = 'Bạn không có quyền thanh toán đơn hàng này.';
            $this->redirect('/my-orders');
            return;
        }

        // Không tạo QR cho đơn đã hủy
        if ($order['status'] === 'cancelled') {
            $_SESSION['flash'] = 'Đơn hàng đã bị hủy.';
            $this->redirect('/my-orders');
            return;
        }

        // Đơn đã thanh toán thì không cần tạo QR nữa
        if (($order['payment_status'] ?? 'unpaid') === 'paid') {
            $_SESSION['flash'] = 'Đơn hàng này đã được thanh toán.';
            $this->redirect('/my-orders');
            return;
        }

        // Chỉ cho thanh toán đơn đang chờ xử lý
        if ($order['status'] !== 'pending') {
            $_SESSION['flash'] = 'Đơn hàng hiện không thể thanh toán.';
            $this->redirect('/my-orders');
            return;
        }

        // Đọc cấu hình từ .env
        $bankId = $_ENV['VIETQR_BANK_ID']
            ?? getenv('VIETQR_BANK_ID')
            ?: '';

        $accountNo = $_ENV['VIETQR_ACCOUNT_NO']
            ?? getenv('VIETQR_ACCOUNT_NO')
            ?: '';

        $accountName = $_ENV['VIETQR_ACCOUNT_NAME']
            ?? getenv('VIETQR_ACCOUNT_NAME')
            ?: '';

        if ($bankId === '' || $accountNo === '' || $accountName === '') {
            $_SESSION['flash'] = 'Chưa cấu hình thông tin tài khoản VietQR.';
            $this->redirect('/my-orders');
            return;
        }

        // Lấy số tiền trực tiếp từ đơn hàng trong database
        $amount = (int) round((float) $order['total']);

        if ($amount <= 0) {
            $_SESSION['flash'] = 'Số tiền đơn hàng không hợp lệ.';
            $this->redirect('/my-orders');
            return;
        }

        // Nội dung chuyển khoản riêng cho từng đơn
        $transferContent = 'NEXO' . $orderId;

        // Tạo đường dẫn QR VietQR động
        $qrUrl = 'https://img.vietqr.io/image/'
            . rawurlencode($bankId)
            . '-'
            . rawurlencode($accountNo)
            . '-compact2.png'
            . '?amount=' . $amount
            . '&addInfo=' . rawurlencode($transferContent)
            . '&accountName=' . rawurlencode($accountName);

        $this->view('payment/index', [
            'order' => $order,
            'qrUrl' => $qrUrl,
            'transferContent' => $transferContent,
            'accountName' => $accountName
        ]);
    }
}

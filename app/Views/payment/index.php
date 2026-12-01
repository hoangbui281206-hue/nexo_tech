
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow border-0">
            <div class="card-body p-4 text-center">

                <h2 class="fw-bold mb-2">
                    Thanh toán qua VietQR
                </h2>

                <p class="text-muted mb-4">
                    Quét mã QR bằng ứng dụng ngân hàng để chuyển khoản
                </p>

                <!-- Thông tin đơn hàng -->
                <div class="alert alert-warning text-start">
                    <strong>Mã đơn hàng:</strong>
                    #<?= (int) $order['id'] ?><br>

                    <strong>Số tiền cần thanh toán:</strong>
                    <span class="fw-bold text-danger">
                        <?= number_format(
                            (float) $order['total'],
                            0,
                            ',',
                            '.'
                        ) ?> đ
                    </span>
                </div>

                <!-- Mã QR -->
                <?php if (($order['payment_status'] ?? 'unpaid') !== 'paid'): ?>

                    <div class="border rounded p-3 bg-white mb-3">
                        <img
                            src="<?= htmlspecialchars(
                                $qrUrl,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            alt="Mã QR thanh toán VietQR"
                            class="img-fluid"
                            style="max-width: 280px;"
                        >
                    </div>

                <?php endif; ?>

                <!-- Thông tin chuyển khoản -->
                <div class="text-start border rounded p-3 mb-3">

                    <h6 class="fw-bold mb-3">
                        Thông tin chuyển khoản
                    </h6>

                    <p class="mb-2">
                        <strong>Chủ tài khoản:</strong>
                        <?= htmlspecialchars(
                            $accountName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <p class="mb-2">
                        <strong>Số tiền:</strong>
                        <?= number_format(
                            (float) $order['total'],
                            0,
                            ',',
                            '.'
                        ) ?> đ
                    </p>

                    <p class="mb-0">
                        <strong>Nội dung chuyển khoản:</strong>
                    </p>

                    <div class="d-flex align-items-center gap-2 mt-2">

                        <span
                            class="text-primary fw-bold"
                            id="transferContent"
                        >
                            <?= htmlspecialchars(
                                $transferContent,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="copyTransferContent()"
                        >
                            Sao chép
                        </button>

                    </div>

                </div>

                <!-- Trạng thái thanh toán -->
                <div class="mb-3">

                    <?php if (($order['payment_status'] ?? 'unpaid') === 'paid'): ?>

                        <div class="alert alert-success mb-0">
                            <strong>✓ Đã xác nhận thanh toán</strong>
                            <p class="mb-0 mt-1">
                                Admin đã xác nhận nhận được tiền.
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="alert alert-warning mb-0">
                            <strong>Đang chờ xác nhận thanh toán</strong>
                            <p class="mb-0 mt-1">
                                Vui lòng chuyển khoản đúng số tiền và nội dung.
                                Admin sẽ kiểm tra giao dịch và cập nhật trạng thái.
                            </p>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- Lưu ý -->
                <div class="alert alert-info text-start">
                    <strong>Lưu ý:</strong>
                    Mã QR chỉ hỗ trợ điền sẵn thông tin chuyển khoản.
                    Đơn hàng chỉ được xác nhận thanh toán sau khi Admin
                    kiểm tra giao dịch thực tế.
                </div>

                <a
                    href="/my-orders"
                    class="btn btn-outline-secondary w-100"
                >
                    Xem đơn hàng của tôi
                </a>

            </div>
        </div>

    </div>
</div>

<script>
function copyTransferContent() {
    const content = document
        .getElementById('transferContent')
        .textContent
        .trim();

    navigator.clipboard.writeText(content)
        .then(() => {
            alert('Đã sao chép nội dung chuyển khoản!');
        })
        .catch(() => {
            alert('Không thể sao chép. Vui lòng sao chép thủ công.');
        });
}
</script>

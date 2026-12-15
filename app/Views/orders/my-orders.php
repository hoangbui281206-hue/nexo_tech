<?php
declare(strict_types=1);

$totalOrders = count($orders);

$statusCounts = [
    'pending' => 0,
    'confirmed' => 0,
    'shipping' => 0,
    'completed' => 0,
    'cancelled' => 0
];

foreach ($orders as $order) {
    $s = $order['status'] ?? 'pending';

    if (isset($statusCounts[$s])) {
        $statusCounts[$s]++;
    }
}

$statusText = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
    'cancel_requested' => 'Chờ duyệt hủy'
];

$statusClass = [
    'pending' => 'warning text-dark',
    'confirmed' => 'info text-dark',
    'shipping' => 'primary',
    'completed' => 'success',
    'cancelled' => 'danger',
    'cancel_requested' => 'secondary'
];
?>

<div class="my-orders">

    <!-- HEADER -->
    <div class="orders-heading mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <div class="text-info small fw-semibold mb-2">
                    <i class="bi bi-bag-check me-1"></i>
                    TÀI KHOẢN CỦA BẠN
                </div>

                <h2 class="fw-bold mb-2">
                    Đơn hàng của tôi
                </h2>

                <p class="mb-0">
                    Theo dõi và quản lý tất cả đơn hàng tại NEXO TECH.
                </p>

            </div>

            <a href="/products"
               class="btn btn-warning fw-semibold px-4">

                <i class="bi bi-cart-plus me-2"></i>
                Tiếp tục mua sắm

            </a>

        </div>

    </div>


    <!-- THỐNG KÊ -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">

            <div class="order-stat">

                <div class="order-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-receipt"></i>
                </div>

                <h3><?= $totalOrders ?></h3>

                <p>Tổng đơn hàng</p>

            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="order-stat">

                <div class="order-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h3><?= $statusCounts['pending'] ?></h3>

                <p>Chờ xác nhận</p>

            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="order-stat">

                <div class="order-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-truck"></i>
                </div>

                <h3><?= $statusCounts['shipping'] ?></h3>

                <p>Đang giao hàng</p>

            </div>

        </div>

        <div class="col-6 col-lg-3">

            <div class="order-stat">

                <div class="order-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>

                <h3><?= $statusCounts['completed'] ?></h3>

                <p>Đơn hoàn thành</p>

            </div>

        </div>

    </div>


    <!-- DANH SÁCH ĐƠN HÀNG -->
    <div class="card">

        <div class="card-header bg-white p-4">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                <div>

                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-list-ul text-info me-2"></i>
                        Danh sách đơn hàng
                    </h5>

                    <small class="text-muted">
                        Bạn có <?= $totalOrders ?> đơn hàng trong hệ thống.
                    </small>

                </div>

            </div>

        </div>

        <?php if (empty($orders)): ?>

            <!-- CHƯA CÓ ĐƠN HÀNG -->
            <div class="order-empty">

                <div class="order-empty-icon">
                    <i class="bi bi-bag-x"></i>
                </div>

                <h5 class="fw-bold">
                    Bạn chưa có đơn hàng nào
                </h5>

                <p class="text-muted mb-4">
                    Hãy khám phá các sản phẩm công nghệ tại NEXO TECH nhé!
                </p>

                <a href="/products"
                   class="btn btn-dark px-4">

                    <i class="bi bi-shop me-2"></i>
                    Khám phá sản phẩm

                </a>

            </div>

        <?php else: ?>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>

                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Thanh toán</th>
                                <th>Trạng thái</th>
                                <th class="text-center">Thao tác</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($orders as $order): ?>

                                <?php
                                $status = $order['status'] ?? 'pending';
                                ?>

                                <tr>

                                    <!-- MÃ ĐƠN -->
                                    <td>

                                        <span class="order-code">
                                            #<?= (int) $order['id'] ?>
                                        </span>

                                    </td>

                                    <!-- NGÀY ĐẶT -->
                                    <td class="text-muted small">

                                        <i class="bi bi-calendar3 me-1"></i>

                                        <?= htmlspecialchars(
                                            $order['created_at'] ?? ''
                                        ) ?>

                                    </td>

                                    <!-- TỔNG TIỀN -->
                                    <td class="order-price">

                                        <?= number_format(
                                            (float) $order['total'],
                                            0, ',', '.'
                                        ) ?> đ

                                    </td>

                                    <!-- THANH TOÁN -->
                                    <td>
                                        <span class="small">
                                            <i class="bi bi-cash text-success me-1"></i>
                                            Thanh toán khi nhận hàng
                                        </span>
                                    </td>

                                    <!-- TRẠNG THÁI -->
                                    <td>

                                        <span class="badge bg-<?= $statusClass[$status] ?? 'secondary' ?> rounded-pill px-3 py-2">

                                            <?= htmlspecialchars(
                                                $statusText[$status] ?? $status
                                            ) ?>

                                        </span>
                                    </td>

                                    <!-- THAO TÁC -->
                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            <!-- NÚT XEM CHI TIẾT -->
                                            <a
                                                href="/my-orders/detail?id=<?= (int) $order['id'] ?>"
                                                class="btn btn-sm btn-outline-primary">

                                                <i class="bi bi-eye me-1"></i>
                                                Xem

                                            </a>

                                            <!-- NÚT HỦY ĐƠN -->
                                            <?php if (in_array($status, ['pending', 'confirmed'], true)): ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#cancelModal<?= (int) $order['id'] ?>">

                                                    <i class="bi bi-x-circle me-1"></i>
                                                    <?= $status === 'pending' ? 'Hủy đơn' : 'Yêu cầu hủy' ?>
                                                </button>

                                            <?php endif; ?>

                                        </div>

                                    </td>


                                </tr>

                                


                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>
                    
                <?php foreach ($orders as $order): ?>
                
                <?php if (in_array($order['status'] ?? 'pending',['pending', 'confirmed'], true)): ?>
                <div
                    class="modal fade"
                    id="cancelModal<?= (int) $order['id'] ?>"
                    tabindex="-1"
                    aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">

                            <form action="/my-orders/cancel" method="POST">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold text-danger">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        Hủy đơn hàng #<?= (int) $order['id'] ?>
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                    </button>
                                </div>

                                <div class="modal-body">
                                    <p class="text-muted">
                                        <?php if (($order['status'] ?? '') === 'pending'): ?>
                                            Bạn có chắc chắn muốn hủy đơn hàng này không?
                                            Vui lòng cho biết lý do.
                                        <?php else: ?>
                                            Đơn hàng đã được xác nhận. Yêu cầu hủy của bạn
                                            sẽ được gửi đến Admin để xem xét và phê duyệt.
                                        <?php endif; ?>
                                    </p>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Lý do hủy đơn hàng
                                            <span class="text-danger">*</span>
                                        </label>

                                        <textarea
                                            name="cancellation_reason"
                                            class="form-control"
                                            rows="4"
                                            maxlength="1000"
                                            placeholder="Nhập lý do bạn muốn hủy đơn hàng..."
                                            required></textarea>
                                    </div>

                                    <input
                                        type="hidden"
                                        name="order_id"
                                        value="<?= (int) $order['id'] ?>">

                                    <div class="alert alert-warning small mb-0">
                                        <i class="bi bi-info-circle me-1"></i>
                                        <?php if (($order['status'] ?? '') === 'pending'): ?>
                                            Đơn hàng sẽ được hủy ngay sau khi bạn xác nhận.
                                        <?php else: ?>
                                            Đơn hàng chỉ được hủy khi Admin chấp thuận yêu cầu.
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal">
                                        Quay lại
                                    </button>

                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-x-circle me-1"></i>
                                        <?= ($order['status'] ?? '') === 'pending'
                                            ? 'Xác nhận hủy'
                                            : 'Gửi yêu cầu hủy' ?>
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                <?php endif; ?>
            <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

<style>
/* =====================================
   MY ORDERS - NEXO TECH
===================================== */

.my-orders {
    color: #212529;
}

.my-orders .card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 3px 18px rgba(0,0,0,0.055);
}

.orders-heading {
    background: linear-gradient(135deg, #171c24, #26384d);
    color: white;
    border-radius: 16px;
    padding: 28px;
}

.orders-heading p {
    color: #b8c5d3;
}

.order-stat {
    background: white;
    border-radius: 14px;
    padding: 20px;
    height: 100%;
    box-shadow: 0 3px 18px rgba(0,0,0,0.055);
    transition: 0.25s;
}

.order-stat:hover {
    transform: translateY(-4px);
}

.order-stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    margin-bottom: 12px;
}

.order-stat h3 {
    font-weight: 800;
    margin-bottom: 3px;
}

.order-stat p {
    color: #777;
    font-size: 13px;
    margin: 0;
}

.my-orders .table th {
    background: #f8f9fa;
    color: #666;
    font-size: 13px;
    font-weight: 600;
    padding: 17px;
    white-space: nowrap;
}

.my-orders .table td {
    padding: 18px 17px;
}

.my-orders .table tbody tr {
    transition: 0.2s;
}

.my-orders .table tbody tr:hover {
    background: #f8fbff;
}

.order-code {
    font-weight: 700;
    color: #0d6efd;
}

.order-price {
    font-weight: 800;
    color: #dc3545;
    white-space: nowrap;
}

.order-empty {
    text-align: center;
    padding: 55px 20px;
}

.order-empty-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: #eaf7fc;
    color: #0dcaf0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    margin: 0 auto 20px;
}

@media (max-width: 576px) {
    .orders-heading {
        padding: 20px;
    }

    .order-stat {
        padding: 15px;
    }

    .my-orders .table td {
        padding: 14px;
    }
}
</style>
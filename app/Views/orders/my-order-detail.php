<?php
declare(strict_types=1);

$status = $order['status'] ?? 'pending';

$statusText = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
    'cancel_requested' => 'Chờ duyệt hủy'
];

$statusClass = [
    'pending' => 'bg-warning text-dark',
    'confirmed' => 'bg-info text-dark',
    'shipping' => 'bg-primary',
    'completed' => 'bg-success',
    'cancelled' => 'bg-danger',
    'cancel_requested' => 'bg-secondary'
];

$stepKeys = ['pending', 'confirmed', 'shipping', 'completed'];
$currentStep = array_search($status, $stepKeys, true);

if ($currentStep === false) {
    $currentStep = 0;
}

?>

<div class="order-detail">

    <!-- HEADER ĐƠN HÀNG -->
    <div class="order-heading mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <div class="small text-info fw-semibold mb-2">
                    <i class="bi bi-receipt me-1"></i>
                    THÔNG TIN ĐƠN HÀNG
                </div>

                <h2 class="fw-bold mb-2">
                    Đơn hàng #<?= (int) $order['id'] ?>
                </h2>

                <p class="mb-0">
                    Cảm ơn bạn đã mua sắm tại NEXO TECH.
                </p>

            </div>

            <div class="text-start text-lg-end">

                <span class="badge <?= $statusClass[$status] ?? 'bg-secondary' ?> fs-6 p-2">
                    <?= htmlspecialchars($statusText[$status] ?? $status) ?>
                </span>

                <div class="mt-3">

                    <a href="/my-orders"
                       class="btn btn-outline-light btn-sm px-3">

                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại đơn hàng

                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- THÔNG TIN NHẬN HÀNG -->
    <div class="card mb-4">

        <div class="card-header">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-vcard text-info me-2"></i>
                Thông tin nhận hàng
            </h5>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="order-info-item">

                        <div class="info-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <small>Người nhận</small>

                        <strong>
                            <?= htmlspecialchars($order['customer_name'] ?? '') ?>
                        </strong>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="order-info-item">

                        <div class="info-icon">
                            <i class="bi bi-telephone"></i>
                        </div>

                        <small>Số điện thoại</small>

                        <strong>
                            <?= htmlspecialchars($order['phone'] ?? '') ?>
                        </strong>

                    </div>

                </div>

                <div class="col-12">

                    <div class="order-info-item">

                        <div class="info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <small>Địa chỉ nhận hàng</small>

                        <strong>
                            <?= htmlspecialchars($order['address'] ?? '') ?>
                        </strong>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="order-info-item">

                        <div class="info-icon">
                            <i class="bi bi-cash-coin"></i>
                        </div>

                        <small>Phương thức thanh toán</small>

                        <strong>
                            Thanh toán khi nhận hàng (COD)
                        </strong>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="order-info-item">

                        <div class="info-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <small>Trạng thái thanh toán</small>

                        <strong>

                            <?php if (
                                ($order['payment_status'] ?? 'unpaid') === 'paid'
                            ): ?>

                                <span class="text-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Đã thanh toán
                                </span>

                            <?php else: ?>

                                <span class="text-warning">
                                    <i class="bi bi-clock-fill me-1"></i>
                                    Chưa thanh toán
                                </span>

                            <?php endif; ?>

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- SẢN PHẨM -->
    <div class="card mb-4">

        <div class="card-header">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-bag-check text-info me-2"></i>
                Sản phẩm đã đặt
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center">Đơn giá</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Thành tiền</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($items)): ?>

                            <?php foreach ($items as $item): ?>

                                <tr>

                                    <td>

                                        <div class="fw-semibold">
                                            <?= htmlspecialchars($item['product_name'] ?? '') ?>
                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <?= number_format(
                                            (float) ($item['price'] ?? 0),
                                            0, ',', '.'
                                        ) ?> đ

                                    </td>

                                    <td class="text-center">

                                        <span class="badge bg-light text-dark border px-3 py-2">
                                            <?= (int) ($item['quantity'] ?? 0) ?>
                                        </span>

                                    </td>

                                    <td class="text-end fw-bold">

                                        <?= number_format(
                                            (float) ($item['price'] ?? 0)
                                            * (int) ($item['quantity'] ?? 0),
                                            0, ',', '.'
                                        ) ?> đ

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="4"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    Không tìm thấy sản phẩm trong đơn hàng.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- TỔNG TIỀN -->
        <div class="card-body">

            <div class="order-total">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2">

                    <div>

                        <span class="text-muted">
                            Tổng giá trị đơn hàng
                        </span>

                        <div class="small text-muted mt-1">
                            <?= count($items) ?> sản phẩm
                        </div>

                    </div>

                    <div class="order-total-price">

                        <?= number_format(
                            (float) ($order['total'] ?? 0),
                            0, ',', '.'
                        ) ?> đ

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- TRẠNG THÁI ĐƠN HÀNG -->
    <div class="card mb-4">

        <div class="card-header">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-truck text-info me-2"></i>
                Tiến trình đơn hàng
            </h5>

        </div>

        <div class="card-body">

            <?php if ($status === 'cancelled'): ?>

            <div class="order-cancelled">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Đơn hàng đã bị hủy
                </h6>

                <p class="mb-0 small">
                    Đơn hàng này đã kết thúc với trạng thái đã hủy.
                </p>
            </div>

        <?php elseif ($status === 'cancel_requested'): ?>

            <div class="alert alert-warning mb-0">
                <h6 class="fw-bold">
                    <i class="bi bi-clock-history me-2"></i>
                    Yêu cầu hủy đang chờ duyệt
                </h6>

                <p class="mb-0">
                    Yêu cầu hủy đơn hàng của bạn đã được gửi đến Admin.
                    Vui lòng chờ kết quả xét duyệt.
                </p>
            </div>

        <?php else: ?>

                <div class="order-progress">

                    <?php
                    $stepIcons = [
                        'bi-clipboard-check',
                        'bi-box-seam',
                        'bi-truck',
                        'bi-check-circle'
                    ];
                    ?>

                    <?php foreach ($stepKeys as $index => $step): ?>

                        <?php
                        $isCompleted = $index < $currentStep;
                        $isCurrent = $index === $currentStep;
                        $isActive = $index <= $currentStep;
                        ?>

                        <div class="order-step
                            <?= $isActive ? 'active' : '' ?>
                            <?= $isCompleted ? 'completed' : '' ?>
                            <?= $isCurrent ? 'current' : '' ?>">

                            <div class="step-icon">

                                <i class="bi <?= $stepIcons[$index] ?>"></i>

                            </div>

                            <small>
                                <?= htmlspecialchars($statusText[$step]) ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <?php if (!empty($order['cancellation_reason'])): ?>

            <div class="card mb-4">
                <div class="card-body">

                    <h6 class="fw-bold text-danger mb-2">
                        <i class="bi bi-chat-left-text me-2"></i>
                        Lý do yêu cầu hủy
                    </h6>

                    <p class="mb-0">
                        <?= nl2br(htmlspecialchars(
                            $order['cancellation_reason']
                        )) ?>
                    </p>

                </div>
            </div>

        <?php endif; ?>

        </div>

    </div>


    <!-- QUAY LẠI -->
    <div class="text-center mb-4">

        <a href="/my-orders"
           class="btn btn-dark px-4 py-2">

            <i class="bi bi-arrow-left me-2"></i>
            Quay lại danh sách đơn hàng

        </a>

    </div>

</div>

<style>
/* =====================================
   ORDER DETAIL - NEXO TECH
===================================== */

.order-detail {
    color: #212529;
}

.order-detail .card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 3px 18px rgba(0,0,0,0.055);
}

.order-detail .card-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    padding: 18px 22px;
    border-radius: 14px 14px 0 0;
}

.order-detail .card-body {
    padding: 24px;
}

.order-heading {
    background: linear-gradient(135deg, #171c24, #26384d);
    color: white;
    padding: 28px;
    border-radius: 16px;
}

.order-heading p {
    color: #b8c5d3;
}

.order-info-item {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 16px;
    height: 100%;
}

.order-info-item .info-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e7f8fc;
    color: #0d9dbb;
    border-radius: 10px;
    font-size: 18px;
    margin-bottom: 12px;
}

.order-info-item small {
    color: #777;
}

.order-info-item strong {
    display: block;
    margin-top: 5px;
    word-break: break-word;
}

.order-detail .table th {
    font-size: 13px;
    color: #666;
    font-weight: 600;
    padding: 16px;
    white-space: nowrap;
}

.order-detail .table td {
    padding: 18px 16px;
}

.order-total {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
}

.order-total-price {
    font-size: 25px;
    font-weight: 800;
    color: #dc3545;
}

.order-step {
    position: relative;
    text-align: center;
    flex: 1;
    z-index: 1;
}

.order-step .step-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e9ecef;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    font-size: 20px;
}

.order-step.active .step-icon {
    background: #0d6efd;
    color: white;
}

.order-step.current .step-icon {
    background: #0dcaf0;
    color: #fff;
    box-shadow: 0 0 0 5px rgba(13,202,240,0.15);
}

.order-step.completed .step-icon {
    background: #198754;
    color: white;
}

.order-step small {
    font-size: 12px;
    color: #777;
    display: block;
}

.order-step.active small {
    color: #212529;
    font-weight: 600;
}

.order-progress {
    display: flex;
    justify-content: space-between;
    position: relative;
    gap: 8px;
}

.order-progress::before {
    content: "";
    position: absolute;
    height: 3px;
    background: #e9ecef;
    top: 23px;
    left: 12%;
    right: 12%;
    z-index: 0;
}

.order-cancelled {
    background: #fff1f1;
    color: #dc3545;
    padding: 18px;
    border-radius: 12px;
}

@media (max-width: 576px) {
    .order-heading {
        padding: 20px;
    }

    .order-detail .card-body {
        padding: 16px;
    }

    .order-step .step-icon {
        width: 38px;
        height: 38px;
        font-size: 16px;
    }

    .order-progress::before {
        top: 19px;
    }

    .order-step small {
        font-size: 10px;
    }

    .order-total-price {
        font-size: 21px;
    }
}
</style>
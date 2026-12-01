<?php
declare(strict_types=1);
// textarea
$total = 0;
?>

<style>
/* =====================================
   CART - NEXO TECH
===================================== */

.cart-page {
    color: #212529;
}

.cart-page .card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 3px 18px rgba(0,0,0,0.055);
}

.cart-heading {
    background: linear-gradient(135deg, #171c24, #26384d);
    color: white;
    padding: 28px;
    border-radius: 16px;
}

.cart-heading p {
    color: #b8c5d3;
}

.cart-product {
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.cart-product:last-child {
    border-bottom: none;
}

.cart-product-image {
    width: 90px;
    height: 90px;
    border-radius: 12px;
    background: #f8f9fa;
    object-fit: contain;
    padding: 5px;
}

.cart-product-placeholder {
    width: 90px;
    height: 90px;
    border-radius: 12px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 35px;
}

.cart-price {
    color: #dc3545;
    font-weight: 800;
}

.cart-quantity {
    width: 75px;
    text-align: center;
}

.cart-summary {
    position: sticky;
    top: 100px;
}

.cart-summary-title {
    font-weight: 700;
    font-size: 19px;
}

.cart-total {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 18px;
}

.cart-total-price {
    font-size: 25px;
    font-weight: 800;
    color: #dc3545;
}

.payment-option {
    border: 1px solid #dee2e6;
    border-radius: 10px;
    padding: 14px;
    transition: 0.2s;
}

.payment-option:hover {
    border-color: #0dcaf0;
    background: #f5fcff;
}

.payment-option .form-check-input {
    margin-top: 5px;
}

.cart-empty {
    text-align: center;
    padding: 65px 20px;
}

.cart-empty-icon {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: #eaf7fc;
    color: #0dcaf0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    margin: 0 auto 20px;
}

.cart-page .btn {
    transition: 0.2s;
}

.cart-page .btn:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .cart-heading {
        padding: 20px;
    }

    .cart-summary {
        position: static;
    }

    .cart-product {
        padding: 15px;
    }

    .cart-product-image,
    .cart-product-placeholder {
        width: 70px;
        height: 70px;
    }
}
</style>


<div class="cart-page">

    <!-- HEADER -->
    <div class="cart-heading mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <div class="text-info small fw-semibold mb-2">
                    <i class="bi bi-bag-check me-1"></i>
                    NEXO TECH SHOPPING
                </div>

                <h2 class="fw-bold mb-2">
                    Giỏ hàng của tôi
                </h2>

                <p class="mb-0">
                    Kiểm tra sản phẩm và hoàn tất đơn hàng của bạn.
                </p>

            </div>

            <a href="/products"
               class="btn btn-outline-light px-3">

                <i class="bi bi-arrow-left me-2"></i>
                Tiếp tục mua sắm

            </a>

        </div>

    </div>


    <?php if (empty($cart)): ?>

        <!-- GIỎ HÀNG TRỐNG -->
        <div class="card">

            <div class="cart-empty">

                <div class="cart-empty-icon">
                    <i class="bi bi-cart-x"></i>
                </div>

                <h4 class="fw-bold">
                    Giỏ hàng đang trống
                </h4>

                <p class="text-muted mb-4">
                    Bạn chưa thêm sản phẩm nào vào giỏ hàng.
                    Hãy khám phá các sản phẩm tại NEXO TECH nhé!
                </p>

                <a href="/products"
                   class="btn btn-dark px-4 py-2">

                    <i class="bi bi-shop me-2"></i>
                    Khám phá sản phẩm

                </a>

            </div>

        </div>

    <?php else: ?>

        <?php
        foreach ($cart as $item) {
            $price = (float) ($item['price'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 1);
            $total += $price * $quantity;
        }
        ?>

        <div class="row g-4">

            <!-- DANH SÁCH SẢN PHẨM -->
            <div class="col-lg-8">

                <div class="card">

                    <div class="card-header bg-white p-4">

                        <h5 class="fw-bold mb-1">

                            <i class="bi bi-cart3 text-info me-2"></i>
                            Sản phẩm trong giỏ hàng

                        </h5>

                        <small class="text-muted">
                            <?= count($cart) ?> sản phẩm khác nhau
                        </small>

                    </div>

                    <?php foreach ($cart as $id => $item): ?>

                        <?php
                        $price = (float) ($item['price'] ?? 0);
                        $quantity = (int) ($item['quantity'] ?? 1);
                        $subtotal = $price * $quantity;

                        $image = (string) ($item['image'] ?? '');
                        ?>

                        <div class="cart-product">

                            <div class="row align-items-center g-3">

                                <!-- ẢNH SẢN PHẨM -->
                                <div class="col-auto">

                                    <?php if ($image !== ''): ?>

                                        <img
                                            src="<?= htmlspecialchars($image) ?>"
                                            alt="<?= htmlspecialchars(
                                                (string) ($item['name'] ?? 'Sản phẩm')
                                            ) ?>"
                                            class="cart-product-image"
                                        >

                                    <?php else: ?>

                                        <div class="cart-product-placeholder">
                                            <i class="bi bi-phone"></i>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <!-- TÊN VÀ GIÁ -->
                                <div class="col">

                                    <h6 class="fw-bold mb-2">

                                        <?= htmlspecialchars(
                                            (string) ($item['name'] ?? 'Sản phẩm')
                                        ) ?>

                                    </h6>

                                    <div class="cart-price">

                                        <?= number_format(
                                            $price,
                                            0, ',', '.'
                                        ) ?> đ

                                    </div>

                                    <small class="text-muted">
                                        Đơn giá sản phẩm
                                    </small>

                                </div>

                                <!-- THÀNH TIỀN -->
                                <div class="col-md-3 text-md-end">

                                    <small class="text-muted d-block mb-1">
                                        Thành tiền
                                    </small>

                                    <strong class="fs-6">

                                        <?= number_format(
                                            $subtotal,
                                            0, ',', '.'
                                        ) ?> đ

                                    </strong>

                                </div>

                            </div>


                            <!-- CẬP NHẬT VÀ XÓA -->
                            <div class="d-flex justify-content-between
                                        align-items-center flex-wrap gap-3 mt-3">

                                <form
                                    method="post"
                                    action="/cart/update"
                                    class="d-flex align-items-center gap-2"
                                >

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?= (int) $id ?>"
                                    >

                                    <label class="small text-muted">
                                        Số lượng:
                                    </label>

                                    <input
                                        class="form-control form-control-sm cart-quantity"
                                        type="number"
                                        min="1"
                                        max="20"
                                        name="quantity"
                                        value="<?= $quantity ?>"
                                        required
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-primary"
                                    >

                                        <i class="bi bi-arrow-repeat me-1"></i>
                                        Cập nhật

                                    </button>

                                </form>


                                <form
                                    method="post"
                                    action="/cart/remove"
                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')"
                                >

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?= (int) $id ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >

                                        <i class="bi bi-trash me-1"></i>
                                        Xóa sản phẩm

                                    </button>

                                </form>

                            </div>

                        </div>

                    <?php endforeach; ?>

                    <div class="card-body bg-light">

                        <a href="/products"
                           class="text-decoration-none text-dark fw-semibold">

                            <i class="bi bi-arrow-left me-2"></i>
                            Tiếp tục mua sắm

                        </a>

                    </div>

                </div>

            </div>


            <!-- TỔNG TIỀN VÀ THANH TOÁN -->
            <div class="col-lg-4">

                <div class="cart-summary">

                    <div class="card">

                        <div class="card-body p-4">

                            <h5 class="cart-summary-title mb-4">

                                <i class="bi bi-receipt text-info me-2"></i>
                                Tổng đơn hàng

                            </h5>


                            <!-- TỔNG TIỀN -->
                            <div class="cart-total mb-4">

                                <div class="d-flex justify-content-between
                                            align-items-center mb-2">

                                    <span class="text-muted">
                                        Tạm tính
                                    </span>

                                    <strong>
                                        <?= number_format(
                                            $total,
                                            0, ',', '.'
                                        ) ?> đ
                                    </strong>

                                </div>

                                <div class="d-flex justify-content-between
                                            align-items-center mb-3">

                                    <span class="text-muted">
                                        Phí vận chuyển
                                    </span>

                                    <span class="text-success fw-semibold">
                                        Theo chính sách cửa hàng
                                    </span>

                                </div>

                                <hr>

                                <div class="d-flex justify-content-between
                                            align-items-center">

                                    <strong>Tổng cộng</strong>

                                    <span class="cart-total-price">

                                        <?= number_format(
                                            $total,
                                            0, ',', '.'
                                        ) ?> đ

                                    </span>

                                </div>

                            </div>


                            <?php if (empty($_SESSION['user'])): ?>

                                <div class="alert alert-info small">

                                    <i class="bi bi-info-circle me-1"></i>

                                    Vui lòng đăng nhập để tiếp tục đặt hàng.

                                </div>

                                <a href="/login"
                                   class="btn btn-dark w-100 py-2">

                                    <i class="bi bi-person me-2"></i>
                                    Đăng nhập để đặt hàng

                                </a>

                            <?php else: ?>

                                <!-- FORM ĐẶT HÀNG -->
                                <form
                                    method="post"
                                    action="/checkout"
                                >

                                    <h6 class="fw-bold mb-3">

                                        <i class="bi bi-person-vcard text-info me-2"></i>
                                        Thông tin nhận hàng

                                    </h6>

                                    <div class="mb-3">

                                        <label class="form-label small fw-semibold">
                                            Họ tên người nhận
                                        </label>

                                        <input
                                            class="form-control"
                                            type="text"
                                            name="customer_name"
                                            placeholder="Nhập họ tên"
                                            value="<?= htmlspecialchars(
                                                (string) (
                                                    $_SESSION['user']['name'] ?? ''
                                                )
                                            ) ?>"
                                            required
                                        >

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label small fw-semibold">
                                            Số điện thoại
                                        </label>

                                        <input
                                            class="form-control"
                                            type="tel"
                                            name="phone"
                                            placeholder="Nhập số điện thoại"
                                            required
                                        >

                                    </div>

                                    <div class="mb-4">

                                        <label class="form-label small fw-semibold">
                                            Địa chỉ nhận hàng
                                        </label>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">
                                                Tỉnh/Thành phố
                                            </label>
                                            <select class="form-select" id="provinceSelect" required>
                                                <option value="">Đang tải tỉnh/thành phố...</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">
                                                Phường/Xã
                                            </label>
                                            <select class="form-select" id="wardSelect" disabled required>
                                                <option value="">Chọn tỉnh/thành phố trước</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">
                                                Địa chỉ chi tiết
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="addressDetail"
                                                placeholder="Số nhà, tên đường, ngõ..."
                                                required
                                            >
                                        </div>

                                        <!-- Địa chỉ đầy đủ gửi về CheckoutController -->
                                        <input type="hidden" name="address" id="fullAddress">

                                    </div>


                                    <!-- PHƯƠNG THỨC THANH TOÁN -->
                                    <h6 class="fw-bold mb-3">

                                        <i class="bi bi-credit-card text-info me-2"></i>
                                        Phương thức thanh toán

                                    </h6>

                                    <label class="payment-option d-flex
                                                  align-items-center gap-3 mb-2">

                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="payment_method"
                                            id="paymentCod"
                                            value="cod"
                                            checked
                                        >

                                        <span class="fs-4 text-success">
                                            <i class="bi bi-cash-coin"></i>
                                        </span>

                                        <span>

                                            <strong class="d-block">
                                                Thanh toán COD
                                            </strong>

                                            <small class="text-muted">
                                                Thanh toán khi nhận hàng
                                            </small>

                                        </span>

                                    </label>


                                    <label class="payment-option d-flex
                                                  align-items-center gap-3 mb-4">

                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="payment_method"
                                            id="paymentOnline"
                                            value="online"
                                        >

                                        <span class="fs-4 text-primary">
                                            <i class="bi bi-phone"></i>
                                        </span>

                                        <span>

                                            <strong class="d-block">
                                                Thanh toán online
                                            </strong>

                                            <small class="text-muted">
                                                Thanh toán trực tuyến
                                            </small>

                                        </span>

                                    </label>


                                    <!-- BUTTON ĐẶT HÀNG -->
                                    <button
                                        type="submit"
                                        class="btn btn-warning fw-bold w-100 py-3"
                                    >

                                        <i class="bi bi-bag-check me-2"></i>
                                        Xác nhận đặt hàng

                                    </button>

                                    <p class="text-muted text-center small mt-3 mb-0">

                                        <i class="bi bi-shield-check text-success me-1"></i>
                                        Thông tin của bạn được bảo mật.

                                    </p>

                                </form>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

    

<div class="cart-page">

    <!-- Toàn bộ HTML giỏ hàng của bạn -->

</div>


<!-- JAVASCRIPT CHỌN ĐỊA CHỈ -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const provinceSelect = document.getElementById('provinceSelect');
    const wardSelect = document.getElementById('wardSelect');
    const addressDetail = document.getElementById('addressDetail');
    const fullAddress = document.getElementById('fullAddress');

    const checkoutForm = document.querySelector(
        'form[action="/checkout"]'
    );

    const API = 'https://provinces.open-api.vn/api/v2';

    // Tải danh sách tỉnh/thành phố
    fetch(`${API}/p/`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Không tải được tỉnh/thành phố');
            }
            return response.json();
        })
        .then(provinces => {

            provinceSelect.innerHTML =
                '<option value="">-- Chọn tỉnh/thành phố --</option>';

            provinces.forEach(province => {
                const option = document.createElement('option');
                option.value = province.code;
                option.textContent = province.name;
                provinceSelect.appendChild(option);
            });

        })
        .catch(error => {
            console.error(error);
            provinceSelect.innerHTML =
                '<option value="">Không tải được dữ liệu</option>';
        });


    // Khi chọn tỉnh/thành phố
    provinceSelect.addEventListener('change', function () {

        const provinceCode = this.value;

        wardSelect.innerHTML =
            '<option value="">Đang tải phường/xã...</option>';

        wardSelect.disabled = true;

        if (!provinceCode) {
            wardSelect.innerHTML =
                '<option value="">Chọn tỉnh/thành phố trước</option>';
            return;
        }

        fetch(`${API}/w/?province=${provinceCode}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Không tải được phường/xã');
                }
                return response.json();
            })
            .then(wards => {

                wardSelect.innerHTML =
                    '<option value="">-- Chọn phường/xã --</option>';

                wards.forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward.code;
                    option.textContent = ward.name;
                    wardSelect.appendChild(option);
                });

                wardSelect.disabled = false;

            })
            .catch(error => {
                console.error(error);
                wardSelect.innerHTML =
                    '<option value="">Không tải được dữ liệu</option>';
            });

    });


    // Ghép địa chỉ trước khi gửi form
    checkoutForm.addEventListener('submit', function (event) {

        const provinceName =
            provinceSelect.options[provinceSelect.selectedIndex]?.text;

        const wardName =
            wardSelect.options[wardSelect.selectedIndex]?.text;

        const detail = addressDetail.value.trim();

        if (
            !provinceSelect.value ||
            !wardSelect.value ||
            !detail
        ) {
            event.preventDefault();
            alert('Vui lòng nhập đầy đủ địa chỉ nhận hàng!');
            return;
        }

        fullAddress.value =
            `${detail}, ${wardName}, ${provinceName}`;

    });

});
</script>


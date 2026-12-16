<?php
declare(strict_types=1);
?>

<style>
/* ==========================================
   NEXO TECH - PRODUCT LIST
========================================== */

.product-list-page {
    color: #1e293b;
}

/* HEADER */
.product-page-heading {
    background: linear-gradient(135deg, #111827, #243b53);
    border-radius: 18px;
    padding: 30px;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.product-page-heading::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(13, 202, 240, 0.09);
    right: -50px;
    top: -100px;
}

.product-page-heading .subtitle {
    color: #a5b4c5;
    font-size: 14px;
}

.product-page-heading h2 {
    font-size: 28px;
}

/* FILTER */
.product-filter {
    border: 1px solid #e8edf3;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(15, 23, 42, 0.045);
}

.product-filter .form-control,
.product-filter .form-select {
    min-height: 44px;
    border-radius: 9px;
    border-color: #dce3eb;
}

.product-filter .form-control:focus,
.product-filter .form-select:focus {
    border-color: #0dcaf0;
    box-shadow: 0 0 0 3px rgba(13, 202, 240, 0.12);
}

.filter-label {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
}

.btn-filter {
    min-height: 44px;
    border-radius: 9px;
    background: #ffc107;
    border: none;
    color: #172033;
    font-weight: 700;
}

.btn-filter:hover {
    background: #f0b500;
    color: #172033;
}

/* RESULT BAR */
.product-result-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.product-result-count {
    color: #64748b;
    font-size: 14px;
}

.product-result-count strong {
    color: #0f172a;
    font-size: 16px;
}

/* PRODUCT CARD */
.nexo-product-card {
    height: 100%;
    border: 1px solid #e9eef4;
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    transition: all .25s ease;
}

.nexo-product-card:hover {
    transform: translateY(-6px);
    border-color: #c5eaf2;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.10);
}

.nexo-product-image {
    height: 220px;
    background: linear-gradient(145deg, #f8fafc, #eef3f8);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    position: relative;
    overflow: hidden;
}

.nexo-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform .35s ease;
}

.nexo-product-card:hover .nexo-product-image img {
    transform: scale(1.07);
}

.nexo-sale-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #dc3545;
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 20px;
}

.nexo-product-body {
    padding: 18px;
    display: flex;
    flex-direction: column;
    height: calc(100% - 220px);
}

.nexo-product-name {
    color: #172033;
    font-size: 15px;
    font-weight: 750;
    line-height: 1.5;
    min-height: 46px;
    margin-bottom: 12px;
}

.nexo-current-price {
    color: #dc3545;
    font-size: 19px;
    font-weight: 800;
}

.nexo-old-price {
    color: #94a3b8;
    font-size: 12px;
    text-decoration: line-through;
}

.nexo-stock {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 700;
    border-radius: 7px;
    padding: 6px 9px;
}

.nexo-stock.in-stock {
    color: #15803d;
    background: #dcfce7;
}

.nexo-stock.out-stock {
    color: #64748b;
    background: #f1f5f9;
}

.nexo-product-button {
    margin-top: auto;
    border-radius: 9px;
    padding: 10px;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
}

.nexo-product-button:hover {
    transform: translateY(-2px);
}

/* EMPTY STATE */
.product-empty {
    background: #fff;
    border: 1px solid #e9eef4;
    border-radius: 16px;
    padding: 55px 20px;
    text-align: center;
}

.product-empty-icon {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    background: #eaf7fc;
    color: #0dcaf0;
    font-size: 38px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 18px;
}

@media (max-width: 768px) {
    .product-page-heading {
        padding: 22px;
    }

    .product-page-heading h2 {
        font-size: 23px;
    }

    .nexo-product-image {
        height: 170px;
    }

    .nexo-product-body {
        padding: 13px;
    }

    .nexo-product-name {
        font-size: 14px;
    }

    .nexo-current-price {
        font-size: 16px;
    }
}
</style>


<div class="product-list-page">

    <!-- =====================================
         PAGE HEADER
    ====================================== -->
    <div class="product-page-heading mb-4">

        <div class="position-relative" style="z-index: 1;">

            <div class="text-info small fw-bold mb-2">
                <i class="bi bi-phone me-1"></i>
                NEXO TECH STORE
            </div>

            <h2 class="fw-bold mb-2">
                Tất cả điện thoại
            </h2>

            <p class="subtitle mb-0">
                Khám phá những mẫu điện thoại mới nhất tại NEXO TECH.
            </p>

        </div>

    </div>


    <!-- =====================================
         SEARCH & FILTER
    ====================================== -->
    <div class="product-filter mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-3">

                <i class="bi bi-sliders text-info fs-5 me-2"></i>

                <h5 class="fw-bold mb-0">
                    Tìm kiếm và lọc sản phẩm
                </h5>

            </div>

            <form method="get" action="/products" class="row g-3">

                <!-- Tìm kiếm -->
                <div class="col-md-4">

                    <label class="filter-label">
                        <i class="bi bi-search me-1"></i>
                        Tên sản phẩm
                    </label>

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Nhập tên điện thoại..."
                        value="<?= htmlspecialchars($keyword ?? '') ?>"
                    >

                </div>


                <!-- Giá từ -->
                <div class="col-md-2">

                    <label class="filter-label">
                        Giá thấp nhất
                    </label>

                    <input
                        type="number"
                        name="min_price"
                        class="form-control"
                        placeholder="0 đ"
                        min="0"
                        value="<?= htmlspecialchars((string) ($minPrice ?? '')) ?>"
                    >

                </div>


                <!-- Giá đến -->
                <div class="col-md-2">

                    <label class="filter-label">
                        Giá cao nhất
                    </label>

                    <input
                        type="number"
                        name="max_price"
                        class="form-control"
                        placeholder="Không giới hạn"
                        min="0"
                        value="<?= htmlspecialchars((string) ($maxPrice ?? '')) ?>"
                    >

                </div>


                <!-- Tồn kho -->
                <div class="col-md-2">

                    <label class="filter-label">
                        Tình trạng
                    </label>

                    <select name="stock" class="form-select">

                        <option value="">
                            Tất cả
                        </option>

                        <option
                            value="in_stock"
                            <?= ($stockFilter ?? '') === 'in_stock' ? 'selected' : '' ?>
                        >
                            Còn hàng
                        </option>

                        <option
                            value="out_of_stock"
                            <?= ($stockFilter ?? '') === 'out_of_stock' ? 'selected' : '' ?>
                        >
                            Hết hàng
                        </option>

                    </select>

                </div>


                <!-- Nút lọc -->
                <div class="col-md-2 d-flex align-items-end">

                    <button type="submit" class="btn btn-filter w-100">

                        <i class="bi bi-funnel me-1"></i>
                        Lọc sản phẩm

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- =====================================
         RESULT BAR
    ====================================== -->
    <div class="product-result-bar mb-3">

        <div class="product-result-count">

            <i class="bi bi-grid text-info me-1"></i>

            Tìm thấy
            <strong><?= count($products) ?></strong>
            sản phẩm

        </div>

        <a
            href="/products"
            class="btn btn-outline-secondary btn-sm rounded-pill px-3"
        >
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Xóa bộ lọc
        </a>

    </div>


    <!-- =====================================
         PRODUCT LIST
    ====================================== -->
    <div class="row g-4">

        <?php if (empty($products)): ?>

            <div class="col-12">

                <div class="product-empty">

                    <div class="product-empty-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5 class="fw-bold mb-2">
                        Không tìm thấy sản phẩm
                    </h5>

                    <p class="text-muted mb-4">
                        Hãy thử thay đổi từ khóa hoặc điều chỉnh bộ lọc.
                    </p>

                    <a href="/products" class="btn btn-dark px-4">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        Xem tất cả sản phẩm
                    </a>

                </div>

            </div>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <?php
                    $displayPrice = !empty($product['sale_price'])
                        && (float) $product['sale_price'] > 0
                        ? (float) $product['sale_price']
                        : (float) $product['price'];

                    $isSale = !empty($product['sale_price'])
                        && (float) $product['sale_price'] > 0
                        && (float) $product['sale_price']
                            < (float) $product['price'];

                    $stock = (int) $product['total_stock'];
                ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="nexo-product-card">

                        <!-- ẢNH SẢN PHẨM -->
                        <div class="nexo-product-image">

                            <img
                                src="<?= htmlspecialchars(
                                    $product['image']
                                    ?: 'https://placehold.co/600x450?text=Phone'
                                ) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                loading="lazy"
                            >

                            <?php if ($isSale): ?>

                                <span class="nexo-sale-badge">
                                    <i class="bi bi-lightning-fill me-1"></i>
                                    GIẢM GIÁ
                                </span>

                            <?php endif; ?>

                        </div>


                        <!-- THÔNG TIN SẢN PHẨM -->
                        <div class="nexo-product-body">

                            <h5 class="nexo-product-name">
                                <?= htmlspecialchars($product['name']) ?>
                            </h5>


                            <!-- GIÁ -->
                            <div class="mb-3">

                                <?php if ($isSale): ?>

                                    <div class="nexo-old-price mb-1">

                                        <?= number_format(
                                            (float) $product['price'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?> đ

                                    </div>

                                <?php endif; ?>

                                <div class="nexo-current-price">

                                    <?= number_format(
                                        $displayPrice,
                                        0,
                                        ',',
                                        '.'
                                    ) ?> đ

                                </div>

                            </div>


                            <!-- TỒN KHO -->
                            <div class="mb-3">

                                <?php if ($stock > 0): ?>

                                    <span class="nexo-stock in-stock">

                                        <i class="bi bi-check-circle-fill"></i>

                                        Còn hàng: <?= $stock ?>

                                    </span>

                                <?php else: ?>

                                    <span class="nexo-stock out-stock">

                                        <i class="bi bi-x-circle-fill"></i>

                                        Hết hàng

                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- CHI TIẾT -->
                            <a
                                href="/products/<?= (int) $product['id'] ?>"
                                class="btn nexo-product-button w-100
                                    <?= $stock > 0 ? 'btn-dark' : 'btn-outline-secondary' ?>"
                            >

                                <i class="bi bi-eye me-1"></i>

                                <?= $stock > 0 ? 'Xem chi tiết' : 'Xem sản phẩm' ?>

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>
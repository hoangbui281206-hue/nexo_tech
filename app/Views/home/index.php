<!-- ==========================================
     TRANG CHỦ NEXO TECH - PREMIUM DESIGN
========================================== -->

<style>
    /* TỔNG THỂ */
    .home-page {
        color: #172033;
    }

    .home-section {
        margin-bottom: 48px;
    }

    /* BANNER */
    .home-banner {
        overflow: hidden;
        border-radius: 22px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .12);
        background: #101b32;
    }

    .home-banner .carousel-item {
        position: relative;
    }

    .home-banner img {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }

    .home-banner .carousel-indicators {
        margin-bottom: 18px;
    }

    .home-banner .carousel-indicators button {
        width: 28px;
        height: 5px;
        border: 0;
        border-radius: 10px;
    }

    .home-banner .carousel-control-prev,
    .home-banner .carousel-control-next {
        width: 8%;
    }

    /* TIÊU ĐỀ SECTION */
    .home-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .home-section-title {
        font-size: 27px;
        font-weight: 800;
        color: #14213d;
        margin-bottom: 6px;
    }

    .home-section-subtitle {
        color: #7b8495;
        margin: 0;
        font-size: 14px;
    }

    .home-view-all {
        border: 1px solid #1769e0;
        color: #1769e0;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
        text-decoration: none;
        transition: .25s;
        white-space: nowrap;
    }

    .home-view-all:hover {
        background: #1769e0;
        color: white;
    }

    /* PRODUCT CARD */
    .home-product-card {
        height: 100%;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        overflow: hidden;
        transition: all .3s ease;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .045);
    }

    .home-product-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 32px rgba(15, 23, 42, .12);
        border-color: #d7e6ff;
    }

    .home-product-image {
        height: 225px;
        padding: 18px;
        background: linear-gradient(145deg, #f7f9fd, #eef3fa);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .home-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform .35s ease;
    }

    .home-product-card:hover .home-product-image img {
        transform: scale(1.07);
    }

    .home-product-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        min-height: 165px;
    }

    .home-product-name {
        font-size: 15px;
        font-weight: 700;
        color: #1b2942;
        line-height: 1.5;
        min-height: 45px;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .home-product-price {
        font-size: 19px;
        font-weight: 800;
        color: #1769e0;
        margin-bottom: 16px;
    }

    .home-product-button {
        margin-top: auto;
        display: block;
        text-align: center;
        text-decoration: none;
        padding: 10px;
        border-radius: 10px;
        background: #14213d;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        transition: .25s;
    }

    .home-product-button:hover {
        background: #1769e0;
        color: #fff;
    }

    /* EMPTY STATE */
    .home-empty {
        padding: 45px 20px;
        text-align: center;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        background: #f8fafc;
        color: #64748b;
    }

    .home-empty i {
        font-size: 42px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    /* DỊCH VỤ */
    .home-feature-card {
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 24px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .045);
        transition: .25s;
    }

    .home-feature-card:hover {
        transform: translateY(-5px);
        border-color: #cfe0ff;
        box-shadow: 0 12px 25px rgba(15, 23, 42, .08);
    }

    .home-feature-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #eaf2ff;
        color: #1769e0;
        font-size: 24px;
    }

    .home-feature-card h5 {
        font-size: 16px;
        font-weight: 750;
        color: #17233b;
        margin-bottom: 7px;
    }

    .home-feature-card p {
        font-size: 13px;
        line-height: 1.6;
        color: #7b8495;
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .home-banner img {
            height: 230px;
        }

        .home-section-title {
            font-size: 21px;
        }

        .home-product-image {
            height: 175px;
            padding: 12px;
        }

        .home-product-body {
            padding: 13px;
        }

        .home-product-name {
            font-size: 13px;
        }

        .home-product-price {
            font-size: 16px;
        }

        .home-feature-card {
            padding: 18px;
        }
    }

    @media (max-width: 480px) {
        .home-section-heading {
            align-items: flex-start;
        }

        .home-view-all {
            padding: 8px 11px;
            font-size: 12px;
        }

        .home-banner img {
            height: 180px;
        }
    }
</style>


<div class="home-page">

    <!-- ======================================
         BANNER
    ======================================= -->

    <section class="home-section">

        <div id="nexoBanner"
             class="carousel slide carousel-fade home-banner"
             data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button"
                        data-bs-target="#nexoBanner"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="Banner 1"></button>

                <button type="button"
                        data-bs-target="#nexoBanner"
                        data-bs-slide-to="1"
                        aria-label="Banner 2"></button>
            </div>

            <div class="carousel-inner">

                <div class="carousel-item active" data-bs-interval="4500">
                    <img src="/assets/images/nexo-banner.png"
                         class="d-block w-100"
                         alt="NEXO TECH - Điện thoại chính hãng">
                </div>

                <div class="carousel-item" data-bs-interval="4500">
                    <img src="/assets/images/nexo-banner-2.png"
                         class="d-block w-100"
                         alt="NEXO TECH - Ưu đãi điện thoại">
                </div>

            </div>

            <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#nexoBanner"
                    data-bs-slide="prev">
                <span class="carousel-control-prev-icon"
                      aria-hidden="true"></span>
                <span class="visually-hidden">Trước</span>
            </button>

            <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#nexoBanner"
                    data-bs-slide="next">
                <span class="carousel-control-next-icon"
                      aria-hidden="true"></span>
                <span class="visually-hidden">Tiếp theo</span>
            </button>

        </div>

    </section>


    <!-- ======================================
         SẢN PHẨM NỔI BẬT
    ======================================= -->

    <section class="home-section">

        <div class="home-section-heading">

            <div>
                <h2 class="home-section-title">
                    Sản phẩm nổi bật
                </h2>

                <p class="home-section-subtitle">
                    Khám phá những mẫu điện thoại nổi bật tại NEXO TECH
                </p>
            </div>

            <a href="/products" class="home-view-all">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="row g-4">

            <?php if (!empty($products)): ?>

                <?php foreach (array_slice($products, 0, 12) as $product): ?>

                    <?php
                        $image = !empty($product['image'])
                            ? $product['image']
                            : '/assets/images/products/default-phone.png';

                        $price = !empty($product['sale_price'])
                            ? (float) $product['sale_price']
                            : (float) $product['price'];
                    ?>

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="home-product-card">

                            <a href="/products/<?= (int) $product['id'] ?>"
                               class="text-decoration-none">

                                <div class="home-product-image">

                                    <img src="<?= htmlspecialchars($image) ?>"
                                         alt="<?= htmlspecialchars($product['name']) ?>"
                                         onerror="this.src='/assets/images/products/default-phone.png'">

                                </div>

                            </a>


                            <div class="home-product-body">

                                <h5 class="home-product-name">
                                    <?= htmlspecialchars($product['name']) ?>
                                </h5>

                                <div class="home-product-price">
                                    <?= number_format($price, 0, ',', '.') ?> đ
                                </div>

                                <a href="/products/<?= (int) $product['id'] ?>"
                                   class="home-product-button">
                                    <i class="bi bi-eye"></i>
                                    Xem chi tiết
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="home-empty">
                        <i class="bi bi-phone"></i>

                        <h5 class="fw-bold text-dark">
                            Chưa có sản phẩm
                        </h5>

                        <p class="mb-3">
                            Hiện tại chưa có sản phẩm nào được cập nhật.
                        </p>

                        <a href="/admin/products"
                           class="btn btn-primary">
                            Thêm sản phẩm
                        </a>
                    </div>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- ======================================
         DỊCH VỤ NEXO TECH
    ======================================= -->

    <section class="home-section mt-5">

        <div class="home-section-heading">
            <div>
                <h2 class="home-section-title">
                    Vì sao chọn NEXO TECH?
                </h2>

                <p class="home-section-subtitle">
                    Trải nghiệm mua sắm tiện lợi và đáng tin cậy
                </p>
            </div>
        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="home-feature-card">

                    <div class="home-feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <div>
                        <h5>Giao hàng nhanh</h5>

                        <p>
                            Hỗ trợ giao hàng nhanh chóng,
                            thuận tiện đến khách hàng.
                        </p>
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="home-feature-card">

                    <div class="home-feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <h5>Sản phẩm chính hãng</h5>

                        <p>
                            Cam kết sản phẩm chất lượng,
                            thông tin rõ ràng và minh bạch.
                        </p>
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="home-feature-card">

                    <div class="home-feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div>
                        <h5>Hỗ trợ khách hàng</h5>

                        <p>
                            Luôn sẵn sàng hỗ trợ và giải đáp
                            các thắc mắc trong quá trình mua hàng.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>

</div>
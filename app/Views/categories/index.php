
<?php
$e = fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);
?>

<div class="container py-5">

    <!-- HEADER -->
    <div class="category-heading text-center mb-5">

        <span class="category-label">
            <i class="bi bi-grid"></i>
            KHÁM PHÁ NEXO TECH
        </span>

        <h2 class="fw-bold mt-3 mb-2">
            Danh mục sản phẩm
        </h2>

        <p class="text-muted">
            Khám phá những dòng điện thoại phù hợp với nhu cầu của bạn
        </p>

        <div class="heading-line"></div>

    </div>

    <!-- CATEGORY LIST -->
    <div class="row g-4">

        <?php if (!empty($categories)): ?>

            <?php foreach ($categories as $index => $category): ?>

                <?php
                $image = !empty($category['image'])
                    ? $category['image']
                    : '/assets/images/products/default-phone.png';
                ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <a
                        href="/categories/<?= $e($category['slug']) ?>"
                        class="category-item text-decoration-none"
                    >

                        <div class="category-card h-100">

                            <!-- IMAGE -->
                            <div class="category-image">

                                <span class="category-number">
                                    <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                                </span>

                                <img
                                    src="<?= $e($image) ?>"
                                    alt="<?= $e($category['name']) ?>"
                                    onerror="this.src='/assets/images/products/default-phone.png'"
                                >

                                <div class="category-image-overlay">
                                    <i class="bi bi-arrow-up-right"></i>
                                </div>

                            </div>

                            <!-- CONTENT -->
                            <div class="category-content">

                                <h5>
                                    <?= $e($category['name']) ?>
                                </h5>

                                <p>
                                    <?= $e($category['description'] ?? '') ?>
                                </p>

                            </div>

                            <!-- FOOTER -->
                            <div class="category-footer">

                                <span>Khám phá ngay</span>

                                <i class="bi bi-arrow-right"></i>

                            </div>

                        </div>

                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-category">

                    <i class="bi bi-inbox"></i>

                    <h5>Chưa có danh mục sản phẩm</h5>

                    <p>
                        Hiện tại chưa có danh mục nào được cập nhật.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<style>

/* =====================================
   CATEGORY HEADER
===================================== */

.category-heading {
    padding: 20px 0 10px;
}

.category-label {
    display: inline-block;
    background: #eef4ff;
    color: #2563eb;
    padding: 9px 18px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
}

.category-heading h2 {
    font-size: 32px;
    color: #171717;
}

.category-heading p {
    font-size: 15px;
}

.heading-line {
    width: 55px;
    height: 4px;
    background: #2563eb;
    border-radius: 10px;
    margin: 20px auto 0;
}

/* =====================================
   CATEGORY CARD
===================================== */

.category-item {
    display: block;
    height: 100%;
}

.category-card {
    background: #fff;
    border: 1px solid #eaeef3;
    border-radius: 16px;
    overflow: hidden;
    transition: all .3s ease;
}

.category-card:hover {
    transform: translateY(-7px);
    border-color: #c7d8ff;
    box-shadow: 0 12px 30px rgba(37,99,235,.12);
}

/* =====================================
   CATEGORY IMAGE
===================================== */

.category-image {
    height: 190px;
    background: linear-gradient(
        135deg,
        #edf3ff,
        #f8faff,
        #e9f0ff
    );
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 18px;
    transition: transform .4s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.1);
}

/* NUMBER */

.category-number {
    position: absolute;
    top: 13px;
    left: 15px;
    z-index: 2;
    font-size: 13px;
    font-weight: 800;
    color: #8ca5d4;
    background: rgba(255,255,255,.8);
    padding: 5px 10px;
    border-radius: 7px;
}

/* HOVER ICON */

.category-image-overlay {
    position: absolute;
    right: 14px;
    bottom: 14px;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #2563eb;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transform: translateY(8px);
    transition: .3s;
}

.category-card:hover .category-image-overlay {
    opacity: 1;
    transform: translateY(0);
}

/* =====================================
   CATEGORY CONTENT
===================================== */

.category-content {
    padding: 18px 18px 5px;
}

.category-content h5 {
    color: #171717;
    font-weight: 700;
    font-size: 17px;
    margin-bottom: 9px;
}

.category-content p {
    color: #858b98;
    font-size: 13px;
    line-height: 1.6;
    min-height: 42px;
    margin-bottom: 12px;
}

/* =====================================
   CATEGORY FOOTER
===================================== */

.category-footer {
    margin: 0 18px;
    padding: 14px 0 17px;
    border-top: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #2563eb;
    font-size: 13px;
    font-weight: 700;
}

.category-footer i {
    font-size: 18px;
    transition: .3s;
}

.category-card:hover .category-footer i {
    transform: translateX(5px);
}

/* =====================================
   EMPTY CATEGORY
===================================== */

.empty-category {
    text-align: center;
    padding: 70px 20px;
    border: 1px dashed #dce1e8;
    border-radius: 16px;
    background: #fafbfc;
}

.empty-category > i {
    font-size: 45px;
    color: #aab2bf;
}

.empty-category h5 {
    margin-top: 15px;
    font-weight: 700;
}

.empty-category p {
    color: #888;
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width: 767px) {

    .category-image {
        height: 155px;
    }

    .category-image img {
        padding: 12px;
    }

    .category-content {
        padding: 14px 13px 5px;
    }

    .category-content h5 {
        font-size: 15px;
    }

    .category-content p {
        font-size: 12px;
    }

    .category-footer {
        margin: 0 13px;
        font-size: 12px;
    }

}

@media(max-width: 576px) {

    .category-heading h2 {
        font-size: 25px;
    }

    .category-heading p {
        font-size: 13px;
    }

    .category-image {
        height: 135px;
    }

    .category-number {
        top: 8px;
        left: 8px;
        font-size: 11px;
    }

}

</style>

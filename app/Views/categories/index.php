
<div class="container py-5">

    <!-- HEADER -->
    <div class="category-heading text-center mb-5">

        <span class="category-label">
            <i class="bi bi-grid"></i> KHÁM PHÁ NEXO TECH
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

                <div class="col-6 col-md-4 col-lg-3">

                    <a
                        href="/categories/<?= htmlspecialchars($category['slug']) ?>"
                        class="category-item text-decoration-none"
                    >

                        <div class="category-card h-100">

                            <div class="category-card-top">

                                <div class="category-icon">
                                    <i class="bi bi-phone"></i>
                                </div>

                                <span class="category-number">
                                    <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                                </span>

                            </div>

                            <div class="category-content">

                                <h5>
                                    <?= htmlspecialchars($category['name']) ?>
                                </h5>

                                <p>
                                    <?= htmlspecialchars($category['description'] ?? '') ?>
                                </p>

                            </div>

                            <div class="category-footer">

                                <span>Khám phá ngay</span>

                                <i class="bi bi-arrow-up-right"></i>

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
                    <p>Hiện tại chưa có danh mục nào được cập nhật.</p>
                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<style>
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

.category-card {
    background: #fff;
    border: 1px solid #eaeef3;
    border-radius: 16px;
    padding: 23px 20px;
    transition: all .3s ease;
    position: relative;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-7px);
    border-color: #c7d8ff;
    box-shadow: 0 12px 30px rgba(37,99,235,.10);
}

.category-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.category-icon {
    width: 58px;
    height: 58px;
    background: linear-gradient(135deg, #eaf1ff, #dce8ff);
    color: #2563eb;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    transition: .3s;
}

.category-card:hover .category-icon {
    background: #2563eb;
    color: white;
    transform: rotate(-5deg);
}

.category-number {
    color: #d5dbe5;
    font-size: 25px;
    font-weight: 800;
}

.category-content h5 {
    color: #171717;
    font-weight: 700;
    font-size: 17px;
    margin-bottom: 10px;
}

.category-content p {
    color: #858b98;
    font-size: 13px;
    line-height: 1.6;
    min-height: 42px;
    margin-bottom: 22px;
}

.category-footer {
    border-top: 1px solid #f0f0f0;
    padding-top: 15px;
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
    transform: translate(3px, -3px);
}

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

@media(max-width: 576px) {
    .category-heading h2 {
        font-size: 25px;
    }

    .category-card {
        padding: 16px 13px;
    }

    .category-content h5 {
        font-size: 15px;
    }

    .category-content p {
        font-size: 12px;
    }

    .category-icon {
        width: 48px;
        height: 48px;
        font-size: 23px;
    }
}
</style>


<?php
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$queryParams = [
    'keyword' => $filters['keyword'],
    'minPrice' => $filters['minPrice'] ?: '',
    'maxPrice' => $filters['maxPrice'] ?: '',
    'stock' => $filters['stock'],
    'sort' => $filters['sort']
];

function categoryPageUrl($page, $queryParams, $slug)
{
    $queryParams['page'] = $page;

    return '/categories/' . rawurlencode($slug)
        . '?' . http_build_query($queryParams);
}
?>

<div class="container py-5">

    <!-- CATEGORY HEADER -->
    <div class="category-banner mb-4">

        <div>
            <span class="category-label">
                NEXO TECH / DANH MỤC
            </span>

            <h2 class="fw-bold mt-3 mb-2">
                <?= $e($category['name']) ?>
            </h2>

            <p class="mb-0">
                <?= $e($category['description'] ?? '') ?>
            </p>
        </div>

        <div class="category-banner-icon">
            <i class="bi bi-phone"></i>
        </div>

    </div>

    <div class="row g-4">

        <!-- SIDEBAR -->
        <div class="col-lg-3">

            <div class="filter-box">

                <div class="filter-heading">
                    <div class="filter-heading-icon">
                        <i class="bi bi-sliders"></i>
                    </div>

                    <div>
                        <h5>Bộ lọc sản phẩm</h5>
                        <small>Tùy chỉnh tìm kiếm</small>
                    </div>
                </div>

                <hr>

                <form method="GET"
                      action="/categories/<?= rawurlencode($category['slug']) ?>">

                    <!-- SEARCH -->
                    <div class="filter-group">

                        <label>
                            <i class="bi bi-search"></i>
                            Tìm kiếm
                        </label>

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Tên điện thoại..."
                            value="<?= $e($filters['keyword']) ?>"
                        >

                    </div>

                    <!-- PRICE -->
                    <div class="filter-group">

                        <label>
                            <i class="bi bi-cash-stack"></i>
                            Khoảng giá (VNĐ)
                        </label>

                        <input
                            type="number"
                            name="minPrice"
                            class="form-control mb-2"
                            placeholder="Giá thấp nhất"
                            min="0"
                            value="<?= $e($filters['minPrice'] ?: '') ?>"
                        >

                        <input
                            type="number"
                            name="maxPrice"
                            class="form-control"
                            placeholder="Giá cao nhất"
                            min="0"
                            value="<?= $e($filters['maxPrice'] ?: '') ?>"
                        >

                    </div>

                    <!-- STOCK -->
                    <div class="filter-group">

                        <label>
                            <i class="bi bi-box-seam"></i>
                            Tình trạng
                        </label>

                        <select name="stock" class="form-select">

                            <option value="">
                                Tất cả sản phẩm
                            </option>

                            <option value="in_stock"
                                <?= $filters['stock'] === 'in_stock' ? 'selected' : '' ?>>
                                Còn hàng
                            </option>

                            <option value="out_of_stock"
                                <?= $filters['stock'] === 'out_of_stock' ? 'selected' : '' ?>>
                                Hết hàng
                            </option>

                        </select>

                    </div>

                    <!-- SORT -->
                    <div class="filter-group">

                        <label>
                            <i class="bi bi-sort-down"></i>
                            Sắp xếp
                        </label>

                        <select name="sort" class="form-select">

                            <option value="newest"
                                <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>
                                Mới nhất
                            </option>

                            <option value="oldest"
                                <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>
                                Cũ nhất
                            </option>

                            <option value="price_asc"
                                <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>
                                Giá tăng dần
                            </option>

                            <option value="price_desc"
                                <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>
                                Giá giảm dần
                            </option>

                            <option value="name_asc"
                                <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>
                                Tên A - Z
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-filter w-100">
                        <i class="bi bi-funnel"></i>
                        Áp dụng bộ lọc
                    </button>

                    <a href="/categories/<?= rawurlencode($category['slug']) ?>"
                       class="btn btn-reset w-100 mt-2">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Xóa bộ lọc
                    </a>

                </form>

                <hr class="my-4">

                <!-- OTHER CATEGORIES -->
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-grid me-2"></i>
                    Danh mục sản phẩm
                </h6>

                <?php foreach ($categories as $item): ?>

                    <a
                        href="/categories/<?= $e($item['slug']) ?>"
                        class="category-link <?= $item['id'] == $category['id'] ? 'active' : '' ?>"
                    >
                        <span><?= $e($item['name']) ?></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- PRODUCT CONTENT -->
        <div class="col-lg-9">

            <!-- RESULT HEADER -->
            <div class="product-result-header mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Sản phẩm <?= $e($category['name']) ?>
                    </h5>

                    <p class="text-muted mb-0 small">
                        Tìm thấy
                        <strong><?= number_format($productsCount) ?></strong>
                        sản phẩm
                    </p>
                </div>

                <span class="page-indicator">
                    <i class="bi bi-file-earmark-text"></i>
                    Trang <?= $page ?> / <?= $totalPages ?>
                </span>

            </div>

            <!-- PRODUCT LIST -->
            <div class="row g-4">

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <?php
                        $image = !empty($product['image'])
                            ? $product['image']
                            : '/assets/images/products/default-phone.png';

                        $price = !empty($product['sale_price'])
                            ? (float) $product['sale_price']
                            : (float) $product['price'];
                        ?>

                        <div class="col-6 col-md-4">

                            <div class="card product-card h-100">

                                <a href="/products/<?= (int) $product['id'] ?>"
                                   class="product-image-wrapper">

                                    <img
                                        src="<?= $e($image) ?>"
                                        class="card-img-top product-image"
                                        alt="<?= $e($product['name']) ?>"
                                        onerror="this.src='/assets/images/products/default-phone.png'"
                                    >

                                </a>

                                <div class="card-body d-flex flex-column">

                                    <h6 class="product-name">
                                        <?= $e($product['name']) ?>
                                    </h6>

                                    <div class="product-price mb-3">
                                        <?= number_format($price, 0, ',', '.') ?>
                                        <small>đ</small>
                                    </div>

                                    <?php if ((int) $product['stock'] > 0): ?>

                                        <span class="stock-status in-stock mb-3">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Còn hàng
                                        </span>

                                    <?php else: ?>

                                        <span class="stock-status out-stock mb-3">
                                            <i class="bi bi-x-circle-fill"></i>
                                            Hết hàng
                                        </span>

                                    <?php endif; ?>

                                    <a
                                        href="/products/<?= (int) $product['id'] ?>"
                                        class="btn btn-product mt-auto"
                                    >
                                        Xem chi tiết
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">

                        <div class="empty-products">

                            <i class="bi bi-search"></i>

                            <h5>Không tìm thấy sản phẩm</h5>

                            <p>
                                Hãy thử thay đổi từ khóa hoặc điều kiện lọc.
                            </p>

                            <a href="/categories/<?= $e($category['slug']) ?>"
                               class="btn btn-dark">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Xóa bộ lọc
                            </a>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <nav class="mt-5">

                    <ul class="pagination justify-content-center">

                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                            <a class="page-link"
                               href="<?= $page > 1 ? categoryPageUrl($page - 1, $queryParams, $category['slug']) : '#' ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>

                        </li>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">

                                <a class="page-link"
                                   href="<?= categoryPageUrl($i, $queryParams, $category['slug']) ?>">
                                    <?= $i ?>
                                </a>

                            </li>

                        <?php endfor; ?>

                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                            <a class="page-link"
                               href="<?= $page < $totalPages ? categoryPageUrl($page + 1, $queryParams, $category['slug']) : '#' ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>

                        </li>

                    </ul>

                </nav>

            <?php endif; ?>

        </div>

    </div>

</div>

<style>
/* CATEGORY BANNER */
.category-banner {
    background: linear-gradient(115deg, #111827, #263c62);
    border-radius: 18px;
    padding: 35px 40px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    overflow: hidden;
    position: relative;
}

.category-banner .category-label {
    color: #b9d0ff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.category-banner h2 {
    font-size: 30px;
}

.category-banner p {
    color: #cbd5e1;
    font-size: 14px;
}

.category-banner-icon {
    font-size: 90px;
    color: rgba(255,255,255,.13);
    padding-right: 25px;
}

/* FILTER */
.filter-box {
    padding: 23px;
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 15px;
    position: sticky;
    top: 20px;
    box-shadow: 0 3px 15px rgba(0,0,0,.025);
}

.filter-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.filter-heading-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #edf3ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.filter-heading h5 {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.filter-heading small {
    color: #9299a5;
    font-size: 12px;
}

.filter-group {
    margin-bottom: 22px;
}

.filter-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #343a40;
    margin-bottom: 9px;
}

.filter-group label i {
    color: #2563eb;
    margin-right: 5px;
}

.filter-box .form-control,
.filter-box .form-select {
    border-radius: 9px;
    padding: 10px 12px;
    font-size: 13px;
    border-color: #e4e8ee;
}

.filter-box .form-control:focus,
.filter-box .form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.btn-filter {
    background: #2563eb;
    color: white;
    border-radius: 9px;
    padding: 11px;
    font-size: 13px;
    font-weight: 600;
}

.btn-filter:hover {
    background: #1d4ed8;
    color: white;
}

.btn-reset {
    border: 1px solid #e1e5eb;
    border-radius: 9px;
    padding: 10px;
    color: #606873;
    font-size: 13px;
}

.btn-reset:hover {
    background: #f5f6f8;
}

/* CATEGORY LINKS */
.category-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 11px 12px;
    margin-bottom: 5px;
    text-decoration: none;
    color: #606873;
    font-size: 13px;
    border-radius: 8px;
    transition: .2s;
}

.category-link:hover,
.category-link.active {
    background: #edf3ff;
    color: #2563eb;
    font-weight: 700;
}

.category-link i {
    font-size: 12px;
}

/* RESULT HEADER */
.product-result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    padding: 17px 20px;
    border: 1px solid #edf0f4;
    border-radius: 12px;
}

.product-result-header h5 {
    font-size: 17px;
}

.page-indicator {
    background: #f2f5fa;
    color: #586579;
    padding: 8px 13px;
    border-radius: 8px;
    font-size: 12px;
}

/* PRODUCT CARD */
.product-card {
    border: 1px solid #e9edf2;
    border-radius: 14px;
    overflow: hidden;
    transition: .25s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 28px rgba(0,0,0,.08);
    border-color: #d5e2ff;
}

.product-image-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fafbfc;
    height: 220px;
    overflow: hidden;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 17px;
    transition: transform .3s;
}

.product-card:hover .product-image {
    transform: scale(1.06);
}

.product-card .card-body {
    padding: 17px;
}

.product-name {
    font-size: 14px;
    font-weight: 700;
    color: #252a34;
    line-height: 1.5;
    min-height: 42px;
    margin-bottom: 12px;
}

.product-price {
    color: #dc3545;
    font-size: 19px;
    font-weight: 800;
}

.product-price small {
    font-size: 13px;
}

.stock-status {
    font-size: 12px;
    font-weight: 600;
}

.in-stock {
    color: #16a34a;
}

.out-stock {
    color: #dc3545;
}

.btn-product {
    border: 1px solid #222;
    border-radius: 8px;
    padding: 10px;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.btn-product:hover {
    background: #171717;
    color: white;
}

/* EMPTY */
.empty-products {
    text-align: center;
    background: #fafbfc;
    border: 1px dashed #dce1e8;
    border-radius: 15px;
    padding: 65px 20px;
}

.empty-products > i {
    font-size: 45px;
    color: #aab2bf;
}

.empty-products h5 {
    font-weight: 700;
    margin-top: 15px;
}

.empty-products p {
    color: #888;
    font-size: 14px;
}

/* PAGINATION */
.pagination {
    gap: 6px;
}

.pagination .page-link {
    border: 1px solid #e5e9ef;
    border-radius: 8px !important;
    color: #343a40;
    min-width: 38px;
    text-align: center;
    font-size: 13px;
}

.pagination .page-item.active .page-link {
    background: #2563eb;
    border-color: #2563eb;
}

.pagination .page-item.disabled .page-link {
    color: #b8bec8;
}

/* RESPONSIVE */
@media(max-width: 991px) {
    .filter-box {
        position: static;
    }
}

@media(max-width: 576px) {
    .category-banner {
        padding: 25px 20px;
    }

    .category-banner h2 {
        font-size: 23px;
    }

    .category-banner-icon {
        font-size: 55px;
        padding-right: 0;
    }

    .product-image-wrapper {
        height: 155px;
    }

    .product-card .card-body {
        padding: 12px;
    }

    .product-name {
        font-size: 12px;
    }

    .product-price {
        font-size: 16px;
    }

    .product-result-header {
        gap: 10px;
    }

    .page-indicator {
        font-size: 10px;
        white-space: nowrap;
    }
}
</style>

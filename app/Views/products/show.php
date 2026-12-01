<?php
$variants = $variants ?? [];

$hasVariants = !empty($variants);

$firstVariant = $hasVariants ? $variants[0] : null;

// Giá sản phẩm
$price = $firstVariant
    ? (float) (
        !empty($firstVariant['sale_price'])
            ? $firstVariant['sale_price']
            : $firstVariant['price']
    )
    : (float) (
        !empty($product['sale_price'])
            ? $product['sale_price']
            : $product['price']
    );

// Giá gốc
$oldPrice = $firstVariant
    ? (float) ($firstVariant['price'] ?? 0)
    : (float) ($product['price'] ?? 0);

// Tồn kho
$stock = $firstVariant
    ? (int) $firstVariant['stock']
    : (int) ($product['stock'] ?? 0);

// Dữ liệu biến thể cho JavaScript
$variantJson = json_encode(
    $variants,
    JSON_UNESCAPED_UNICODE
    | JSON_HEX_TAG
    | JSON_HEX_APOS
    | JSON_HEX_QUOT
    | JSON_HEX_AMP
    | JSON_INVALID_UTF8_SUBSTITUTE
);

// Hàm lọc HTML từ CKEditor
$sanitizeDescription = static function (string $html): string {

    $allowedTags = [
        'p', 'h2', 'h3', 'h4',
        'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'blockquote',
        'table', 'thead', 'tbody', 'tr',
        'th', 'td', 'a', 'br', 'hr'
    ];

    if (!class_exists(DOMDocument::class)) {
        return nl2br(
            htmlspecialchars(
                strip_tags($html),
                ENT_QUOTES,
                'UTF-8'
            )
        );
    }

    $source = new DOMDocument('1.0', 'UTF-8');

    $previousErrorSetting = libxml_use_internal_errors(true);

    $source->loadHTML(
        '<?xml encoding="UTF-8"><div id="product-description-root">'
        . $html
        . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    libxml_clear_errors();
    libxml_use_internal_errors($previousErrorSetting);

    $xpath = new DOMXPath($source);

    $root = $xpath->query(
        '//*[@id="product-description-root"]'
    )->item(0);

    if (!$root) {
        return '';
    }

    $cleanDocument = new DOMDocument('1.0', 'UTF-8');

    $dangerousTags = [
        'script', 'style', 'iframe', 'object',
        'embed', 'form', 'input', 'button',
        'textarea', 'select', 'svg', 'math',
        'video', 'audio'
    ];

    $cleanNode = function (DOMNode $node) use (
        &$cleanNode,
        $cleanDocument,
        $allowedTags,
        $dangerousTags
    ): string {

        if ($node->nodeType === XML_TEXT_NODE) {
            return htmlspecialchars(
                $node->nodeValue ?? '',
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return '';
        }

        $tag = strtolower($node->nodeName);

        if (in_array($tag, $dangerousTags, true)) {
            return '';
        }

        $childrenHtml = '';

        foreach ($node->childNodes as $child) {
            $childrenHtml .= $cleanNode($child);
        }

        if (!in_array($tag, $allowedTags, true)) {
            return $childrenHtml;
        }

        if ($tag === 'a') {

            $href = trim($node->getAttribute('href'));

            $normalizedHref = preg_replace(
                '/[\x00-\x20\x7F]+/',
                '',
                $href
            );

            $scheme = parse_url(
                $normalizedHref,
                PHP_URL_SCHEME
            );

            $safeUrl = false;

            if ($href !== '' && !str_contains($href, '\\')) {

                if ($scheme === null) {
                    $safeUrl = !str_starts_with(
                        $normalizedHref,
                        '//'
                    );
                } else {
                    $safeUrl = in_array(
                        strtolower($scheme),
                        ['http', 'https', 'mailto'],
                        true
                    );
                }
            }

            if ($safeUrl) {

                $safeHref = htmlspecialchars(
                    $href,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                );

                return '<a href="' . $safeHref
                    . '" rel="nofollow noopener noreferrer">'
                    . $childrenHtml
                    . '</a>';
            }
        }

        return '<' . $tag . '>'
            . $childrenHtml
            . '</' . $tag . '>';
    };

    $result = '';

    foreach ($root->childNodes as $child) {
        $result .= $cleanNode($child);
    }

    return $result;
};

$image = !empty($product['image'])
    ? $product['image']
    : 'https://placehold.co/600x450?text=Phone';

$productName = $product['name'] ?? 'Sản phẩm';

$discountPercent = $oldPrice > $price && $oldPrice > 0
    ? round((1 - $price / $oldPrice) * 100)
    : 0;
?>

<style>
    /* =====================================
       PRODUCT DETAIL - NEXO TECH PREMIUM
    ===================================== */

    .nexo-detail {
        color: #17233b;
        margin-bottom: 50px;
    }

    .nexo-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        font-size: 13px;
        color: #8993a5;
        margin-bottom: 25px;
    }

    .nexo-breadcrumb a {
        color: #1769e0;
        text-decoration: none;
        font-weight: 600;
    }

    .nexo-breadcrumb a:hover {
        color: #0d47a1;
    }

    /* ẢNH SẢN PHẨM */

    .nexo-image-card {
        position: relative;
        height: 100%;
        min-height: 440px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #e8edf5;
        border-radius: 22px;
        background:
            radial-gradient(circle at 50% 40%, #ffffff 0%, #f5f8ff 65%, #eaf1fb 100%);
        padding: 35px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .07);
    }

    .nexo-image-card::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(23, 105, 224, .055);
        filter: blur(4px);
    }

    .nexo-image-card img {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 370px;
        object-fit: contain;
        transition: transform .4s ease;
    }

    .nexo-image-card:hover img {
        transform: scale(1.045);
    }

    .nexo-image-label {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 2;
        padding: 8px 13px;
        background: #14213d;
        color: #fff;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .nexo-discount-label {
        position: absolute;
        top: 20px;
        right: 20px;
        z-index: 2;
        padding: 8px 12px;
        background: #e53935;
        color: white;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
    }

    /* THÔNG TIN SẢN PHẨM */

    .nexo-product-info {
        height: 100%;
        padding: 28px;
        border: 1px solid #e8edf5;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .055);
    }

    .nexo-product-title {
        font-size: 28px;
        line-height: 1.4;
        font-weight: 800;
        color: #14213d;
        margin-bottom: 15px;
    }

    .nexo-product-subtitle {
        color: #8590a2;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .nexo-price-area {
        padding: 20px;
        border-radius: 15px;
        background: linear-gradient(135deg, #f0f6ff, #f8fbff);
        border: 1px solid #e1ecff;
        margin-bottom: 24px;
    }

    .nexo-price-label {
        color: #738198;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .nexo-current-price {
        font-size: 30px;
        line-height: 1.3;
        font-weight: 850;
        color: #1769e0;
        margin: 0;
    }

    .nexo-old-price {
        color: #9aa3b1;
        font-size: 14px;
        text-decoration: line-through;
        margin-top: 7px;
    }

    .nexo-discount-text {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 9px;
        border-radius: 6px;
        color: #d93025;
        background: #fff0ef;
        font-size: 11px;
        font-weight: 800;
    }

    /* CHỌN BIẾN THỂ */

    .nexo-option {
        margin-bottom: 20px;
    }

    .nexo-option-label {
        display: block;
        color: #26344c;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 9px;
    }

    .nexo-option select {
        min-height: 47px;
        border-radius: 10px;
        border: 1px solid #dce3ee;
        color: #26344c;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none;
        transition: .2s;
    }

    .nexo-option select:focus {
        border-color: #1769e0;
        box-shadow: 0 0 0 3px rgba(23, 105, 224, .1);
    }

    /* TỒN KHO */

    .nexo-stock {
        padding: 13px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    /* SỐ LƯỢNG */

    .nexo-quantity {
        width: 135px;
        min-height: 45px;
        border-radius: 9px;
        border: 1px solid #dce3ee;
        font-weight: 600;
    }

    /* BUTTON */

    .nexo-add-cart {
        width: 100%;
        min-height: 52px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #1769e0, #124db2);
        color: #fff;
        font-size: 15px;
        font-weight: 750;
        box-shadow: 0 7px 18px rgba(23, 105, 224, .2);
        transition: .25s;
    }

    .nexo-add-cart:hover:not(:disabled) {
        background: linear-gradient(135deg, #0d55c4, #103d91);
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(23, 105, 224, .28);
    }

    .nexo-add-cart:disabled {
        background: #aeb8c7;
        cursor: not-allowed;
        box-shadow: none;
    }

    .nexo-back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        margin-top: 18px;
        transition: .2s;
    }

    .nexo-back-button:hover {
        color: #1769e0;
    }

    .nexo-trust-list {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #edf0f5;
    }

    .nexo-trust-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #748197;
        font-size: 11px;
        font-weight: 600;
    }

    .nexo-trust-item i {
        color: #1769e0;
        font-size: 16px;
    }

    /* MÔ TẢ */

    .nexo-content-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 18px;
        padding: 28px;
        margin-top: 30px;
        box-shadow: 0 7px 25px rgba(15, 23, 42, .04);
    }

    .nexo-content-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #14213d;
        font-size: 21px;
        font-weight: 800;
        padding-bottom: 17px;
        margin-bottom: 22px;
        border-bottom: 1px solid #e9edf4;
    }

    .nexo-content-heading i {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #1769e0;
        background: #eaf2ff;
        font-size: 18px;
    }

    .nexo-description {
        color: #586579;
        font-size: 14px;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .nexo-description h2 {
        font-size: 22px;
        font-weight: 800;
        color: #17233b;
        margin: 25px 0 12px;
    }

    .nexo-description h3 {
        font-size: 19px;
        font-weight: 750;
        color: #26344c;
        margin: 22px 0 10px;
    }

    .nexo-description h4 {
        font-size: 17px;
        font-weight: 700;
        margin-top: 18px;
    }

    .nexo-description p {
        margin-bottom: 15px;
    }

    .nexo-description ul,
    .nexo-description ol {
        padding-left: 25px;
        margin-bottom: 18px;
    }

    .nexo-description li {
        margin-bottom: 7px;
    }

    .nexo-description table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .nexo-description th,
    .nexo-description td {
        border: 1px solid #e2e8f0;
        padding: 12px;
    }

    .nexo-description th {
        background: #f3f6fb;
        color: #26344c;
    }

    .nexo-description blockquote {
        border-left: 4px solid #1769e0;
        padding: 14px 18px;
        background: #f3f7ff;
        border-radius: 0 9px 9px 0;
        margin: 20px 0;
    }

    .nexo-description a {
        color: #1769e0;
        text-decoration: underline;
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {
        .nexo-image-card {
            min-height: 350px;
        }

        .nexo-image-card img {
            height: 300px;
        }

        .nexo-product-title {
            font-size: 24px;
        }
    }

    @media (max-width: 767px) {
        .nexo-image-card {
            min-height: 300px;
            padding: 20px;
        }

        .nexo-image-card img {
            height: 260px;
        }

        .nexo-product-info {
            padding: 20px;
        }

        .nexo-product-title {
            font-size: 23px;
        }

        .nexo-current-price {
            font-size: 26px;
        }

        .nexo-content-card {
            padding: 19px;
        }

        .nexo-content-heading {
            font-size: 19px;
        }

        .nexo-trust-list {
            gap: 12px;
        }
    }

    @media (max-width: 480px) {
        .nexo-image-card {
            min-height: 250px;
        }

        .nexo-image-card img {
            height: 215px;
        }

        .nexo-product-info {
            padding: 16px;
        }

        .nexo-product-title {
            font-size: 21px;
        }

        .nexo-price-area {
            padding: 16px;
        }
    }
</style>


<div class="nexo-detail">

    <!-- BREADCRUMB -->

    <div class="nexo-breadcrumb">
        <a href="/">Trang chủ</a>
        <i class="bi bi-chevron-right"></i>
        <a href="/products">Sản phẩm</a>
        <i class="bi bi-chevron-right"></i>
        <span><?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?></span>
    </div>


    <!-- THÔNG TIN SẢN PHẨM -->

    <div class="row g-4">

        <!-- ẢNH -->

        <div class="col-lg-6">

            <div class="nexo-image-card">

                <div class="nexo-image-label">
                    <i class="bi bi-patch-check-fill"></i>
                    NEXO TECH
                </div>

                <?php if ($discountPercent > 0): ?>
                    <div class="nexo-discount-label">
                        -<?= $discountPercent ?>%
                    </div>
                <?php endif; ?>

                <img
                    src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?>"
                    onerror="this.src='https://placehold.co/600x450?text=Phone'"
                >

            </div>

        </div>


        <!-- THÔNG TIN MUA HÀNG -->

        <div class="col-lg-6">

            <div class="nexo-product-info">

                <h1 class="nexo-product-title">
                    <?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <p class="nexo-product-subtitle">
                    <i class="bi bi-shield-check text-primary"></i>
                    Thông tin sản phẩm tại NEXO TECH
                </p>


                <!-- GIÁ -->

                <div class="nexo-price-area">

                    <div class="nexo-price-label">
                        GIÁ BÁN
                    </div>

                    <h2 id="product-price" class="nexo-current-price">
                        <?= number_format($price, 0, ',', '.') ?> đ
                    </h2>

                    <div
                        id="old-price"
                        class="nexo-old-price"
                        style="<?= $oldPrice > $price ? '' : 'display:none;' ?>"
                    >
                        <?= number_format($oldPrice, 0, ',', '.') ?> đ
                    </div>

                    <div
                        id="discount-label"
                        class="nexo-discount-text"
                        style="<?= $oldPrice > $price ? '' : 'display:none;' ?>"
                    >
                        Tiết kiệm <?= number_format(max(0, $oldPrice - $price), 0, ',', '.') ?> đ
                    </div>

                </div>


                <?php if ($hasVariants): ?>

                    <!-- MÀU SẮC -->

                    <div class="nexo-option">

                        <label class="nexo-option-label" for="color">
                            <i class="bi bi-palette text-primary"></i>
                            Màu sắc
                        </label>

                        <select id="color" class="form-select">

                            <?php
                            $colors = array_unique(
                                array_column($variants, 'color')
                            );

                            foreach ($colors as $color):
                            ?>

                                <option value="<?= htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- RAM -->

                    <div class="nexo-option">

                        <label class="nexo-option-label" for="ram">
                            <i class="bi bi-memory text-primary"></i>
                            RAM
                        </label>

                        <select id="ram" class="form-select">

                            <?php
                            $rams = array_unique(
                                array_column($variants, 'ram')
                            );

                            foreach ($rams as $ram):
                            ?>

                                <option value="<?= htmlspecialchars((string) $ram, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars((string) $ram, ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- DUNG LƯỢNG -->

                    <div class="nexo-option">

                        <label class="nexo-option-label" for="storage">
                            <i class="bi bi-device-ssd text-primary"></i>
                            Dung lượng
                        </label>

                        <select id="storage" class="form-select">

                            <?php
                            $storages = array_unique(
                                array_column($variants, 'storage')
                            );

                            foreach ($storages as $storage):
                            ?>

                                <option value="<?= htmlspecialchars((string) $storage, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars((string) $storage, ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div
                        id="variant-message"
                        class="alert alert-warning"
                        style="display:none;"
                    ></div>


                    <!-- TỒN KHO -->

                    <div
                        id="stock-message"
                        class="alert alert-success nexo-stock"
                    >
                        <i class="bi bi-check-circle-fill"></i>
                        Còn hàng: <?= $stock ?> sản phẩm
                    </div>


                    <!-- FORM GIỎ HÀNG -->

                    <form method="post" action="/cart/add">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= (int) $product['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="variant_id"
                            id="variant_id"
                            value="<?= (int) $firstVariant['id'] ?>"
                        >

                        <div class="mb-3">

                            <label for="quantity" class="nexo-option-label">
                                Số lượng
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                value="1"
                                min="1"
                                max="<?= $stock ?>"
                                class="form-control nexo-quantity"
                            >

                        </div>

                        <button
                            type="submit"
                            id="add-to-cart"
                            class="nexo-add-cart"
                            <?= $stock <= 0 ? 'disabled' : '' ?>
                        >
                            <i class="bi bi-cart-plus me-2"></i>
                            Thêm vào giỏ hàng
                        </button>

                    </form>


                <?php else: ?>

                    <!-- SẢN PHẨM KHÔNG CÓ BIẾN THỂ -->

                    <?php if ($stock > 0): ?>

                        <div class="alert alert-success nexo-stock">
                            <i class="bi bi-check-circle-fill"></i>
                            Còn hàng: <?= $stock ?> sản phẩm
                        </div>

                        <form method="post" action="/cart/add">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= (int) $product['id'] ?>"
                            >

                            <div class="mb-3">

                                <label class="nexo-option-label" for="quantity">
                                    Số lượng
                                </label>

                                <input
                                    type="number"
                                    name="quantity"
                                    id="quantity"
                                    value="1"
                                    min="1"
                                    max="<?= $stock ?>"
                                    class="form-control nexo-quantity"
                                >

                            </div>

                            <button type="submit" class="nexo-add-cart">
                                <i class="bi bi-cart-plus me-2"></i>
                                Thêm vào giỏ hàng
                            </button>

                        </form>

                    <?php else: ?>

                        <div class="alert alert-danger nexo-stock">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            Sản phẩm hiện đang hết hàng.
                        </div>

                    <?php endif; ?>

                <?php endif; ?>


                <!-- QUAY LẠI -->

                <a href="/products" class="nexo-back-button">
                    <i class="bi bi-arrow-left"></i>
                    Quay lại danh sách sản phẩm
                </a>


                <!-- CAM KẾT DỊCH VỤ -->

                <div class="nexo-trust-list">

                    <div class="nexo-trust-item">
                        <i class="bi bi-shield-check"></i>
                        Chính hãng
                    </div>

                    <div class="nexo-trust-item">
                        <i class="bi bi-truck"></i>
                        Giao hàng
                    </div>

                    <div class="nexo-trust-item">
                        <i class="bi bi-headset"></i>
                        Hỗ trợ
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- MÔ TẢ SẢN PHẨM -->

    <?php if (!empty($product['description'])): ?>

        <section class="nexo-content-card">

            <h3 class="nexo-content-heading">
                <i class="bi bi-file-text"></i>
                Mô tả sản phẩm
            </h3>

            <div class="nexo-description">
                <?= $sanitizeDescription(
                    (string) $product['description']
                ) ?>
            </div>

        </section>

    <?php endif; ?>

</div>


<!-- JAVASCRIPT BIẾN THỂ -->

<?php if ($hasVariants): ?>

<script>
    const variants = <?= $variantJson ?: '[]' ?>;

    const colorSelect = document.getElementById('color');
    const ramSelect = document.getElementById('ram');
    const storageSelect = document.getElementById('storage');

    const priceElement = document.getElementById('product-price');
    const oldPriceElement = document.getElementById('old-price');
    const discountLabel = document.getElementById('discount-label');

    const stockMessage = document.getElementById('stock-message');
    const variantMessage = document.getElementById('variant-message');

    const variantIdInput = document.getElementById('variant_id');
    const quantityInput = document.getElementById('quantity');
    const addButton = document.getElementById('add-to-cart');

    function formatPrice(price) {
        return Number(price).toLocaleString('vi-VN') + ' đ';
    }

    function updateVariant() {

        const color = colorSelect.value;
        const ram = ramSelect.value;
        const storage = storageSelect.value;

        const selectedVariant = variants.find(variant =>
            String(variant.color) === color &&
            String(variant.ram) === ram &&
            String(variant.storage) === storage
        );

        if (!selectedVariant) {

            variantMessage.style.display = 'block';
            variantMessage.textContent =
                'Cấu hình này không có sẵn. Vui lòng chọn cấu hình khác.';

            stockMessage.style.display = 'none';

            priceElement.textContent = 'Chưa có giá';

            oldPriceElement.style.display = 'none';
            discountLabel.style.display = 'none';

            variantIdInput.value = '';

            quantityInput.value = 1;
            quantityInput.max = 1;
            quantityInput.disabled = true;

            addButton.disabled = true;

            return;
        }

        variantMessage.style.display = 'none';

        const originalPrice = Number(selectedVariant.price);
        const salePrice = Number(selectedVariant.sale_price);

        const price = salePrice > 0 && salePrice < originalPrice
            ? salePrice
            : originalPrice;

        priceElement.textContent = formatPrice(price);

        if (price < originalPrice) {

            oldPriceElement.textContent =
                formatPrice(originalPrice);

            oldPriceElement.style.display = 'block';

            discountLabel.textContent =
                'Tiết kiệm ' + formatPrice(originalPrice - price);

            discountLabel.style.display = 'inline-block';

        } else {

            oldPriceElement.style.display = 'none';
            discountLabel.style.display = 'none';

        }

        const stock = Number(selectedVariant.stock);

        stockMessage.style.display = 'block';

        if (stock > 0) {

            stockMessage.className =
                'alert alert-success nexo-stock';

            stockMessage.innerHTML =
                '<i class="bi bi-check-circle-fill"></i> Còn hàng: '
                + stock + ' sản phẩm';

            quantityInput.disabled = false;
            quantityInput.max = stock;
            quantityInput.value = 1;

            addButton.disabled = false;

        } else {

            stockMessage.className =
                'alert alert-danger nexo-stock';

            stockMessage.innerHTML =
                '<i class="bi bi-exclamation-circle-fill"></i> Sản phẩm đã hết hàng.';

            quantityInput.value = 1;
            quantityInput.max = 1;
            quantityInput.disabled = true;

            addButton.disabled = true;

        }

        variantIdInput.value = selectedVariant.id;
    }

    colorSelect.addEventListener('change', updateVariant);
    ramSelect.addEventListener('change', updateVariant);
    storageSelect.addEventListener('change', updateVariant);

    updateVariant();
</script>

<?php endif; ?>
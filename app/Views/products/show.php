
<?php
$variants = $variants ?? [];

$hasVariants = !empty($variants);

// Lấy biến thể đầu tiên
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

    // Các thẻ HTML được phép hiển thị
    $allowedTags = [
        'p',
        'h2',
        'h3',
        'h4',
        'strong',
        'b',
        'em',
        'i',
        'u',
        'ul',
        'ol',
        'li',
        'blockquote',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
        'a',
        'br',
        'hr'
    ];

    // Không có DOMDocument thì hiển thị văn bản an toàn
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

    // Các thẻ có nội dung nguy hiểm phải xóa cả phần bên trong
    $dangerousTags = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'form',
        'input',
        'button',
        'textarea',
        'select',
        'svg',
        'math',
        'video',
        'audio'
    ];

    // Hàm tạo HTML mới chỉ với các thẻ an toàn
    $cleanNode = function (DOMNode $node) use (
        &$cleanNode,
        $cleanDocument,
        $allowedTags,
        $dangerousTags
    ): string {

        // Chỉ lấy nội dung văn bản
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

        // Loại bỏ hoàn toàn thẻ nguy hiểm
        if (in_array($tag, $dangerousTags, true)) {
            return '';
        }

        $childrenHtml = '';

        foreach ($node->childNodes as $child) {
            $childrenHtml .= $cleanNode($child);
        }

        // Thẻ không nằm trong danh sách cho phép:
        // Giữ nội dung bên trong, loại bỏ thẻ
        if (!in_array($tag, $allowedTags, true)) {
            return $childrenHtml;
        }

        // Xử lý liên kết an toàn
        if ($tag === 'a') {

            $href = trim(
                $node->getAttribute('href')
            );

            // Loại bỏ ký tự điều khiển để kiểm tra URL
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

                    // Chấp nhận liên kết tương đối an toàn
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

        // Chỉ tạo thẻ, không giữ lại thuộc tính HTML từ CKEditor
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
?>

<style>
    .product-detail {
        margin-bottom: 35px;
    }

    .product-image-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-image {
        width: 100%;
        height: 450px;
        object-fit: contain;
        padding: 25px;
    }

    .product-info h1 {
        font-size: 28px;
        color: #222;
    }

    .product-price {
        color: #dc3545;
        font-size: 30px;
        font-weight: 700;
    }

    .product-description,
    .product-specifications {
        background: #fff;
        padding: 25px;
        border: 1px solid #eee;
        border-radius: 12px;
        margin-top: 25px;
    }

    .section-heading {
        font-size: 23px;
        font-weight: 700;
        color: #222;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #eee;
    }

    .description-content {
        font-size: 15px;
        line-height: 1.9;
        color: #555;
        overflow-wrap: anywhere;
    }

    .description-content h2 {
        font-size: 23px;
        font-weight: 700;
        color: #222;
        margin-top: 25px;
        margin-bottom: 12px;
    }

    .description-content h3 {
        font-size: 20px;
        font-weight: 700;
        color: #333;
        margin-top: 22px;
        margin-bottom: 10px;
    }

    .description-content h4 {
        font-size: 17px;
        font-weight: 700;
        margin-top: 18px;
    }

    .description-content p {
        margin-bottom: 15px;
    }

    .description-content ul,
    .description-content ol {
        padding-left: 25px;
        margin-bottom: 18px;
    }

    .description-content li {
        margin-bottom: 7px;
    }

    .description-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .description-content th,
    .description-content td {
        border: 1px solid #ddd;
        padding: 12px;
    }

    .description-content th {
        background: #f8f9fa;
        font-weight: 700;
    }

    .description-content blockquote {
        border-left: 4px solid #ffc107;
        padding: 12px 18px;
        background: #f8f9fa;
        margin: 20px 0;
    }

    .description-content a {
        color: #0d6efd;
        text-decoration: underline;
    }

    .specifications-table th {
        width: 35%;
        background: #f8f9fa;
        font-weight: 600;
    }

    .specifications-table td,
    .specifications-table th {
        padding: 13px 15px;
        vertical-align: middle;
    }

    .product-description,
    .product-specifications {
        overflow-wrap: anywhere;
    }

    @media (max-width: 768px) {
        .product-image {
            height: 320px;
        }

        .product-info h1 {
            font-size: 23px;
        }

        .product-description,
        .product-specifications {
            padding: 16px;
        }

        .section-heading {
            font-size: 20px;
        }
    }
</style>

<!-- ============================= -->
<!-- THÔNG TIN CHI TIẾT SẢN PHẨM -->
<!-- ============================= -->

<div class="row g-4 product-detail">

    <!-- Ảnh sản phẩm -->
    <div class="col-md-6">

        <div class="product-image-card">

            <img
                src="<?= htmlspecialchars(
                    $product['image']
                    ?: 'https://placehold.co/600x450?text=Phone',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                class="img-fluid product-image"
                alt="<?= htmlspecialchars(
                    $product['name'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

        </div>

    </div>

    <!-- Thông tin mua hàng -->
    <div class="col-md-6 product-info">

        <h1 class="fw-bold mb-3">
            <?= htmlspecialchars(
                $product['name'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </h1>

        <!-- Giá sản phẩm -->
        <div class="mb-3">

            <p
                id="old-price"
                class="text-decoration-line-through text-muted mb-1"
                style="<?= $oldPrice > $price ? '' : 'display:none;' ?>"
            >
                <?= number_format($oldPrice, 0, ',', '.') ?> đ
            </p>

            <h2
                id="product-price"
                class="product-price"
            >
                <?= number_format($price, 0, ',', '.') ?> đ
            </h2>

        </div>

        <?php if ($hasVariants): ?>

            <!-- CHỌN MÀU SẮC -->
            <div class="mb-3">

                <label class="form-label fw-bold">
                    Màu sắc
                </label>

                <select id="color" class="form-select">

                    <?php
                    $colors = array_unique(
                        array_column($variants, 'color')
                    );

                    foreach ($colors as $color):
                    ?>

                        <option
                            value="<?= htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars((string) $color, ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- CHỌN RAM -->
            <div class="mb-3">

                <label class="form-label fw-bold">
                    RAM
                </label>

                <select id="ram" class="form-select">

                    <?php
                    $rams = array_unique(
                        array_column($variants, 'ram')
                    );

                    foreach ($rams as $ram):
                    ?>

                        <option
                            value="<?= htmlspecialchars((string) $ram, ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars((string) $ram, ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- CHỌN DUNG LƯỢNG -->
            <div class="mb-3">

                <label class="form-label fw-bold">
                    Dung lượng
                </label>

                <select id="storage" class="form-select">

                    <?php
                    $storages = array_unique(
                        array_column($variants, 'storage')
                    );

                    foreach ($storages as $storage):
                    ?>

                        <option
                            value="<?= htmlspecialchars((string) $storage, ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars((string) $storage, ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- THÔNG BÁO CẤU HÌNH -->
            <div
                id="variant-message"
                class="alert alert-info"
                style="display:none;"
            ></div>

            <!-- TỒN KHO -->
            <div
                id="stock-message"
                class="alert alert-success"
            >
                ✓ Còn hàng: <?= $stock ?> sản phẩm
            </div>

            <!-- FORM THÊM VÀO GIỎ HÀNG -->
            <form
                method="post"
                action="/cart/add"
                class="mt-3"
            >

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

                    <label class="form-label fw-bold">
                        Số lượng
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        value="1"
                        min="1"
                        max="<?= $stock ?>"
                        class="form-control"
                        style="max-width:150px;"
                    >

                </div>

                <button
                    type="submit"
                    id="add-to-cart"
                    class="btn btn-warning btn-lg"
                    <?= $stock <= 0 ? 'disabled' : '' ?>
                >
                    🛒 Thêm vào giỏ hàng
                </button>

            </form>

        <?php else: ?>

            <!-- SẢN PHẨM CHƯA CÓ BIẾN THỂ -->

            <?php if ($stock > 0): ?>

                <div class="alert alert-success">
                    ✓ Còn hàng: <?= $stock ?> sản phẩm
                </div>

                <form method="post" action="/cart/add">

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= (int) $product['id'] ?>"
                    >

                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Số lượng
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="<?= $stock ?>"
                            class="form-control"
                            style="max-width:150px;"
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-warning btn-lg"
                    >
                        🛒 Thêm vào giỏ hàng
                    </button>

                </form>

            <?php else: ?>

                <div class="alert alert-danger">
                    Sản phẩm hiện đang hết hàng.
                </div>

            <?php endif; ?>

        <?php endif; ?>

        <!-- QUAY LẠI -->
        <a
            href="/products"
            class="btn btn-outline-dark mt-3"
        >
            ← Quay lại danh sách
        </a>

    </div>

</div>


<!-- ============================= -->
<!-- GIỚI THIỆU SẢN PHẨM -->
<!-- ============================= -->

<?php if (!empty($product['description'])): ?>

    <div class="product-description">

        <h3 class="section-heading">
            Giới thiệu sản phẩm
        </h3>

        <div class="description-content">
            <?= $sanitizeDescription(
                (string) $product['description']
            ) ?>
        </div>

    </div>

<?php endif; ?>


<!-- ============================= -->
<!-- JAVASCRIPT BIẾN THỂ -->
<!-- ============================= -->

<?php if ($hasVariants): ?>

<script>
    // Danh sách biến thể lấy từ PHP
    const variants = <?= $variantJson ?: '[]' ?>;

    const colorSelect = document.getElementById('color');
    const ramSelect = document.getElementById('ram');
    const storageSelect = document.getElementById('storage');

    const priceElement = document.getElementById('product-price');
    const oldPriceElement = document.getElementById('old-price');

    const stockMessage = document.getElementById('stock-message');
    const variantMessage = document.getElementById('variant-message');

    const variantIdInput = document.getElementById('variant_id');
    const quantityInput = document.getElementById('quantity');
    const addButton = document.getElementById('add-to-cart');

    // Định dạng tiền Việt Nam
    function formatPrice(price) {
        return Number(price).toLocaleString('vi-VN') + ' đ';
    }

    // Tìm biến thể phù hợp
    function updateVariant() {

        const color = colorSelect.value;
        const ram = ramSelect.value;
        const storage = storageSelect.value;

        const selectedVariant = variants.find(variant =>
            String(variant.color) === color &&
            String(variant.ram) === ram &&
            String(variant.storage) === storage
        );

        // Không tồn tại cấu hình
        if (!selectedVariant) {

            variantMessage.style.display = 'block';
            variantMessage.className = 'alert alert-warning';

            variantMessage.textContent =
                'Cấu hình này không có sẵn. Vui lòng chọn cấu hình khác.';

            stockMessage.style.display = 'none';

            priceElement.textContent = 'Chưa có giá';

            oldPriceElement.style.display = 'none';

            variantIdInput.value = '';

            quantityInput.value = 1;
            quantityInput.max = 1;
            quantityInput.disabled = true;

            addButton.disabled = true;

            return;
        }

        // Cập nhật thông tin biến thể
        variantMessage.style.display = 'none';

        const originalPrice = Number(selectedVariant.price);

        const salePrice = Number(selectedVariant.sale_price);

        const price = salePrice > 0 && salePrice < originalPrice
            ? salePrice
            : originalPrice;

        priceElement.textContent = formatPrice(price);

        // Hiển thị giá cũ nếu có giảm giá
        if (price < originalPrice) {

            oldPriceElement.textContent =
                formatPrice(originalPrice);

            oldPriceElement.style.display = 'block';

        } else {

            oldPriceElement.style.display = 'none';

        }

        // Cập nhật tồn kho
        const stock = Number(selectedVariant.stock);

        stockMessage.style.display = 'block';

        if (stock > 0) {

            stockMessage.className = 'alert alert-success';

            stockMessage.textContent =
                '✓ Còn hàng: ' + stock + ' sản phẩm';

            quantityInput.disabled = false;
            quantityInput.max = stock;
            quantityInput.value = 1;

            addButton.disabled = false;

        } else {

            stockMessage.className = 'alert alert-danger';

            stockMessage.textContent = 'Sản phẩm đã hết hàng.';

            quantityInput.value = 1;
            quantityInput.max = 1;
            quantityInput.disabled = true;

            addButton.disabled = true;

        }

        // Gửi ID biến thể lên giỏ hàng
        variantIdInput.value = selectedVariant.id;

    }

    // Khi khách hàng thay đổi cấu hình
    colorSelect.addEventListener('change', updateVariant);
    ramSelect.addEventListener('change', updateVariant);
    storageSelect.addEventListener('change', updateVariant);

    // Kiểm tra cấu hình ban đầu
    updateVariant();

</script>

<?php endif; ?>

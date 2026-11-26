<div class="admin-page">
    <aside class="admin-sidebar">
        <h2>⚙️ ADMIN</h2>
        <a href="/admin">📊 Tổng quan</a>
        <a href="/admin/products">📱 Quản lý sản phẩm</a>
        <a href="/admin/variants" class="active">🎨 Quản lý biến thể</a>
        <a href="/admin/categories">📂 Quản lý danh mục</a>
        <a href="/admin/orders">📦 Quản lý đơn hàng</a>
        <a href="/admin/revenue">💰 Quản lý doanh thu</a>
        <a href="/admin/users">👥 Quản lý người dùng</a>
        <hr>
        <a href="/">🏠 Về trang chủ</a>
    </aside>

    <div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">✏️ Sửa biến thể điện thoại</h2>

        <a href="/admin/variants" class="btn btn-outline-secondary">
            ← Quay lại
        </a>
    </div>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-warning">
            <?= htmlspecialchars($_SESSION['flash']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <?php if (!empty($variant)): ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form
                    method="POST"
                    action="/admin/variants/update"
                    enctype="multipart/form-data"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $variant['id'] ?>"
                    >

                    <!-- SẢN PHẨM -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Sản phẩm
                        </label>

                        <select
                            name="product_id"
                            class="form-select"
                            required
                        >
                            <option value="">-- Chọn điện thoại --</option>

                            <?php foreach ($products as $product): ?>
                                <option
                                    value="<?= (int) $product['id'] ?>"
                                    <?= (int) $product['id'] === (int) $variant['product_id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($product['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- SKU -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Mã SKU
                        </label>

                        <input
                            type="text"
                            name="sku"
                            class="form-control"
                            value="<?= htmlspecialchars($variant['sku'] ?? '') ?>"
                            required
                        >
                    </div>

                    <!-- MÀU SẮC -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Màu sắc
                        </label>

                        <input
                            type="text"
                            name="color"
                            class="form-control"
                            value="<?= htmlspecialchars($variant['color'] ?? '') ?>"
                            placeholder="Ví dụ: Đen, Trắng, Xanh"
                            required
                        >
                    </div>

                    <!-- RAM -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            RAM
                        </label>

                        <select name="ram" class="form-select" required>
                            <?php
                            $ramOptions = ['4GB', '6GB', '8GB', '12GB', '16GB'];
                            ?>

                            <?php foreach ($ramOptions as $ram): ?>
                                <option
                                    value="<?= $ram ?>"
                                    <?= ($variant['ram'] ?? '') === $ram ? 'selected' : '' ?>
                                >
                                    <?= $ram ?>
                                </option>
                            <?php endforeach; ?>

                            <?php if (!in_array($variant['ram'] ?? '', $ramOptions, true)): ?>
                                <option value="<?= htmlspecialchars($variant['ram'] ?? '') ?>" selected>
                                    <?= htmlspecialchars($variant['ram'] ?? '') ?>
                                </option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- DUNG LƯỢNG -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Dung lượng
                        </label>

                        <select name="storage" class="form-select" required>
                            <?php
                            $storageOptions = [
                                '64GB',
                                '128GB',
                                '256GB',
                                '512GB',
                                '1TB'
                            ];
                            ?>

                            <?php foreach ($storageOptions as $storage): ?>
                                <option
                                    value="<?= $storage ?>"
                                    <?= ($variant['storage'] ?? '') === $storage ? 'selected' : '' ?>
                                >
                                    <?= $storage ?>
                                </option>
                            <?php endforeach; ?>

                            <?php if (!in_array($variant['storage'] ?? '', $storageOptions, true)): ?>
                                <option value="<?= htmlspecialchars($variant['storage'] ?? '') ?>" selected>
                                    <?= htmlspecialchars($variant['storage'] ?? '') ?>
                                </option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- GIÁ BÁN -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Giá bán (VNĐ)
                        </label>

                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            min="1"
                            step="1"
                            value="<?= htmlspecialchars((string) ($variant['price'] ?? '')) ?>"
                            required
                        >
                    </div>

                    <!-- GIÁ KHUYẾN MÃI -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Giá khuyến mãi (VNĐ)
                        </label>

                        <input
                            type="number"
                            name="sale_price"
                            class="form-control"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars((string) ($variant['sale_price'] ?? '')) ?>"
                            placeholder="Để trống nếu không giảm giá"
                        >
                    </div>

                    <!-- TỒN KHO -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Số lượng tồn kho
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            min="0"
                            step="1"
                            value="<?= (int) ($variant['stock'] ?? 0) ?>"
                            required
                        >
                    </div>

                    <!-- ẢNH HIỆN TẠI -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Ảnh hiện tại
                        </label>

                        <div>
                            <?php if (!empty($variant['image'])): ?>
                                <img
                                    src="/<?= htmlspecialchars(ltrim($variant['image'], '/')) ?>"
                                    alt="Ảnh biến thể hiện tại"
                                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;"
                                >
                            <?php else: ?>
                                <p class="text-muted">Chưa có ảnh.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- CHỌN ẢNH MỚI -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Chọn ảnh mới
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            Để trống nếu muốn giữ ảnh hiện tại. Tối đa 3MB.
                        </small>
                    </div>

                    <!-- TRẠNG THÁI -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Trạng thái
                        </label>

                        <select name="status" class="form-select">
                            <option
                                value="1"
                                <?= (int) ($variant['status'] ?? 1) === 1 ? 'selected' : '' ?>
                            >
                                Đang bán
                            </option>

                            <option
                                value="0"
                                <?= (int) ($variant['status'] ?? 1) === 0 ? 'selected' : '' ?>
                            >
                                Ngừng bán
                            </option>
                        </select>
                    </div>

                    <!-- NÚT -->
                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-success"
                        >
                            💾 Cập nhật biến thể
                        </button>

                        <a
                            href="/admin/variants"
                            class="btn btn-secondary"
                        >
                            Hủy
                        </a>

                    </div>

                </form>

            </div>
        </div>

        <?php else: ?>

            <div class="alert alert-danger">
                Không tìm thấy dữ liệu biến thể.
            </div>

        <?php endif; ?>

    </div>
</div>


<style>

/* LAYOUT ADMIN */
.admin-page {
    display: flex;
    min-height: 650px;
    margin: 20px 0;
    gap: 25px;
}

/* SIDEBAR */
.admin-sidebar {
    width: 230px;
    flex-shrink: 0;
    background: #212529;
    border-radius: 10px;
    padding: 20px 15px;
    box-sizing: border-box;
}

.admin-sidebar h2 {
    color: white;
    margin: 0 0 25px;
    text-align: center;
}

.admin-sidebar a {
    display: block;
    color: #ddd;
    text-decoration: none;
    padding: 13px 15px;
    margin-bottom: 7px;
    border-radius: 6px;
    transition: 0.2s;
}

.admin-sidebar a:hover,
.admin-sidebar a.active {
    background: #ffc107;
    color: #212529;
    font-weight: 600;
}

.admin-sidebar hr {
    border: none;
    border-top: 1px solid #555;
    margin: 20px 0;
}

/* NỘI DUNG */
.admin-content {
    flex: 1;
    min-width: 0;
    padding: 0;
}

.admin-content h1 {
    margin-top: 0;
    font-size: 28px;
    font-weight: 700;
    color: #212529;
}

.admin-content h5 {
    color: #212529;
}

.admin-content .text-muted {
    color: #6c757d !important;
}

/* CARD */
.admin-content .card {
    background: #fff;
    border: 1px solid #e5e5e5 !important;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    overflow: hidden;
}

.admin-content .card-body {
    padding: 24px;
}

/* FORM */
.admin-content .form-label {
    color: #212529;
    font-size: 14px;
    margin-bottom: 7px;
}

.admin-content .form-control,
.admin-content .form-select {
    border: 1px solid #ced4da;
    border-radius: 7px;
    padding: 10px 12px;
    font-size: 14px;
}

.admin-content .form-control:focus,
.admin-content .form-select:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255,193,7,0.2);
}

/* BUTTON */
.admin-content .btn-warning {
    background: #ffc107;
    border-color: #ffc107;
    color: #212529;
    font-weight: 600;
}

.admin-content .btn-warning:hover {
    background: #e0a800;
    border-color: #e0a800;
}

.admin-content .btn {
    border-radius: 7px;
}

/* ALERT */
.admin-content .alert {
    border-radius: 8px;
    padding: 13px 16px;
}

/* TABLE */
.admin-content .table {
    width: 100%;
    margin-bottom: 0;
    vertical-align: middle;
}

.admin-content .table th {
    background: #f8f9fa;
    color: #555;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    padding: 14px 12px;
}

.admin-content .table td {
    font-size: 14px;
    padding: 14px 12px;
    white-space: nowrap;
}

.admin-content .table tbody tr:hover {
    background: #fafafa;
}

.admin-content .badge {
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .admin-content .card-body {
        padding: 18px;
    }
}

@media (max-width: 800px) {
    .admin-page {
        flex-direction: column;
        margin: 10px 0;
    }

    .admin-sidebar {
        width: 100%;
    }

    .admin-content {
        width: 100%;
    }
}

@media (max-width: 600px) {
    .admin-content h1 {
        font-size: 23px;
    }

    .admin-content .card-body {
        padding: 15px;
    }
}

</style>


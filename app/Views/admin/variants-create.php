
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
        <a href="/admin/inventory">📦 Thống kê tồn kho</a>
        <hr>
        <a href="/">🏠 Về trang chủ</a>
    </aside>

    <main class="admin-content">

        <div class="container-fluid py-2">

            <!-- TIÊU ĐỀ -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold mb-1">Thêm biến thể</h1>
                    <p class="text-muted mb-0">
                        Tạo biến thể sản phẩm mới
                    </p>
                </div>

                <a href="/admin/variants" class="btn btn-secondary">
                    Quay lại
                </a>
            </div>

            <!-- THÔNG BÁO -->
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <!-- FORM -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form method="POST"
                          action="/admin/variants/create"
                          enctype="multipart/form-data">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Sản phẩm</label>
                                <select name="product_id" class="form-select" required>
                                    <option value="">-- Chọn điện thoại --</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= (int) $product['id'] ?>">
                                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mã SKU</label>
                                <input type="text" name="sku"
                                       class="form-control"
                                       placeholder="Ví dụ: IP17-256-BLK"
                                       maxlength="100" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Màu sắc</label>
                                <input type="text" name="color"
                                       class="form-control"
                                       placeholder="Ví dụ: Đen, Trắng, Xanh"
                                       maxlength="100" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">RAM</label>
                                <select name="ram" class="form-select" required>
                                    <option value="">-- Chọn RAM --</option>
                                    <option value="4GB">4GB</option>
                                    <option value="6GB">6GB</option>
                                    <option value="8GB">8GB</option>
                                    <option value="12GB">12GB</option>
                                    <option value="16GB">16GB</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Dung lượng</label>
                                <select name="storage" class="form-select" required>
                                    <option value="">-- Chọn dung lượng --</option>
                                    <option value="64GB">64GB</option>
                                    <option value="128GB">128GB</option>
                                    <option value="256GB">256GB</option>
                                    <option value="512GB">512GB</option>
                                    <option value="1TB">1TB</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Giá bán (VNĐ)</label>
                                <input type="number" name="price"
                                       class="form-control"
                                       min="1" step="1"
                                       placeholder="Ví dụ: 25000000" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Giá khuyến mãi (VNĐ)</label>
                                <input type="number" name="sale_price"
                                       class="form-control"
                                       min="0" step="1"
                                       placeholder="Để trống nếu không giảm giá">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số lượng tồn kho</label>
                                <input type="number" name="stock"
                                       class="form-control"
                                       min="0" step="1"
                                       value="0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ảnh biến thể</label>
                                <input type="file" name="image"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">
                                <small class="text-muted">
                                    Chỉ nhận JPG, PNG, WEBP. Dung lượng tối đa 3MB.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="1">Đang bán</option>
                                    <option value="0">Ngừng bán</option>
                                </select>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-warning px-4 fw-bold">
                                    + Thêm biến thể
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </main>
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

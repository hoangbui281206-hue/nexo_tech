<div class="admin-page">

    <!-- SIDEBAR -->
<aside class="admin-sidebar">

    <h2>⚙️ ADMIN</h2>
    <a href="/admin">📊 Tổng quan</a>
    <a href="/admin/products" class="active">📱 Quản lý sản phẩm</a>
    <a href="/admin/variants">🎨 Quản lý biến thể</a>
    <a href="/admin/categories">📂 Quản lý danh mục</a>
    <a href="/admin/orders">📦 Quản lý đơn hàng</a>
    <a href="/admin/revenue">💰 Quản lý doanh thu</a>
    <a href="/admin/users">👥 Quản lý người dùng</a>
    <hr>
    <a href="/">🏠 Về trang chủ</a>

</aside>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0">
            Sửa sản phẩm
        </h1>

        <a
            href="/admin/products"
            class="btn btn-outline-secondary"
        >
            ← Quay lại
        </a>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form
                method="post"
                action="/admin/products/update"
                class="row g-3"
            >

                <!-- ID sản phẩm -->
                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $product['id'] ?>"
                >

                <!-- Tên sản phẩm -->
                <div class="col-md-6">

                    <label class="form-label fw-bold">
                        Tên điện thoại
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        value="<?= htmlspecialchars($product['name']) ?>"
                        required
                    >

                </div>

                <!-- Giá gốc -->
                <div class="col-md-3">

                    <label class="form-label fw-bold">
                        Giá gốc
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="price"
                        value="<?= number_format((float) $product['price'], 0, '', '') ?>"
                        inputmode="numeric"
                        required
                    >

                </div>

                <!-- Giá khuyến mãi -->
                <div class="col-md-3">

                    <label class="form-label fw-bold">
                        Giá khuyến mãi
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="sale_price"
                        value="<?= !empty($product['sale_price']) ? number_format((float) $product['sale_price'], 0, '', '') : '' ?>"
                        placeholder="Để trống nếu không giảm giá"
                        inputmode="numeric"
                    >

                </div>

                <!-- Tồn kho -->
                <div class="col-md-4">

                    <label class="form-label fw-bold">
                        Số lượng tồn kho
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        name="stock"
                        min="0"
                        value="<?= (int) $product['stock'] ?>"
                        required
                    >

                </div>

                <!-- Trạng thái -->
                <div class="col-md-4">

                    <label class="form-label fw-bold">
                        Trạng thái
                    </label>

                    <select
                        class="form-select"
                        name="status"
                    >
                        <option
                            value="1"
                            <?= (int) $product['status'] === 1 ? 'selected' : '' ?>
                        >
                            Đang bán
                        </option>

                        <option
                            value="0"
                            <?= (int) $product['status'] === 0 ? 'selected' : '' ?>
                        >
                            Tạm ẩn
                        </option>
                    </select>

                </div>

                <!-- Đường dẫn ảnh -->
                <div class="col-md-4">

                    <label class="form-label fw-bold">
                        Đường dẫn ảnh
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="image"
                        value="<?= htmlspecialchars($product['image'] ?? '') ?>"
                        placeholder="/assets/images/products/images.jpeg"
                    >

                    <small class="text-muted">
                        Ví dụ: /assets/images/products/images.jpeg
                    </small>

                </div>

                <!-- Xem trước ảnh -->
                <?php if (!empty($product['image'])): ?>

                    <div class="col-12">

                        <label class="form-label fw-bold">
                            Ảnh hiện tại
                        </label>

                        <div>
                            <img
                                src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                style="
                                    width: 180px;
                                    height: 180px;
                                    object-fit: contain;
                                    border: 1px solid #ddd;
                                    border-radius: 10px;
                                    padding: 10px;
                                    background: #fff;
                                "
                            >
                        </div>

                    </div>

                <?php endif; ?>

                <!-- MÔ TẢ SẢN PHẨM -->
                <div class="col-12">

                    <label class="form-label fw-bold">
                        Mô tả sản phẩm
                    </label>

                    <textarea
                        class="form-control"
                        name="description"
                        rows="6"
                        placeholder="Nhập mô tả chi tiết về điện thoại..."
                    ><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

                    <small class="text-muted">
                        Bạn có thể nhập thông tin về màn hình, camera,
                        dung lượng, pin và các đặc điểm của điện thoại.
                    </small>

                </div>

                <!-- Nút lưu -->
                <div class="col-12 mt-3">

                    <button
                        type="submit"
                        class="btn btn-warning px-4"
                    >
                        💾 Lưu thay đổi
                    </button>

                    <a
                        href="/admin/products"
                        class="btn btn-outline-secondary"
                    >
                        Hủy
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</div>

<style>
.admin-page {
    display: flex;
    min-height: 650px;
    margin: 20px 0;
    gap: 25px;
}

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

.admin-content {
    flex: 1;
    min-width: 0;
}

.admin-content h1 {
    margin-top: 0;
}

.page-description {
    color: #777;
    margin-bottom: 20px;
}

.admin-card {
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #ffc107;
    box-shadow: 0 0 0 3px rgba(255,193,7,.15);
}

.form-group small {
    display: block;
    color: #777;
    margin-top: 6px;
}

.status-label {
    display: flex !important;
    align-items: center;
    gap: 9px;
    cursor: pointer;
}

.status-label input {
    width: 17px;
    height: 17px;
    accent-color: #ffc107;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

.btn-save,
.btn-cancel {
    padding: 11px 18px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.btn-save {
    background: #ffc107;
    color: #212529;
}

.btn-save:hover {
    background: #e0a800;
}

.btn-cancel {
    background: #6c757d;
    color: white;
}

.alert {
    padding: 12px;
    margin-bottom: 20px;
    background: #d1e7dd;
    color: #0f5132;
    border-radius: 6px;
}

@media (max-width: 800px) {
    .admin-page {
        flex-direction: column;
    }

    .admin-sidebar {
        width: 100%;
    }
}
</style>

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

    <!-- NỘI DUNG CHÍNH -->
    <main class="admin-content">
        <div class="container-fluid py-2">

            <!-- TIÊU ĐỀ -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold mb-1">Thêm sản phẩm</h1>
                    <p class="text-muted mb-0">
                        Tạo sản phẩm điện thoại mới cho NEXO TECH
                    </p>
                </div>

                <a href="/admin/products" class="btn btn-secondary">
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

            <!-- FORM THÊM SẢN PHẨM -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form method="post"
                          action="/admin/products/create"
                          class="row g-3">

                        <!-- Tên sản phẩm -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Tên điện thoại
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                placeholder="Ví dụ: iPhone 16 Pro Max"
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
                                placeholder="Ví dụ: 18990000"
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
                                placeholder="Không bắt buộc"
                                inputmode="numeric"
                            >
                        </div>

                        <!-- Tồn kho -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                Tồn kho
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="stock"
                                min="0"
                                placeholder="Ví dụ: 10"
                                required
                            >
                        </div>

                        <!-- Trạng thái -->
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                Trạng thái
                            </label>

                            <select class="form-select" name="status">
                                <option value="1">Đang bán</option>
                                <option value="0">Tạm ẩn</option>
                            </select>
                        </div>

                        <!-- Đường dẫn ảnh -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Đường dẫn ảnh
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="image"
                                placeholder="/assets/images/products/images.jpeg"
                            >

                            <small class="text-muted">
                                Ví dụ: /assets/images/products/images.jpeg
                            </small>
                        </div>

                        <!-- Mô tả -->
                        <div class="col-12">
                            <label class="form-label fw-bold">
                                Mô tả sản phẩm
                            </label>

                            <textarea
                                class="form-control"
                                name="description"
                                rows="4"
                                placeholder="Nhập thông tin chi tiết về điện thoại..."
                            ></textarea>
                        </div>

                        <!-- NÚT THÊM -->
                        <div class="col-12">
                            <button
                                type="submit"
                                class="btn btn-warning px-4 fw-bold"
                            >
                                + Thêm sản phẩm
                            </button>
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
    font-weight: 600;
}

.admin-sidebar hr {
    border: none;
    border-top: 1px solid #555;
    margin: 20px 0;
}

/* NỘI DUNG CHÍNH */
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

.admin-content .text-muted {
    color: #6c757d !important;
}

/* CARD */
.admin-content .card {
    background: #fff;
    border: 1px solid #e5e5e5 !important;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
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
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.2);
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

/* THÔNG BÁO */
.admin-content .alert {
    border-radius: 8px;
    padding: 13px 16px;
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

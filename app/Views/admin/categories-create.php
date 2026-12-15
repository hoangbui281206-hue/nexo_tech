
<div class="admin-page">

    <aside class="admin-sidebar">
        <h2>⚙️ ADMIN</h2>
        <a href="/admin">📊 Tổng quan</a>
        <a href="/admin/products">📱 Quản lý sản phẩm</a>
        <a href="/admin/variants">🎨 Quản lý biến thể</a>
        <a href="/admin/categories" class="active">📂 Quản lý danh mục</a>
        <a href="/admin/orders">📦 Quản lý đơn hàng</a>
        <a href="/admin/revenue">💰 Quản lý doanh thu</a>
        <a href="/admin/users">👥 Quản lý người dùng</a>
        <a href="/admin/inventory">📦 Thống kê tồn kho</a>
        <hr>
        <a href="/">🏠 Về trang chủ</a>
    </aside>

    <main class="admin-content">
        <div class="container-fluid py-2">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold mb-1">Thêm danh mục</h1>
                    <p class="text-muted mb-0">
                        Tạo danh mục sản phẩm mới
                    </p>
                </div>

                <a href="/admin/categories" class="btn btn-secondary">
                    Quay lại
                </a>
            </div>

            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form method="post"
                          action="/admin/categories/create"
                          class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Tên danh mục
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                placeholder="Ví dụ: Điện thoại iPhone"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Slug
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                name="slug"
                                placeholder="Ví dụ: dien-thoai-iphone"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">
                                Mô tả danh mục
                            </label>
                            <textarea
                                class="form-control"
                                name="description"
                                rows="4"
                                placeholder="Nhập mô tả danh mục..."
                            ></textarea>
                        </div>

                        <!-- ĐƯỜNG DẪN ẢNH -->
                        <div class="col-12">
                            <label class="form-label fw-bold" for="image">
                                Đường dẫn ảnh
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="image"
                                name="image"
                                placeholder="https://example.com/logo.png"
                            >

                            <small class="text-muted">
                                Nhập đường dẫn ảnh logo thương hiệu (PNG, JPG, SVG, WEBP).
                            </small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                Trạng thái
                            </label>
                            <select class="form-select" name="status">
                                <option value="1">Đang hoạt động</option>
                                <option value="0">Ngừng hoạt động</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-warning px-4 fw-bold">
                                + Thêm danh mục
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </main>
</div>

<style>

/* ==========================================
   LAYOUT ADMIN - ĐỒNG BỘ DASHBOARD
========================================== */

.admin-page {
    display: flex;
    min-height: 650px;
    margin: 20px 0;
    gap: 25px;
}

/* ==========================================
   SIDEBAR
========================================== */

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

/* ==========================================
   NỘI DUNG CHÍNH
========================================== */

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

/* ==========================================
   CARD
========================================== */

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

/* ==========================================
   FORM NHẬP LIỆU
========================================== */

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

/* ==========================================
   BUTTON
========================================== */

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

.admin-content .btn-dark {
    background: #212529;
    border-color: #212529;
}

.admin-content .btn {
    border-radius: 7px;
}

/* ==========================================
   THÔNG BÁO
========================================== */

.admin-content .alert {
    border-radius: 8px;
    padding: 13px 16px;
}

/* ==========================================
   BẢNG DANH MỤC
========================================== */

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
}

.admin-content .table tbody tr:hover {
    background: #fafafa;
}

.admin-content .badge {
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 12px;
}

/* ==========================================
   RESPONSIVE
========================================== */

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
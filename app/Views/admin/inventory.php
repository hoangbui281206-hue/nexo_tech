<div class="admin-page">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h2>⚙️ ADMIN</h2>

        <a href="/admin">📊 Tổng quan</a>
        <a href="/admin/products">📱 Quản lý sản phẩm</a>
        <a href="/admin/variants">🎨 Quản lý biến thể</a>
        <a href="/admin/categories">📂 Quản lý danh mục</a>
        <a href="/admin/orders">📦 Quản lý đơn hàng</a>
        <a href="/admin/revenue">💰 Quản lý doanh thu</a>
        <a href="/admin/users">👥 Quản lý người dùng</a>
        <a href="/admin/inventory" class="active">📦 Thống kê tồn kho</a>

        <hr>
        <a href="/">🏠 Về trang chủ</a>
    </aside>

    <!-- NỘI DUNG CHÍNH -->
    <main class="admin-content">

        <div class="container-fluid py-2">

            <div class="mb-4">
                <h1 class="fw-bold mb-1">Thống kê tồn kho</h1>
                <p class="text-muted mb-0">
                    Theo dõi số lượng tồn kho của các biến thể đang kinh doanh.
                </p>
            </div>

                <div class="page-header">
                    <h2>📦 Thống kê tồn kho</h2>
                    <p>Quản lý số lượng hàng hóa đang kinh doanh</p>
                </div>

                <!-- Thống kê tổng quan -->
                <div class="inventory-stats">

                    <div class="inventory-card">
                        <div class="inventory-icon">📱</div>
                        <div>
                            <p>Tổng biến thể</p>
                            <h3><?= number_format($stats['total_variants'] ?? 0) ?></h3>
                        </div>
                    </div>

                    <div class="inventory-card">
                        <div class="inventory-icon">📦</div>
                        <div>
                            <p>Tổng số lượng tồn kho</p>
                            <h3><?= number_format($stats['total_stock'] ?? 0) ?></h3>
                        </div>
                    </div>

                    <div class="inventory-card warning">
                        <div class="inventory-icon">⚠️</div>
                        <div>
                            <p>Sắp hết hàng</p>
                            <h3><?= number_format($stats['low_stock'] ?? 0) ?></h3>
                        </div>
                    </div>

                    <div class="inventory-card danger">
                        <div class="inventory-icon">❌</div>
                        <div>
                            <p>Hết hàng</p>
                            <h3><?= number_format($stats['out_of_stock'] ?? 0) ?></h3>
                        </div>
                    </div>

                </div>

                <!-- Tìm kiếm và lọc -->
                <form method="GET" action="/admin/inventory" class="inventory-filter">

                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm tên sản phẩm, màu sắc, RAM, bộ nhớ..."
                        value="<?= htmlspecialchars($keyword ?? '') ?>"
                    >

                    <select name="filter">
                        <option value="">Tất cả tình trạng</option>
                        <option value="available" <?= ($filter ?? '') === 'available' ? 'selected' : '' ?>>
                            Còn hàng
                        </option>
                        <option value="low" <?= ($filter ?? '') === 'low' ? 'selected' : '' ?>>
                            Sắp hết hàng
                        </option>
                        <option value="out" <?= ($filter ?? '') === 'out' ? 'selected' : '' ?>>
                            Hết hàng
                        </option>
                    </select>

                    <button type="submit" class="btn-filter">Lọc dữ liệu</button>

                    <a href="/admin/inventory" class="btn-reset">Đặt lại</a>

                </form>

                <!-- Bảng tồn kho -->
                <div class="inventory-table-wrapper">

                    <h3>Danh sách tồn kho</h3>

                    <table class="inventory-table">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Sản phẩm</th>
                                <th>Màu sắc</th>
                                <th>RAM</th>
                                <th>Bộ nhớ</th>
                                <th>Số lượng tồn</th>
                                <th>Tình trạng</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($variants)): ?>

                                <?php foreach ($variants as $index => $variant): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <?= htmlspecialchars($variant['product_name'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($variant['color'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($variant['ram'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($variant['storage'] ?? '') ?>
                                        </td>

                                        <td>
                                            <strong><?= number_format((int) $variant['stock']) ?></strong>
                                        </td>

                                        <td>
                                            <?php if ((int) $variant['stock'] === 0): ?>
                                                <span class="stock-badge out">Hết hàng</span>
                                            <?php elseif ((int) $variant['stock'] <= 10): ?>
                                                <span class="stock-badge low">Sắp hết hàng</span>
                                            <?php else: ?>
                                                <span class="stock-badge available">Còn hàng</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-data">
                                        Không tìm thấy dữ liệu tồn kho.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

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

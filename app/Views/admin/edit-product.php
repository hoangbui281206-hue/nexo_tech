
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
        <a href="/admin/inventory">📦 Thống kê tồn kho</a>
        <hr>
        <a href="/">🏠 Về trang chủ</a>
    </aside>

    <div class="container py-4 admin-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold mb-0">Sửa sản phẩm</h1>

            <a href="/admin/products" class="btn btn-outline-secondary">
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

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $product['id'] ?>"
                    >

                    <!-- Tên sản phẩm -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Tên sản phẩm
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            value="<?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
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

                        <select class="form-select" name="status">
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
                            value="<?= htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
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
                                    src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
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
                            Mô tả chi tiết sản phẩm
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="8"
                        ><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                        <small class="text-muted">
                            Có thể định dạng tiêu đề, đoạn văn, danh sách và bảng trong bài giới thiệu sản phẩm.
                        </small>
                    </div>

                    <!-- THÔNG SỐ KỸ THUẬT -->
                    <div class="col-12">
                        <label class="form-label fw-bold">
                            Thông số kỹ thuật
                        </label>

                        <textarea
                            class="form-control"
                            name="specifications"
                            rows="8"
                            placeholder="Màn hình: OLED 6.7 inch&#10;Chip: Apple A-series&#10;RAM: 8GB&#10;Bộ nhớ: 256GB&#10;Camera: 48MP&#10;Pin: ..."
                        ><?= htmlspecialchars($product['specifications'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                        <small class="text-muted">
                            Mỗi dòng nhập một thông số theo định dạng: Tên thông số: Giá trị.
                        </small>
                    </div>

                    <!-- NÚT LƯU -->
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

.ck-editor__editable {
    min-height: 300px;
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

<!-- CKEDITOR -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const descriptionElement = document.querySelector('#description');

    if (descriptionElement && typeof ClassicEditor !== 'undefined') {
        ClassicEditor
            .create(descriptionElement, {
                toolbar: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'insertTable',
                    'link',
                    '|',
                    'undo',
                    'redo'
                ]
            })
            .catch(error => {
                console.error('Không thể khởi tạo CKEditor:', error);
            });
    }
});
</script>

<div class="admin-dashboard">

    <aside class="admin-sidebar">

        <h2>⚙️ ADMIN</h2>

        <a href="/admin">
            📊 Tổng quan
        </a>

        <a href="/admin/products">
            📱 Quản lý sản phẩm
        </a>

        <a href="/admin/variants">
            🎨 Quản lý biến thể
        </a>

        <a href="/admin/categories">
            📂 Quản lý danh mục
        </a>

        <a href="/admin/orders">
            📦 Quản lý đơn hàng
        </a>

        <a href="/admin/revenue" class="active">
            💰 Quản lý doanh thu
        </a>

        <a href="/admin/users">
            👥 Quản lý người dùng
        </a>

        <a href="/admin/inventory">
            📦 Thống kê tồn kho
        </a>

        <hr>

        <a href="/">
            🏠 Về trang chủ
        </a>

    </aside>


    <main class="admin-content">

        <h1>Quản lý doanh thu</h1>

        <p class="welcome">
            Thống kê doanh thu từ các đơn hàng đã hoàn thành.
        </p>


        <!-- THỐNG KÊ DOANH THU -->
        <div class="revenue-grid">

            <div class="revenue-card">

                <span class="revenue-icon">
                    📅
                </span>

                <div>
                    <p>Doanh thu hôm nay</p>

                    <h2>
                        <?= number_format(
                            (float) $revenueToday,
                            0,
                            ',',
                            '.'
                        ) ?> đ
                    </h2>
                </div>

            </div>


            <div class="revenue-card">

                <span class="revenue-icon">
                    📆
                </span>

                <div>
                    <p>Doanh thu tháng này</p>

                    <h2>
                        <?= number_format(
                            (float) $revenueThisMonth,
                            0,
                            ',',
                            '.'
                        ) ?> đ
                    </h2>
                </div>

            </div>


            <div class="revenue-card">

                <span class="revenue-icon">
                    💰
                </span>

                <div>
                    <p>Tổng doanh thu</p>

                    <h2>
                        <?= number_format(
                            (float) $totalRevenue,
                            0,
                            ',',
                            '.'
                        ) ?> đ
                    </h2>
                </div>

            </div>


            <div class="revenue-card">

                <span class="revenue-icon">
                    📦
                </span>

                <div>
                    <p>Đơn hoàn thành</p>

                    <h2>
                        <?= (int) $completedOrders ?>
                    </h2>
                </div>

            </div>

        </div>

        <!-- BỘ LỌC DOANH THU -->
        <div class="revenue-filter-card">

            <div class="section-header">
                <h2>🔎 Tìm kiếm và lọc đơn hàng</h2>
                <p>Lọc các đơn hàng đã hoàn thành theo nhu cầu.</p>
            </div>

                <form action="/admin/revenue" method="GET" class="revenue-filter-form">

                    <!-- Hàng 1: Tìm kiếm -->
                    <div class="filter-search">
                        <label for="keyword">Tìm kiếm đơn hàng</label>
                        <input
                            type="text"
                            id="keyword"
                            name="keyword"
                            placeholder="Nhập mã đơn hàng, tên khách hàng hoặc số điện thoại..."
                            value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                        >
                    </div>

                    <!-- Hàng 2: Ngày và sắp xếp -->
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label for="from_date">Từ ngày</label>
                            <input
                                type="date"
                                id="from_date"
                                name="from_date"
                                value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>"
                            >
                        </div>

                        <div class="filter-group">
                            <label for="to_date">Đến ngày</label>
                            <input
                                type="date"
                                id="to_date"
                                name="to_date"
                                value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>"
                            >
                        </div>

                        <div class="filter-group">
                            <label for="sort">Sắp xếp theo</label>
                            <select id="sort" name="sort">
                                <option value="newest" <?= ($_GET['sort'] ?? 'newest') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                                <option value="oldest" <?= ($_GET['sort'] ?? '') === 'oldest' ? 'selected' : '' ?>>Cũ nhất</option>
                                <option value="highest" <?= ($_GET['sort'] ?? '') === 'highest' ? 'selected' : '' ?>>Doanh thu cao nhất</option>
                                <option value="lowest" <?= ($_GET['sort'] ?? '') === 'lowest' ? 'selected' : '' ?>>Doanh thu thấp nhất</option>
                            </select>
                        </div>
                    </div>

                    <!-- Nút thao tác -->
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-search"></i>
                            Lọc doanh thu
                        </button>

                        <a href="/admin/revenue" class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Đặt lại
                        </a>
                    </div>

                </form>


        </div>

        <!-- DANH SÁCH ĐƠN HÀNG -->
        <div class="revenue-table-card">


            <div class="section-header">

                <div>

                    <h2>
                        Đơn hàng đã hoàn thành
                    </h2>

                    <p>
                        Danh sách các đơn hàng được tính vào doanh thu.
                    </p>

                </div>

            </div>


            <?php if (empty($orders)): ?>

                <div class="empty-data">

                    <div>📭</div>

                    <h3>
                        Chưa có doanh thu
                    </h3>

                    <p>
                        Chưa có đơn hàng nào hoàn thành.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-wrapper">

                    <table class="revenue-table">

                        <thead>

                            <tr>
                                <th>Mã đơn</th>
                                <th>Thời gian đặt</th>
                                <th>Khách hàng</th>
                                <th>Số điện thoại</th>
                                <th>Thanh toán</th>
                                <th>Doanh thu</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($orders as $order): ?>

                                <tr>

                                    <td>
                                        #<?= (int) $order['id'] ?>
                                    </td>

                                    <td>
                                        <?php
                                            if (!empty($order['created_at'])):
                                                echo date(
                                                    'd/m/Y H:i:s',
                                                    strtotime($order['created_at'])
                                                );
                                            else:
                                                echo 'N/A';
                                            endif;
                                        ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $order['customer_name']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $order['phone']
                                        ) ?>
                                    </td>

                                    <td>

                                        <?php if (
                                            ($order['payment_method'] ?? '')
                                            === 'online'
                                        ): ?>

                                            <span class="payment-online">
                                                Online
                                            </span>

                                        <?php else: ?>

                                            <span class="payment-cod">
                                                COD
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="money">

                                        <?= number_format(
                                            (float) $order['total'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?> đ

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>


<style>

.admin-dashboard {
    display: flex;
    gap: 25px;
    margin: 20px 0;
    min-height: 650px;
}

.admin-sidebar {
    width: 230px;
    flex-shrink: 0;
    padding: 20px 15px;
    background: #212529;
    border-radius: 10px;
}

.admin-sidebar h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 25px;
}

.admin-sidebar a {
    display: block;
    padding: 13px 15px;
    margin-bottom: 7px;
    color: #ddd;
    text-decoration: none;
    border-radius: 6px;
}

.admin-sidebar a:hover,
.admin-sidebar a.active {
    background: #ffc107;
    color: #212529;
}

.admin-sidebar hr {
    border-color: #555;
    margin: 20px 0;
}

.admin-content {
    flex: 1;
    min-width: 0;
}

.welcome {
    color: #777;
}

/* THỐNG KÊ DOANH THU */
.revenue-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin: 28px 0;
}

.revenue-card {
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
    padding: 24px 20px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.035);
    transition: 0.2s ease;
}

.revenue-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(0,0,0,0.07);
}

.revenue-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 55px;
    height: 55px;
    font-size: 27px;
    background: #fff7db;
    border-radius: 12px;
}

.revenue-card p {
    margin: 0 0 9px;
    color: #737373;
    font-size: 14px;
    line-height: 1.4;
}

.revenue-card h2 {
    margin: 0;
    color: #202124;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.revenue-table-card {
    padding: 25px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.035);
}

.revenue-table-card .section-header h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 700;
}

.revenue-table-card .section-header p {
    color: #858585;
    font-size: 14px;
}



.section-header h2 {
    margin: 0;
}

.section-header p {
    color: #777;
}

/* BẢNG DOANH THU */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
    margin-top: 22px;
}

.revenue-table {
    width: 100% !important;
    min-width: 950px;
    table-layout: fixed;
    border-collapse: collapse;
    margin: 0;
}
.revenue-table th,
.revenue-table td {
    padding: 17px 16px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.revenue-table th {
    background: #f5f7fa;
    color: #495057;
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

.revenue-table td {
    font-size: 14px;
    color: #343a40;
}

.revenue-table tbody tr:hover {
    background: #fffdf5;
}

/* Độ rộng từng cột */
.revenue-table th:nth-child(1),
.revenue-table td:nth-child(1) {
    width: 10%;
}

.revenue-table th:nth-child(2),
.revenue-table td:nth-child(2) {
    width: 22%;
}

.revenue-table th:nth-child(3),
.revenue-table td:nth-child(3) {
    width: 16%;
}

.revenue-table th:nth-child(4),
.revenue-table td:nth-child(4) {
    width: 19%;
}

.revenue-table th:nth-child(5),
.revenue-table td:nth-child(5) {
    width: 13%;
}

.revenue-table th:nth-child(6),
.revenue-table td:nth-child(6) {
    width: 20%;
}
.revenue-table th {
    background: #f5f5f5;
}

.money {
    font-weight: bold;
}

.payment-online,
.payment-cod {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
}

.payment-online {
    background: #d1e7dd;
    color: #0f5132;
}

.payment-cod {
    background: #fff3cd;
    color: #856404;
}

.empty-data {
    padding: 50px 20px;
    text-align: center;
    color: #777;
}

.empty-data div {
    font-size: 45px;
}



/* KHUNG LỌC DOANH THU */
.revenue-filter-card {
    padding: 28px;
    margin-bottom: 26px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
}

/* HÀNG TÌM KIẾM */
.filter-search {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
    margin-top: 25px;
}

.filter-search label,
.filter-group label {
    color: #343a40;
    font-size: 14px;
    font-weight: 600;
}

.filter-search input,
.filter-group input,
.filter-group select {
    box-sizing: border-box;
    width: 100%;
    height: 50px;
    padding: 0 15px;
    border: 1px solid #dfe3e8;
    border-radius: 9px;
    background: #fff;
    color: #343a40;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: 0.2s ease;
}

.filter-search input:focus,
.filter-group input:focus,
.filter-group select:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.15);
}

/* HÀNG NGÀY VÀ SẮP XẾP */
.filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 0;
}

/* NÚT THAO TÁC */
.filter-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 24px;
}

.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 46px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s ease;
}

/* NÚT LỌC */
.btn-filter {
    padding: 0 28px;
    border: 1px solid #ffc107;
    background: #ffc107;
    color: #212529;
    box-shadow: 0 3px 8px rgba(255, 193, 7, 0.2);
}

.btn-filter:hover {
    background: #e5ac00;
    border-color: #e5ac00;
    transform: translateY(-2px);
}

/* NÚT ĐẶT LẠI */
.btn-reset {
    min-height: 40px;
    padding: 0 15px;
    border: 1px solid #e5e7eb;
    background: #f8f9fa;
    color: #495057;
}

.btn-reset:hover {
    background: #e9ecef;
}

/* RESPONSIVE */
@media (max-width: 750px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        flex-wrap: wrap;
    }

    .btn-filter {
        flex: 1;
    }
}


</style>
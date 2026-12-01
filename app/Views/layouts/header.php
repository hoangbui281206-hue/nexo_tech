<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>NEXO TECH - Điện thoại chính hãng</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
    
    <!-- CSS của dự án -->
    <link
        href="/assets/css/style.css"
        rel="stylesheet"
    >
</head>

<body>

<!-- ==========================================
     NAVBAR NEXO TECH
========================================== -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2"
           href="/">

            <span class="text-info fs-3">
                <i class="bi bi-phone"></i>
            </span>

            <span class="fs-4">
                NEXO <span class="text-info">TECH</span>
            </span>

        </a>

        <!-- MOBILE BUTTON -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
            aria-controls="nav"
            aria-expanded="false"
            aria-label="Mở menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <!-- TRANG CHỦ -->
                <li class="nav-item">
                    <a class="nav-link" href="/">
                        <i class="bi bi-house-door me-1"></i>
                        Trang chủ
                    </a>
                </li>

                <!-- SẢN PHẨM -->
                <li class="nav-item">
                    <a class="nav-link" href="/products">
                        <i class="bi bi-phone me-1"></i>
                        Điện thoại
                    </a>
                </li>

                <!-- DANH MỤC -->
                <li class="nav-item">
                    <a class="nav-link" href="/categories">
                        <i class="bi bi-grid me-1"></i>
                        Danh mục
                    </a>
                </li>

                <!-- GIỎ HÀNG -->
                <li class="nav-item">

                    <a class="nav-link position-relative" href="/cart">

                        <i class="bi bi-cart3 me-1"></i>
                        Giỏ hàng

                        <?php
                        $cartCount = array_sum(
                            array_column(
                                $_SESSION['cart'] ?? [],
                                'quantity'
                            )
                        );
                        ?>

                        <?php if ($cartCount > 0): ?>
                            <span class="badge rounded-pill bg-danger ms-1">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>

                    </a>

                </li>

                <?php if (!empty($_SESSION['user'])): ?>

                    <!-- ĐƠN HÀNG -->
                    <li class="nav-item">
                        <a class="nav-link" href="/my-orders">
                            <i class="bi bi-box-seam me-1"></i>
                            Đơn hàng
                        </a>
                    </li>

                    <!-- USER -->
                    <li class="nav-item">

                        <span class="nav-link text-info fw-semibold">

                            <i class="bi bi-person-circle me-1"></i>

                            <?= htmlspecialchars(
                                $_SESSION['user']['name'] ?? 'Khách hàng'
                            ) ?>

                        </span>

                    </li>

                    <!-- ADMIN -->
                    <?php if (
                        ($_SESSION['user']['role'] ?? '') === 'admin'
                    ): ?>

                        <li class="nav-item">

                            <a class="btn btn-outline-info btn-sm px-3"
                               href="/admin">

                                <i class="bi bi-speedometer2 me-1"></i>
                                Quản trị

                            </a>

                        </li>

                    <?php endif; ?>

                    <!-- LOGOUT -->
                    <li class="nav-item ms-lg-2">

                        <form method="post" action="/logout" class="m-0">

                            <button type="submit"
                                    class="btn btn-outline-light btn-sm px-3">

                                <i class="bi bi-box-arrow-right me-1"></i>
                                Đăng xuất

                            </button>

                        </form>

                    </li>

                <?php else: ?>

                    <!-- LOGIN -->
                    <li class="nav-item">

                        <a class="nav-link" href="/login">
                            <i class="bi bi-person me-1"></i>
                            Đăng nhập
                        </a>

                    </li>

                    <!-- REGISTER -->
                    <li class="nav-item ms-lg-2">

                        <a class="btn btn-warning btn-sm fw-semibold px-3"
                           href="/register">

                            <i class="bi bi-person-plus me-1"></i>
                            Đăng ký

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<!-- ==========================================
     NỘI DUNG TRANG
========================================== -->
<main class="container py-4">

    <!-- Thông báo hệ thống -->
    <?php if (!empty($_SESSION['flash'])): ?>

        <div
            class="alert alert-info alert-dismissible fade show"
            role="alert"
        >
            <?= htmlspecialchars($_SESSION['flash']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Đóng"
            ></button>
        </div>

        <?php unset($_SESSION['flash']); ?>

    <?php endif; ?>
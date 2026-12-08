
<div class="auth-box">
    <h2 class="fw-bold mb-4">Đăng nhập</h2>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <form method="post" action="/login">

        <input
            class="form-control mb-3"
            type="text"
            name="username"
            placeholder="Username"
            minlength="3"
            maxlength="30"
            required
        >

        <input
            class="form-control mb-3"
            type="password"
            name="password"
            placeholder="Password"
            minlength="6"
            maxlength="10"
            required
        >

        <button class="btn btn-dark w-100">
            Đăng nhập
        </button>

    </form>

    <p class="mt-3">
        Chưa có tài khoản?
        <a href="/register">Đăng ký</a>
    </p>
</div>

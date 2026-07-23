<?php include_once __DIR__ . '/../includes/auth.php'; ?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="col-12 d-flex justify-content-center align-items-center auth-container">
    <div class="card shadow-lg p-4 auth-card">
        <h3 class="text-center mb-4"><i class="bi bi-shield-lock-fill text-primary"></i> Admin Đăng Nhập</h3>

        <?php if (($_GET['error'] ?? '') === 'invalid'): ?>
            <div class="alert alert-danger">Email hoặc mật khẩu admin không đúng.</div>
        <?php elseif (($_GET['error'] ?? '') === 'missing'): ?>
            <div class="alert alert-warning">Vui lòng nhập đầy đủ email và mật khẩu.</div>
        <?php endif; ?>

        <form action="../actions/admin_login.php" method="post">
            <div class="mb-3">
                <label for="admin-email" class="form-label fw-semibold">Email Admin</label>
                <input type="email" id="admin-email" name="email" class="form-control" placeholder="admin@email.com" required>
            </div>
            <div class="mb-3">
                <label for="admin-password" class="form-label fw-semibold">Mật khẩu</label>
                <div class="input-group">
                    <input type="password" id="admin-password" name="password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-password-toggle="admin-password" aria-label="Hiện mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Đăng Nhập Admin</button>
        </form>

        <div class="text-center">
            <a href="../client/login.php" class="text-decoration-none fw-bold">Sang đăng nhập khách hàng</a>
        </div>
    </div>
</div>
<?php include_once __DIR__ . '/../includes/footer-auth.php'; ?>

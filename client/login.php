<?php include_once '../includes/auth.php'; ?>
<?php include_once '../includes/header.php'; ?>
<div class="col-12 d-flex justify-content-center align-items-center auth-container">
    <div class="card shadow-lg p-4 auth-card">
        <h3 class="text-center mb-4"><i class="bi bi-person-circle text-primary"></i> Khách Hàng Đăng Nhập</h3>

        <?php if (($_GET['error'] ?? '') === 'invalid'): ?>
            <div class="alert alert-danger">Email hoặc mật khẩu không đúng.</div>
        <?php elseif (($_GET['error'] ?? '') === 'locked'): ?>
            <div class="alert alert-danger">Tài khoản của bạn đã bị khóa.</div>
        <?php elseif (($_GET['error'] ?? '') === 'missing'): ?>
            <div class="alert alert-warning">Vui lòng nhập đầy đủ email và mật khẩu.</div>
        <?php endif; ?>
        
        <form action="../actions/login.php" method="post">
            <div class="mb-3">
                <label for="login-email" class="form-label fw-semibold">Địa chỉ Email</label>
                <input type="email" id="login-email" name="email" class="form-control" placeholder="vana@email.com" required>
            </div>
            <div class="mb-3">
                <label for="login-password" class="form-label fw-semibold">Mật khẩu</label>
                <div class="input-group">
                    <input type="password" id="login-password" name="password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-password-toggle="login-password" aria-label="Hiện mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Đăng Nhập</button>
        </form>

        <div class="text-center">
            <span class="text-muted">Chưa có tài khoản?</span>
            <a href="register.php" class="text-decoration-none fw-bold text-success">Đăng ký tại đây</a>
        </div>
    </div>
</div>
<?php include_once '../includes/footer-auth.php'; ?>

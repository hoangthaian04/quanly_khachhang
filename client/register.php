<?php include_once '../includes/auth.php'; ?>
<?php include_once '../includes/header.php'; ?>
<div class="col-12 d-flex justify-content-center align-items-center auth-container">
    <div class="card shadow-lg p-4 auth-card-reg">
        <h3 class="text-center mb-3"><i class="bi bi-person-plus text-success"></i> Đăng Ký Tài Khoản</h3>

        <?php if (($_GET['error'] ?? '') === 'exists'): ?>
            <div class="alert alert-danger">Email này đã được đăng ký.</div>
        <?php elseif (($_GET['error'] ?? '') === 'password'): ?>
            <div class="alert alert-warning">Mật khẩu xác nhận không khớp.</div>
        <?php elseif (($_GET['error'] ?? '') === 'email'): ?>
            <div class="alert alert-warning">Email không hợp lệ.</div>
        <?php elseif (($_GET['error'] ?? '') === 'missing'): ?>
            <div class="alert alert-warning">Vui lòng nhập đầy đủ thông tin bắt buộc.</div>
        <?php endif; ?>
        
        <form action="../actions/register.php" method="post">
            <div class="mb-3">
                <label for="register-name" class="form-label fw-semibold">Họ và Tên <span class="text-danger">*</span></label>
                <input type="text" id="register-name" name="fullname" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="mb-3">
                <label for="register-phone" class="form-label fw-semibold">Số Điện thoại <span class="text-danger">*</span></label>
                <input type="tel" id="register-phone" name="phone" class="form-control" placeholder="Ví dụ: 0901234567" required>
            </div>
            <div class="mb-3">
                <label for="register-email" class="form-label fw-semibold">Địa chỉ Email <span class="text-danger">*</span></label>
                <input type="email" id="register-email" name="email" class="form-control" placeholder="vana@email.com" required>
            </div>
            <div class="mb-3">
                <label for="register-password" class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" id="register-password" name="password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-password-toggle="register-password" aria-label="Hiện mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <label for="register-confirm-password" class="form-label fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" id="register-confirm-password" name="confirm_password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-password-toggle="register-confirm-password" aria-label="Hiện mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-3">Đăng Ký</button>
        </form>

        <div class="text-center">
            <span class="text-muted">Đã có tài khoản?</span>
            <a href="login.php" class="text-decoration-none fw-bold">Đăng nhập ngay</a>
        </div>
    </div>
</div>
<?php include_once '../includes/footer-auth.php'; ?>

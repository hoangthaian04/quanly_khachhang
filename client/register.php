<?php include_once '../includes/header.php'; ?>
<div class="col-12 d-flex justify-content-center align-items-center auth-container">
    <div class="card shadow-lg p-4 auth-card-reg">
        <h3 class="text-center mb-3"><i class="bi bi-person-plus text-success"></i> Đăng Ký Tài Khoản</h3>
        
        <form action="profile.php">
            <div class="mb-3">
                <label for="register-name" class="form-label fw-semibold">Họ và Tên <span class="text-danger">*</span></label>
                <input type="text" id="register-name" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="mb-3">
                <label for="register-phone" class="form-label fw-semibold">Số Điện thoại <span class="text-danger">*</span></label>
                <input type="tel" id="register-phone" class="form-control" placeholder="Ví dụ: 0901234567" required>
            </div>
            <div class="mb-3">
                <label for="register-email" class="form-label fw-semibold">Địa chỉ Email <span class="text-danger">*</span></label>
                <input type="email" id="register-email" class="form-control" placeholder="vana@email.com" required>
            </div>
            <div class="mb-3">
                <label for="register-password" class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" id="register-password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="register-confirm-password" class="form-label fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                <input type="password" id="register-confirm-password" class="form-control" required>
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

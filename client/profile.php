<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-person-check-fill"></i> Quản lý Tài khoản & Điểm thành viên</h2>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Thông tin tài khoản</div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label for="profile-name" class="form-label">Họ và Tên</label>
                        <input type="text" id="profile-name" class="form-control" value="Nguyễn Văn A">
                    </div>
                    <div class="mb-3">
                        <label for="profile-phone" class="form-label">Số điện thoại</label>
                        <input type="text" id="profile-phone" class="form-control" value="0901234567">
                    </div>
                    <div class="mb-3">
                        <label for="profile-address" class="form-label">Địa chỉ</label>
                        <textarea id="profile-address" class="form-control">123 Đường Láng, Đống Đa, Hà Nội</textarea>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="alert('Cập nhật thành công!')">Cập nhật hồ sơ</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card bg-gradient text-white p-4 mb-3 card-rank-gold">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fs-6 opacity-75">Hạng thành viên của bạn</span>
                    <h3 class="fw-bold mb-0">Hạng Vàng (VIP)</h3>
                </div>
                <i class="bi bi-award fs-1"></i>
            </div>
            <div class="mt-3">
                <small class="opacity-75">Còn thiếu 1,200,000đ chi tiêu để lên hạng Kim Cương</small>
                <div class="progress mt-1 progress-sm">
                    <div class="progress-bar bg-white w-progress-demo"></div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm p-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white p-3 rounded-circle me-3">
                    <i class="bi bi-coin fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Số dư Điểm Thưởng (Ví Điểm)</h6>
                    <h2 class="mb-0 fw-bold text-primary">520 Điểm</h2>
                    <small class="text-muted">Ước tính quy đổi: 520,000 VNĐ</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

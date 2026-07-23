<?php include_once __DIR__ . '/../includes/auth.php'; ?>
<?php include_once __DIR__ . '/../includes/helpers.php'; ?>
<?php require_customer(); ?>
<?php
$customer = get_current_customer();

if (!$customer) {
    redirect_to('logout.php');
}

$fullname = e($customer['fullname'] ?? '');
$phone = e($customer['phone'] ?? '');
$address = e($customer['address'] ?? '');
$rankName = e($customer['rank_name'] ?? 'Chưa xếp hạng');
$points = (int) ($customer['points'] ?? 0);
$pointUnitValue = point_value_vnd();
$pointValue = number_format($points * $pointUnitValue, 0, ',', '.');

$spendStmt = db()->prepare(
    "SELECT COALESCE(SUM(total_amount), 0)
     FROM orders
     WHERE customer_id = :customer_id AND status = 'Completed'"
);
$spendStmt->execute(['customer_id' => current_customer_id()]);
$totalSpend = (float) $spendStmt->fetchColumn();

$nextRankStmt = db()->prepare(
    'SELECT rank_name, min_spend
     FROM ranks
     WHERE min_spend > :total_spend
     ORDER BY min_spend ASC
     LIMIT 1'
);
$nextRankStmt->execute(['total_spend' => $totalSpend]);
$nextRank = $nextRankStmt->fetch();

if ($nextRank) {
    $nextRankName = (string) $nextRank['rank_name'];
    $nextRankSpend = (float) $nextRank['min_spend'];
    $remainingSpend = max(0, $nextRankSpend - $totalSpend);
    $progressPercent = min(100, (int) floor(($totalSpend / $nextRankSpend) * 100));
    $rankProgressText = 'Còn thiếu ' . money_vnd($remainingSpend) . ' chi tiêu để lên hạng ' . e($nextRankName);
} else {
    $progressPercent = 100;
    $rankProgressText = 'Bạn đã đạt hạng thành viên cao nhất.';
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-person-check-fill"></i> Quản lý Tài khoản & Điểm thành viên</h2>
</div>

<?php if (($_GET['updated'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật hồ sơ thành công.</div>
<?php elseif (($_GET['password_updated'] ?? '') === '1'): ?>
    <div class="alert alert-success">Đổi mật khẩu thành công.</div>
<?php elseif (($_GET['error'] ?? '') === 'missing'): ?>
    <div class="alert alert-warning">Vui lòng nhập đầy đủ họ tên và số điện thoại.</div>
<?php elseif (($_GET['password_error'] ?? '') === 'missing'): ?>
    <div class="alert alert-warning">Vui lòng nhập đầy đủ thông tin đổi mật khẩu.</div>
<?php elseif (($_GET['password_error'] ?? '') === 'length'): ?>
    <div class="alert alert-warning">Mật khẩu mới phải có ít nhất 6 ký tự.</div>
<?php elseif (($_GET['password_error'] ?? '') === 'confirm'): ?>
    <div class="alert alert-warning">Mật khẩu xác nhận không khớp.</div>
<?php elseif (($_GET['password_error'] ?? '') === 'current'): ?>
    <div class="alert alert-danger">Mật khẩu hiện tại không đúng.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Thông tin tài khoản</div>
            <div class="card-body">
                <form action="../actions/update_profile.php" method="post">
                    <div class="mb-3">
                        <label for="profile-name" class="form-label">Họ và Tên</label>
                        <input type="text" id="profile-name" name="fullname" class="form-control" value="<?= $fullname ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="profile-phone" class="form-label">Số điện thoại</label>
                        <input type="text" id="profile-phone" name="phone" class="form-control" value="<?= $phone ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="profile-address" class="form-label">Địa chỉ</label>
                        <textarea id="profile-address" name="address" class="form-control"><?= $address ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật hồ sơ</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white fw-bold py-3">Đổi mật khẩu</div>
            <div class="card-body">
                <form action="../actions/update_password.php" method="post">
                    <div class="mb-3">
                        <label for="current-password" class="form-label">Mật khẩu hiện tại</label>
                        <div class="input-group">
                            <input type="password" id="current-password" name="current_password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" data-password-toggle="current-password" aria-label="Hiện mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="new-password" class="form-label">Mật khẩu mới</label>
                        <div class="input-group">
                            <input type="password" id="new-password" name="new_password" class="form-control" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary" data-password-toggle="new-password" aria-label="Hiện mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="confirm-password" class="form-label">Xác nhận mật khẩu mới</label>
                        <div class="input-group">
                            <input type="password" id="confirm-password" name="confirm_password" class="form-control" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary" data-password-toggle="confirm-password" aria-label="Hiện mật khẩu">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card bg-gradient text-white p-4 mb-3 card-rank-gold">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fs-6 opacity-75">Hạng thành viên của bạn</span>
                    <h3 class="fw-bold mb-0">Hạng <?= $rankName ?></h3>
                </div>
                <i class="bi bi-award fs-1"></i>
            </div>
            <div class="mt-3">
                <small class="opacity-75"><?= $rankProgressText ?></small>
                <div class="d-flex justify-content-between small opacity-75 mt-2">
                    <span>Đã chi tiêu: <?= money_vnd($totalSpend) ?></span>
                    <span><?= $progressPercent ?>%</span>
                </div>
                <div class="progress mt-1 progress-sm">
                    <div class="progress-bar bg-white" style="width: <?= $progressPercent ?>%;"></div>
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
                    <h2 class="mb-0 fw-bold text-primary"><?= number_format($points, 0, ',', '.') ?> Điểm</h2>
                    <small class="text-muted">Ước tính quy đổi: <?= $pointValue ?> VNĐ</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

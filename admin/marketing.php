<?php
include_once __DIR__ . '/../includes/auth.php';
include_once __DIR__ . '/../includes/helpers.php';
require_admin();

$vouchers = db()->query('SELECT * FROM vouchers ORDER BY expiry_date DESC, id DESC')->fetchAll();
$pointValueVnd = point_value_vnd();
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-admin.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-gift text-danger"></i> Chăm Sóc Khách Hàng & Khuyến Mãi</h2>
</div>

<?php if (($_GET['created'] ?? '') === '1'): ?>
    <div class="alert alert-success">Phát hành voucher thành công.</div>
<?php elseif (($_GET['toggled'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật trạng thái voucher thành công.</div>
<?php elseif (($_GET['voucher_updated'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật voucher thành công.</div>
<?php elseif (($_GET['voucher_deleted'] ?? '') === '1'): ?>
    <div class="alert alert-success">Xóa voucher thành công.</div>
<?php elseif (($_GET['settings'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật mức quy đổi điểm thành công.</div>
<?php elseif (($_GET['error'] ?? '') === 'exists'): ?>
    <div class="alert alert-danger">Mã voucher đã tồn tại.</div>
<?php elseif (($_GET['error'] ?? '') === 'missing'): ?>
    <div class="alert alert-warning">Vui lòng nhập đầy đủ mã, giá trị giảm và ngày hết hạn.</div>
<?php elseif (($_GET['error'] ?? '') === 'point_value'): ?>
    <div class="alert alert-warning">Mức quy đổi điểm phải lớn hơn 0.</div>
<?php elseif (($_GET['error'] ?? '') === 'voucher_value'): ?>
    <div class="alert alert-warning">Giá trị đơn tối thiểu phải lớn hơn hoặc bằng giá trị giảm của voucher.</div>
<?php elseif (($_GET['error'] ?? '') === 'invalid'): ?>
    <div class="alert alert-warning">Voucher không hợp lệ.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Cấu hình Tích điểm & Quy đổi</div>
            <div class="card-body">
                <form action="../actions/update_point_settings.php" method="post">
                    <div class="mb-3">
                        <label for="point-rate" class="form-label">Tỷ lệ tích điểm</label>
                        <div class="input-group">
                            <input type="number" id="point-rate" class="form-control" value="1" readonly>
                            <span class="input-group-text">điểm theo mức quy đổi bên dưới</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="point-value" class="form-label">Giá trị quy đổi điểm</label>
                        <div class="input-group">
                            <span class="input-group-text">1 Điểm =</span>
                            <input type="number" id="point-value" name="point_value_vnd" class="form-control" value="<?= $pointValueVnd ?>" min="1" required>
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu cấu hình</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Tạo Mã giảm giá (Voucher) mới</div>
            <div class="card-body">
                <form class="mb-4" action="../actions/create_voucher.php" method="post">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="voucher-code" class="visually-hidden">Mã voucher</label>
                            <input type="text" id="voucher-code" name="voucher_code" class="form-control" placeholder="Mã voucher (Ví dụ: HELLO2026)" required>
                        </div>
                        <div class="col-md-6">
                            <label for="voucher-discount" class="visually-hidden">Giá trị giảm</label>
                            <input type="number" id="voucher-discount" name="discount_amount" class="form-control" placeholder="Giá trị giảm (đ)" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="voucher-min-order" class="visually-hidden">Đơn tối thiểu</label>
                            <input type="number" id="voucher-min-order" name="min_order_value" class="form-control" placeholder="Đơn tối thiểu (đ)" value="0" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="voucher-expiry" class="visually-hidden">Ngày hết hạn</label>
                            <input type="date" id="voucher-expiry" name="expiry_date" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2"><i class="bi bi-plus-lg"></i> Phát hành Voucher</button>
                </form>

                <h6>Vouchers:</h6>
                <div class="list-group">
                    <?php foreach ($vouchers as $voucher): ?>
                        <?php $isActive = (int) $voucher['status'] === 1 && strtotime($voucher['expiry_date']) >= strtotime(date('Y-m-d')); ?>
                        <div class="list-group-item">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Mã</label>
                                    <input form="voucher-edit-<?= (int) $voucher['id'] ?>" type="text" name="voucher_code" class="form-control form-control-sm" value="<?= e($voucher['voucher_code']) ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Giảm</label>
                                    <input form="voucher-edit-<?= (int) $voucher['id'] ?>" type="number" name="discount_amount" class="form-control form-control-sm" value="<?= (float) $voucher['discount_amount'] ?>" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Đơn tối thiểu</label>
                                    <input form="voucher-edit-<?= (int) $voucher['id'] ?>" type="number" name="min_order_value" class="form-control form-control-sm" value="<?= (float) $voucher['min_order_value'] ?>" min="0">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Hết hạn</label>
                                    <input form="voucher-edit-<?= (int) $voucher['id'] ?>" type="date" name="expiry_date" class="form-control form-control-sm" value="<?= e($voucher['expiry_date']) ?>" required>
                                </div>
                                <div class="col-12 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                    <span class="badge <?= $isActive ? 'bg-success' : 'bg-secondary' ?>"><?= $isActive ? 'Còn hạn' : 'Hết hạn/Khóa' ?></span>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <form id="voucher-edit-<?= (int) $voucher['id'] ?>" action="../actions/update_voucher.php" method="post">
                                            <input type="hidden" name="voucher_id" value="<?= (int) $voucher['id'] ?>">
                                            <button class="btn btn-sm btn-outline-primary">Sửa</button>
                                        </form>
                                        <form action="../actions/toggle_voucher.php" method="post" onsubmit="return confirm('Bạn chắc chắn muốn đổi trạng thái voucher này?');">
                                            <input type="hidden" name="voucher_id" value="<?= (int) $voucher['id'] ?>">
                                            <button class="btn btn-sm <?= (int) $voucher['status'] === 1 ? 'btn-outline-secondary' : 'btn-outline-success' ?>">
                                                <?= (int) $voucher['status'] === 1 ? 'Khóa' : 'Mở' ?>
                                            </button>
                                        </form>
                                        <form action="../actions/delete_voucher.php" method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa voucher này?');">
                                            <input type="hidden" name="voucher_id" value="<?= (int) $voucher['id'] ?>">
                                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-admin.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-gift text-danger"></i> Chăm Sóc Khách Hàng & Khuyến Mãi</h2>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Cấu hình Tích điểm & Quy đổi</div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label for="point-rate" class="form-label">Tỷ lệ tích điểm (%)</label>
                        <div class="input-group">
                            <input type="number" id="point-rate" class="form-control" value="1">
                            <span class="input-group-text">% trên tổng giá trị đơn hàng</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="point-value" class="form-label">Giá trị quy đổi điểm</label>
                        <div class="input-group">
                            <span class="input-group-text">1 Điểm =</span>
                            <input type="number" id="point-value" class="form-control" value="1000">
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="alert('Đã lưu cấu hình giả lập!')">Lưu cấu hình</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Tạo Mã giảm giá (Voucher) mới</div>
            <div class="card-body">
                <form class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="voucher-code" class="visually-hidden">Mã voucher</label>
                            <input type="text" id="voucher-code" class="form-control" placeholder="Mã voucher (Ví dụ: HELLO2026)">
                        </div>
                        <div class="col-md-6">
                            <label for="voucher-discount" class="visually-hidden">Giá trị giảm</label>
                            <input type="number" id="voucher-discount" class="form-control" placeholder="Giá trị giảm (đ)">
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary mt-2" onclick="alert('Thêm voucher thành công!')"><i class="bi bi-plus-lg"></i> Phát hành Voucher</button>
                </form>

                <h6>Vouchers:</h6>
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>VIPMEMBER10</strong> <span class="text-muted">(Giảm 100,000đ)</span>
                        </div>
                        <span class="badge bg-success">Còn hạn</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

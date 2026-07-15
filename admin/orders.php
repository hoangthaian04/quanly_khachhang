<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-admin.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-receipt"></i> Quản lý Đơn hàng </h2>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã Đơn</th>
                    <th>Tên Khách Hàng</th>
                    <th>Ngày đặt</th>
                    <th>Trị giá</th>
                    <th>Trạng thái giao dịch</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#ORD1024</strong></td>
                    <td>Nguyễn Văn A</td>
                    <td>12/07/2026</td>
                    <td class="fw-bold">1,200,000đ</td>
                    <td>
                        <label for="order-status-1024" class="visually-hidden">Cập nhật trạng thái đơn hàng</label>
                        
                        <select id="order-status-1024" class="form-select">
                            <option selected>Chờ xử lý (Pending)</option>
                            <option>Đang giao (Shipping)</option>
                            <option>Đã giao (Completed)</option>
                            <option>Đã hủy (Cancelled)</option>
                        </select>
                    </td>
                    <td><button class="btn btn-sm btn-primary">Lưu trạng thái</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

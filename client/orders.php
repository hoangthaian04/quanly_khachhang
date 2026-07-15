<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-bag"></i> Đơn hàng của tôi</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Trị giá</th>
                        <th>Trạng thái đơn</th>
                        <th>Vận chuyển</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#ORD1024</strong></td>
                        <td>12/07/2026</td>
                        <td class="fw-bold text-success">1,200,000đ</td>
                        <td><span class="badge bg-warning text-dark">Đang giao (Shipping)</span></td>
                        <td><span class="text-muted"><i class="bi bi-truck me-1"></i> Đối tác: SPX Express (Mã: SPX999)</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

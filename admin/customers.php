<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-admin.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-people"></i> Hồ sơ Khách hàng </h2>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="search-customer" class="form-label fw-semibold small text-muted">Tìm kiếm</label>
                <input type="text" id="search-customer" class="form-control" placeholder="Tìm theo Tên, SĐT...">
            </div>
            <div class="col-md-3">
                <label for="filter-spend" class="form-label fw-semibold small text-muted">Tổng chi tiêu</label>
                <select id="filter-spend" class="form-select">
                    <option>Phân loại theo Tổng chi tiêu</option>
                    <option>Chi tiêu trên 10 Triệu</option>
                    <option>Chi tiêu dưới 10 Triệu</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filter-loyalty" class="form-label fw-semibold small text-muted">Thời gian gắn bó</label>
                <select id="filter-loyalty" class="form-select">
                    <option>Phân loại theo Gắn bó</option>
                    <option>Thành viên > 1 năm</option>
                    <option>Thành viên mới (< 3 tháng)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Lọc dữ liệu</button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tên & Liên hệ</th>
                        <th>Hạng</th>
                        <th>Sản phẩm mua nhiều nhất</th>
                        <th>Hành vi mua sắm</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="fw-bold">Nguyễn Văn A</div>
                            <small class="text-muted">0901234567 | vana@email.com</small>
                        </td>
                        <td><span class="badge badge-diamond">Kim Cương</span></td>
                        <td><span class="badge bg-light text-dark">Giày Sneaker X (5 chiếc)</span></td>
                        <td>
                            <div>Tổng chi: <strong class="text-success">45,300,000đ</strong></div>
                            <small class="text-muted">Gia nhập: 12 tháng trước</small>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailA"><i class="bi bi-eye"></i> Xem Lịch sử</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="detailA" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Lịch sử giao dịch & hành vi - Nguyễn Văn A</h5>
        <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#detailA"></button>
      </div>
      <div class="modal-body">
         <p><strong>Sản phẩm đã mua:</strong> Giày Sneaker X (x5), Áo thun Basic (x3), Kính mát (x1)</p>
         <hr>
         <h6>Lịch sử đơn hàng tĩnh:</h6>
         <table class="table table-sm">
             <thead>
                 <tr>
                     <th>Mã Đơn</th>
                     <th>Ngày đặt</th>
                     <th>Tổng tiền</th>
                     <th>Trạng thái</th>
                 </tr>
             </thead>
             <tbody>
                 <tr>
                     <td>#ORD1024</td>
                     <td>12/07/2026</td>
                     <td>1,200,000đ</td>
                     <td><span class="badge bg-success">Đã hoàn thành</span></td>
                 </tr>
             </tbody>
         </table>
      </div>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>

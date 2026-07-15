<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-admin.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-graph-up text-primary"></i> Hệ thống Báo cáo Thống kê</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-white shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-semibold">Khách đăng ký mới (Tháng này)</h6>
                    <h3 class="mb-0 fw-bold text-primary">+240</h3>
                </div>
                <i class="bi bi-person-plus fs-1 text-secondary opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-white shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-semibold">Doanh số tích lũy</h6>
                    <h3 class="mb-0 fw-bold text-dark">184,000,000đ</h3>
                </div>
                <i class="bi bi-cash-coin fs-1 text-secondary opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3"><i class="bi bi-trophy text-warning"></i> Top 5 Khách hàng VIP chi tiêu nhiều nhất</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Họ Tên</th>
                            <th>Hạng</th>
                            <th>Tổng Chi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Nguyễn Văn A</td>
                            <td><span class="badge badge-diamond">Kim Cương</span></td>
                            <td class="fw-bold">45,300,000đ</td>
                        </tr>
                        <tr>
                            <td>Trần Thị B</td>
                            <td><span class="badge badge-gold">Hạng Vàng</span></td>
                            <td class="fw-bold">28,900,000đ</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3"><i class="bi bi-calendar-event"></i> Thống kê Đăng ký theo thời gian</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Tháng 07/2026</span>
                        <span class="badge bg-primary rounded-pill">120 khách</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Tháng 06/2026</span>
                        <span class="badge bg-light text-secondary rounded-pill">95 khách</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

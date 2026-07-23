<?php
include_once __DIR__ . '/../includes/auth.php';
include_once __DIR__ . '/../includes/helpers.php';
require_admin();

$newCustomers = (int) db()->query(
    "SELECT COUNT(*) FROM customers
     WHERE role = 'customer' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())"
)->fetchColumn();

$totalRevenue = (float) db()->query(
    "SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'Completed'"
)->fetchColumn();

$topCustomers = db()->query(
    "SELECT c.fullname, r.rank_name, COALESCE(SUM(o.total_amount), 0) AS total_spent
     FROM customers c
     LEFT JOIN ranks r ON r.id = c.rank_id
     LEFT JOIN orders o ON o.customer_id = c.id AND o.status = 'Completed'
     WHERE c.role = 'customer'
     GROUP BY c.id, c.fullname, r.rank_name
     ORDER BY total_spent DESC
     LIMIT 5"
)->fetchAll();

$registrations = db()->query(
     "SELECT DATE_FORMAT(created_at, '%m/%Y') AS month_label, COUNT(*) AS total
     FROM customers
     WHERE role = 'customer'
     GROUP BY YEAR(created_at), MONTH(created_at), month_label
     ORDER BY YEAR(created_at) DESC, MONTH(created_at) DESC
     LIMIT 6"
)->fetchAll();
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-admin.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-graph-up text-primary"></i> Hệ thống Báo cáo Thống kê</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-white shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-semibold">Khách đăng ký mới (Tháng này)</h6>
                    <h3 class="mb-0 fw-bold text-primary">+<?= $newCustomers ?></h3>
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
                    <h3 class="mb-0 fw-bold text-dark"><?= money_vnd($totalRevenue) ?></h3>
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
                        <?php foreach ($topCustomers as $customer): ?>
                            <tr>
                                <td><?= e($customer['fullname']) ?></td>
                                <td><span class="badge <?= rank_badge_class($customer['rank_name']) ?>"><?= e($customer['rank_name']) ?></span></td>
                                <td class="fw-bold"><?= money_vnd($customer['total_spent']) ?></td>
                            </tr>
                        <?php endforeach; ?>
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
                    <?php foreach ($registrations as $row): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Tháng <?= e($row['month_label']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= (int) $row['total'] ?> khách</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

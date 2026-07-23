<?php
include_once __DIR__ . '/../includes/auth.php';
include_once __DIR__ . '/../includes/helpers.php';
require_admin();

$search = trim($_GET['q'] ?? '');
$spend = $_GET['spend'] ?? '';
$loyalty = $_GET['loyalty'] ?? '';

$conditions = ["c.role = 'customer'"];
$params = [];

if ($search !== '') {
    $conditions[] = '(c.fullname LIKE :search_name OR c.phone LIKE :search_phone OR c.email LIKE :search_email)';
    $params['search_name'] = '%' . $search . '%';
    $params['search_phone'] = '%' . $search . '%';
    $params['search_email'] = '%' . $search . '%';
}

if ($loyalty === 'over_1_year') {
    $conditions[] = 'c.created_at <= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)';
} elseif ($loyalty === 'new_3_months') {
    $conditions[] = 'c.created_at >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)';
}

$having = '';
if ($spend === 'over_10m') {
    $having = 'HAVING total_spent >= 10000000';
} elseif ($spend === 'under_10m') {
    $having = 'HAVING total_spent < 10000000';
}

$whereSql = 'WHERE ' . implode(' AND ', $conditions);
$sql = "
    SELECT c.*, r.rank_name, COALESCE(SUM(CASE WHEN o.status = 'Completed' THEN o.total_amount ELSE 0 END), 0) AS total_spent
    FROM customers c
    LEFT JOIN ranks r ON r.id = c.rank_id
    LEFT JOIN orders o ON o.customer_id = c.id
    {$whereSql}
    GROUP BY c.id, r.rank_name
    {$having}
    ORDER BY total_spent DESC, c.created_at DESC
";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

function customer_top_product(int $customerId): ?array
{
    $stmt = db()->prepare(
        'SELECT p.product_name, SUM(od.quantity) AS total_quantity
         FROM orders o
         JOIN order_details od ON od.order_id = o.id
         JOIN products p ON p.id = od.product_id
         WHERE o.customer_id = :customer_id
         GROUP BY p.id, p.product_name
         ORDER BY total_quantity DESC
         LIMIT 1'
    );
    $stmt->execute(['customer_id' => $customerId]);
    $row = $stmt->fetch();

    return $row ?: null;
}

function customer_orders(int $customerId): array
{
    $stmt = db()->prepare(
        'SELECT id, order_date, total_amount, status
         FROM orders
         WHERE customer_id = :customer_id
         ORDER BY order_date DESC'
    );
    $stmt->execute(['customer_id' => $customerId]);

    return $stmt->fetchAll();
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-admin.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-people"></i> Hồ sơ Khách hàng</h2>
</div>

<?php if (($_GET['status_updated'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật trạng thái tài khoản khách hàng thành công.</div>
<?php elseif (($_GET['error'] ?? '') === 'invalid_customer'): ?>
    <div class="alert alert-warning">Khách hàng không hợp lệ.</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label for="search-customer" class="form-label fw-semibold small text-muted">Tìm kiếm</label>
                <input type="text" id="search-customer" name="q" class="form-control" value="<?= e($search) ?>" placeholder="Tìm theo Tên, SĐT, Email...">
            </div>
            <div class="col-md-3">
                <label for="filter-spend" class="form-label fw-semibold small text-muted">Tổng chi tiêu</label>
                <select id="filter-spend" name="spend" class="form-select">
                    <option value="">Phân loại theo Tổng chi tiêu</option>
                    <option value="over_10m" <?= $spend === 'over_10m' ? 'selected' : '' ?>>Chi tiêu trên 10 Triệu</option>
                    <option value="under_10m" <?= $spend === 'under_10m' ? 'selected' : '' ?>>Chi tiêu dưới 10 Triệu</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filter-loyalty" class="form-label fw-semibold small text-muted">Thời gian gắn bó</label>
                <select id="filter-loyalty" name="loyalty" class="form-select">
                    <option value="">Phân loại theo Gắn bó</option>
                    <option value="over_1_year" <?= $loyalty === 'over_1_year' ? 'selected' : '' ?>>Thành viên > 1 năm</option>
                    <option value="new_3_months" <?= $loyalty === 'new_3_months' ? 'selected' : '' ?>>Thành viên mới (&lt; 3 tháng)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Lọc dữ liệu</button>
            </div>
        </form>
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
                        <th>Trạng thái</th>
                        <th>Sản phẩm mua nhiều nhất</th>
                        <th>Hành vi mua sắm</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <?php
                        $customerId = (int) $customer['id'];
                        $topProduct = customer_top_product($customerId);
                        $joinedMonths = max(0, (int) floor((time() - strtotime($customer['created_at'])) / 2629800));
                        $isActive = (int) $customer['status'] === 1;
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($customer['fullname']) ?></div>
                                <small class="text-muted"><?= e($customer['phone']) ?> | <?= e($customer['email']) ?></small>
                            </td>
                            <td><span class="badge <?= rank_badge_class($customer['rank_name']) ?>"><?= e($customer['rank_name']) ?></span></td>
                            <td>
                                <span class="badge <?= $isActive ? 'bg-success' : 'bg-secondary' ?>"><?= $isActive ? 'Hoạt động' : 'Đã khóa' ?></span>
                            </td>
                            <td>
                                <?php if ($topProduct): ?>
                                    <span class="badge bg-light text-dark"><?= e($topProduct['product_name']) ?> (<?= (int) $topProduct['total_quantity'] ?> chiếc)</span>
                                <?php else: ?>
                                    <span class="text-muted">Chưa có dữ liệu</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div>Tổng chi: <strong class="text-success"><?= money_vnd($customer['total_spent']) ?></strong></div>
                                <small class="text-muted">Gia nhập: <?= $joinedMonths ?> tháng trước</small>
                            </td>
                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detail<?= $customerId ?>"><i class="bi bi-eye"></i> Xem Lịch sử</button>
                                    <form action="../actions/toggle_customer_status.php" method="post">
                                        <input type="hidden" name="customer_id" value="<?= $customerId ?>">
                                        <button class="btn btn-sm <?= $isActive ? 'btn-outline-secondary' : 'btn-outline-success' ?>">
                                            <?= $isActive ? 'Khóa' : 'Mở khóa' ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($customers as $customer): ?>
    <?php
    $customerId = (int) $customer['id'];
    $orders = customer_orders($customerId);
    ?>
    <div class="modal fade" id="detail<?= $customerId ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lịch sử giao dịch & hành vi - <?= e($customer['fullname']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Lịch sử đơn hàng:</h6>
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
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#ORD<?= (int) $order['id'] ?></td>
                                    <td><?= date_vi($order['order_date']) ?></td>
                                    <td><?= money_vnd($order['total_amount']) ?></td>
                                    <td><span class="badge <?= order_status_badge($order['status']) ?>"><?= order_status_label($order['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

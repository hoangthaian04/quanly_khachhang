<?php
include_once __DIR__ . '/../includes/auth.php';
include_once __DIR__ . '/../includes/helpers.php';
require_admin();

$orders = db()->query(
    'SELECT o.*, c.fullname
     FROM orders o
     LEFT JOIN customers c ON c.id = o.customer_id
     ORDER BY o.order_date DESC'
)->fetchAll();

$statuses = ['Pending', 'Shipping', 'Completed', 'Cancelled'];
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-admin.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-receipt"></i> Quản lý Đơn hàng</h2>
</div>

<?php if (($_GET['updated'] ?? '') === '1'): ?>
    <div class="alert alert-success">Cập nhật trạng thái đơn hàng thành công.</div>
<?php elseif (($_GET['error'] ?? '') === 'invalid'): ?>
    <div class="alert alert-warning">Trạng thái đơn hàng không hợp lệ.</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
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
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#ORD<?= (int) $order['id'] ?></strong></td>
                            <td><?= e($order['fullname'] ?? 'Khách đã xóa') ?></td>
                            <td><?= date_vi($order['order_date']) ?></td>
                            <td class="fw-bold"><?= money_vnd($order['total_amount']) ?></td>
                            <td>
                                <form id="order-form-<?= (int) $order['id'] ?>" action="../actions/update_order_status.php" method="post">
                                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                    <label for="order-status-<?= (int) $order['id'] ?>" class="visually-hidden">Cập nhật trạng thái đơn hàng</label>
                                    <select id="order-status-<?= (int) $order['id'] ?>" name="status" class="form-select">
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                <?= order_status_label($status) ?> (<?= $status ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" form="order-form-<?= (int) $order['id'] ?>">Lưu trạng thái</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

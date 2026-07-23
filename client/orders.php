<?php include_once __DIR__ . '/../includes/auth.php'; ?>
<?php include_once __DIR__ . '/../includes/helpers.php'; ?>
<?php require_customer(); ?>
<?php
$stmt = db()->prepare(
    'SELECT *
     FROM orders
     WHERE customer_id = :customer_id
     ORDER BY order_date DESC'
);
$stmt->execute(['customer_id' => current_customer_id()]);
$orders = $stmt->fetchAll();
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-bag"></i> Đơn hàng của tôi</h2>
</div>

<?php if (($_GET['created'] ?? '') === '1'): ?>
    <div class="alert alert-success">Đã tạo đơn hàng mới từ wishlist.</div>
<?php endif; ?>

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
                    <?php if (!$orders): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Bạn chưa có đơn hàng nào.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#ORD<?= (int) $order['id'] ?></strong></td>
                            <td><?= date_vi($order['order_date']) ?></td>
                            <td class="fw-bold text-success"><?= money_vnd($order['total_amount']) ?></td>
                            <td><span class="badge <?= order_status_badge($order['status']) ?>"><?= order_status_label($order['status']) ?> (<?= e($order['status']) ?>)</span></td>
                            <td><span class="text-muted"><i class="bi bi-truck me-1"></i> Giao đến: <?= e($order['shipping_address']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

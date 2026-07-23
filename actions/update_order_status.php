<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/orders.php');
}

$orderId = (int) ($_POST['order_id'] ?? 0);
$status = (string) ($_POST['status'] ?? '');
$allowedStatuses = ['Pending', 'Shipping', 'Completed', 'Cancelled'];

if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
    redirect_to('../admin/orders.php?error=invalid');
}

db()->beginTransaction();

try {
    $stmt = db()->prepare('SELECT customer_id, status, points_earned FROM orders WHERE id = :id FOR UPDATE');
    $stmt->execute(['id' => $orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        db()->rollBack();
        redirect_to('../admin/orders.php?error=invalid');
    }

    $previousStatus = (string) $order['status'];
    $customerId = (int) $order['customer_id'];
    $pointsEarned = (int) $order['points_earned'];

    $updateStmt = db()->prepare('UPDATE orders SET status = :status WHERE id = :id');
    $updateStmt->execute([
        'status' => $status,
        'id' => $orderId,
    ]);

    if ($customerId > 0 && $previousStatus !== $status) {
        if ($previousStatus !== 'Completed' && $status === 'Completed') {
            $pointsStmt = db()->prepare('UPDATE customers SET points = points + :points WHERE id = :customer_id');
            $pointsStmt->execute([
                'points' => $pointsEarned,
                'customer_id' => $customerId,
            ]);
        } elseif ($previousStatus === 'Completed' && $status !== 'Completed') {
            $pointsStmt = db()->prepare('UPDATE customers SET points = GREATEST(points - :points, 0) WHERE id = :customer_id');
            $pointsStmt->execute([
                'points' => $pointsEarned,
                'customer_id' => $customerId,
            ]);
        }

        update_customer_rank($customerId);
    }

    db()->commit();
    redirect_to('../admin/orders.php?updated=1');
} catch (Throwable $exception) {
    db()->rollBack();
    throw $exception;
}

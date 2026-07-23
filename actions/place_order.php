<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/wishlist.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    redirect_to('../client/wishlist.php?error=invalid');
}

$productStmt = db()->prepare('SELECT id, price FROM products WHERE id = :id LIMIT 1');
$productStmt->execute(['id' => $productId]);
$product = $productStmt->fetch();

if (!$product) {
    redirect_to('../client/wishlist.php?error=invalid');
}

$customer = get_current_customer();
$shippingAddress = trim((string) ($customer['address'] ?? ''));

if ($shippingAddress === '') {
    $shippingAddress = 'Chưa cập nhật địa chỉ giao hàng';
}

$totalAmount = (float) $product['price'];
$pointsEarned = (int) floor($totalAmount / point_value_vnd());

db()->beginTransaction();

try {
    $orderStmt = db()->prepare(
        'INSERT INTO orders (customer_id, total_amount, points_earned, status, shipping_address)
         VALUES (:customer_id, :total_amount, :points_earned, :status, :shipping_address)'
    );
    $orderStmt->execute([
        'customer_id' => current_customer_id(),
        'total_amount' => $totalAmount,
        'points_earned' => $pointsEarned,
        'status' => 'Pending',
        'shipping_address' => $shippingAddress,
    ]);

    $orderId = (int) db()->lastInsertId();

    $detailStmt = db()->prepare(
        'INSERT INTO order_details (order_id, product_id, quantity, price)
         VALUES (:order_id, :product_id, 1, :price)'
    );
    $detailStmt->execute([
        'order_id' => $orderId,
        'product_id' => $productId,
        'price' => $totalAmount,
    ]);

    db()->commit();
    redirect_to('../client/orders.php?created=1');
} catch (Throwable $exception) {
    db()->rollBack();
    throw $exception;
}

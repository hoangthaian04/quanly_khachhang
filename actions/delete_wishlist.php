<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/wishlist.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    redirect_to('../client/wishlist.php?error=invalid');
}

$stmt = db()->prepare('DELETE FROM wishlists WHERE customer_id = :customer_id AND product_id = :product_id');
$stmt->execute([
    'customer_id' => current_customer_id(),
    'product_id' => $productId,
]);

redirect_to('../client/wishlist.php?deleted=1');

<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/customers.php');
}

$customerId = (int) ($_POST['customer_id'] ?? 0);

if ($customerId <= 0) {
    redirect_to('../admin/customers.php?error=invalid_customer');
}

$stmt = db()->prepare("UPDATE customers SET status = IF(status = 1, 0, 1) WHERE id = :id AND role = 'customer'");
$stmt->execute(['id' => $customerId]);

redirect_to('../admin/customers.php?status_updated=1');

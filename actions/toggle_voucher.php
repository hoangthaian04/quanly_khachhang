<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/marketing.php');
}

$voucherId = (int) ($_POST['voucher_id'] ?? 0);

if ($voucherId <= 0) {
    redirect_to('../admin/marketing.php?error=invalid');
}

$stmt = db()->prepare('UPDATE vouchers SET status = IF(status = 1, 0, 1) WHERE id = :id');
$stmt->execute(['id' => $voucherId]);

redirect_to('../admin/marketing.php?toggled=1');

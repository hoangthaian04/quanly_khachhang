<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/marketing.php');
}

$code = strtoupper(trim($_POST['voucher_code'] ?? ''));
$discountAmount = (float) ($_POST['discount_amount'] ?? 0);
$minOrderValue = (float) ($_POST['min_order_value'] ?? 0);
$expiryDate = trim($_POST['expiry_date'] ?? '');

if ($code === '' || $discountAmount <= 0 || $minOrderValue < 0 || $expiryDate === '') {
    redirect_to('../admin/marketing.php?error=missing');
}

if ($minOrderValue < $discountAmount) {
    redirect_to('../admin/marketing.php?error=voucher_value');
}

try {
    $stmt = db()->prepare(
        'INSERT INTO vouchers (voucher_code, discount_amount, min_order_value, expiry_date, status)
         VALUES (:voucher_code, :discount_amount, :min_order_value, :expiry_date, 1)'
    );
    $stmt->execute([
        'voucher_code' => $code,
        'discount_amount' => $discountAmount,
        'min_order_value' => $minOrderValue,
        'expiry_date' => $expiryDate,
    ]);

    redirect_to('../admin/marketing.php?created=1');
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        redirect_to('../admin/marketing.php?error=exists');
    }

    throw $exception;
}

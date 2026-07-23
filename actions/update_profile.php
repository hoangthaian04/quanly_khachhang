<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/profile.php');
}

$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($fullname === '' || $phone === '') {
    redirect_to('../client/profile.php?error=missing');
}

$stmt = db()->prepare(
    'UPDATE customers
     SET fullname = :fullname, phone = :phone, address = :address
     WHERE id = :id'
);
$stmt->execute([
    'fullname' => $fullname,
    'phone' => $phone,
    'address' => $address,
    'id' => current_customer_id(),
]);

redirect_to('../client/profile.php?updated=1');

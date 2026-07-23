<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/profile.php');
}

$currentPassword = (string) ($_POST['current_password'] ?? '');
$newPassword = (string) ($_POST['new_password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    redirect_to('../client/profile.php?password_error=missing');
}

if (strlen($newPassword) < 6) {
    redirect_to('../client/profile.php?password_error=length');
}

if ($newPassword !== $confirmPassword) {
    redirect_to('../client/profile.php?password_error=confirm');
}

$stmt = db()->prepare('SELECT password FROM customers WHERE id = :id AND role = :role LIMIT 1');
$stmt->execute([
    'id' => current_customer_id(),
    'role' => 'customer',
]);
$hash = $stmt->fetchColumn();

if (!$hash || !password_verify($currentPassword, (string) $hash)) {
    redirect_to('../client/profile.php?password_error=current');
}

$updateStmt = db()->prepare('UPDATE customers SET password = :password WHERE id = :id');
$updateStmt->execute([
    'password' => password_hash($newPassword, PASSWORD_BCRYPT),
    'id' => current_customer_id(),
]);

redirect_to('../client/profile.php?password_updated=1');

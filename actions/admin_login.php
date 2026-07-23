<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/login.php');
}

$email = trim($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    redirect_to('../admin/login.php?error=missing');
}

$stmt = db()->prepare(
    "SELECT id, password, status
     FROM customers
     WHERE email = :email AND role = 'admin'
     LIMIT 1"
);
$stmt->execute(['email' => $email]);
$admin = $stmt->fetch();

if (!$admin || (int) $admin['status'] !== 1 || !password_verify($password, $admin['password'])) {
    redirect_to('../admin/login.php?error=invalid');
}

session_regenerate_id(true);
$_SESSION['admin_id'] = (int) $admin['id'];

redirect_to('../admin/index.php');

<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/login.php');
}

$email = trim($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    redirect_to('../client/login.php?error=missing');
}

$stmt = db()->prepare("SELECT id, password, status FROM customers WHERE email = :email AND role = 'customer' LIMIT 1");
$stmt->execute(['email' => $email]);
$customer = $stmt->fetch();

if (!$customer || (int) $customer['status'] !== 1 || !password_verify($password, $customer['password'])) {
    redirect_to('../client/login.php?error=invalid');
}

session_regenerate_id(true);
$_SESSION['customer_id'] = (int) $customer['id'];

redirect_to('../client/profile.php');

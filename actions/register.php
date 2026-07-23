<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../client/register.php');
}

$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if ($fullname === '' || $phone === '' || $email === '' || $password === '') {
    redirect_to('../client/register.php?error=missing');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_to('../client/register.php?error=email');
}

if ($password !== $confirmPassword) {
    redirect_to('../client/register.php?error=password');
}

ensure_default_ranks();

$rankId = (int) db()->query('SELECT id FROM ranks ORDER BY min_spend ASC LIMIT 1')->fetchColumn();
$passwordHash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = db()->prepare(
        'INSERT INTO customers (fullname, email, password, phone, rank_id)
         VALUES (:fullname, :email, :password, :phone, :rank_id)'
    );
    $stmt->execute([
        'fullname' => $fullname,
        'email' => $email,
        'password' => $passwordHash,
        'phone' => $phone,
        'rank_id' => $rankId,
    ]);

    $_SESSION['customer_id'] = (int) db()->lastInsertId();
    redirect_to('../client/profile.php');
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        redirect_to('../client/register.php?error=exists');
    }

    throw $exception;
}

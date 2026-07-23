<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli') {
    $sessionPath = __DIR__ . '/../storage/sessions';

    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0777, true);
    }

    session_save_path($sessionPath);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function redirect_to(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function current_customer_id(): ?int
{
    return isset($_SESSION['customer_id']) ? (int) $_SESSION['customer_id'] : null;
}

function current_admin_id(): ?int
{
    return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
}

function require_customer(): void
{
    $customerId = current_customer_id();

    if ($customerId === null) {
        redirect_to('../client/login.php');
    }

    $stmt = db()->prepare("SELECT COUNT(*) FROM customers WHERE id = :id AND role = 'customer' AND status = 1");
    $stmt->execute(['id' => $customerId]);

    if ((int) $stmt->fetchColumn() === 0) {
        unset($_SESSION['customer_id']);
        redirect_to('../client/login.php?error=locked');
    }
}

function require_admin(): void
{
    if (current_admin_id() === null) {
        redirect_to('../admin/login.php');
    }
}

function get_current_customer(): ?array
{
    $customerId = current_customer_id();

    if ($customerId === null) {
        return null;
    }

    $stmt = db()->prepare(
        "SELECT c.*, r.rank_name, r.min_spend, r.discount_percent
         FROM customers c
         LEFT JOIN ranks r ON r.id = c.rank_id
         WHERE c.id = :id AND c.role = 'customer' AND c.status = 1
         LIMIT 1"
    );
    $stmt->execute(['id' => $customerId]);
    $customer = $stmt->fetch();

    return $customer ?: null;
}

function update_customer_rank(int $customerId): void
{
    $stmt = db()->prepare(
        "SELECT COALESCE(SUM(total_amount), 0)
         FROM orders
         WHERE customer_id = :customer_id AND status = 'Completed'"
    );
    $stmt->execute(['customer_id' => $customerId]);
    $totalSpend = (float) $stmt->fetchColumn();

    $rankStmt = db()->prepare(
        'SELECT id
         FROM ranks
         WHERE min_spend <= :total_spend
         ORDER BY min_spend DESC
         LIMIT 1'
    );
    $rankStmt->execute(['total_spend' => $totalSpend]);
    $rankId = (int) $rankStmt->fetchColumn();

    if ($rankId > 0) {
        $updateStmt = db()->prepare('UPDATE customers SET rank_id = :rank_id WHERE id = :customer_id');
        $updateStmt->execute([
            'rank_id' => $rankId,
            'customer_id' => $customerId,
        ]);
    }
}

function ensure_default_ranks(): void
{
    $count = (int) db()->query('SELECT COUNT(*) FROM ranks')->fetchColumn();

    if ($count > 0) {
        return;
    }

    $stmt = db()->prepare(
        'INSERT INTO ranks (rank_name, min_spend, discount_percent)
         VALUES
         (:bronze, 0, 0),
         (:silver, 5000000, 3),
         (:gold, 15000000, 5),
         (:diamond, 30000000, 10)'
    );
    $stmt->execute([
        'bronze' => 'Đồng',
        'silver' => 'Bạc',
        'gold' => 'Vàng',
        'diamond' => 'Kim Cương',
    ]);
}

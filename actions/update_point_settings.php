<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('../admin/marketing.php');
}

$pointValue = (int) ($_POST['point_value_vnd'] ?? 0);

if ($pointValue <= 0) {
    redirect_to('../admin/marketing.php?error=point_value');
}

$stmt = db()->prepare(
    'INSERT INTO settings (setting_key, setting_value)
     VALUES (:setting_key, :setting_value)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
);
$stmt->execute([
    'setting_key' => 'point_value_vnd',
    'setting_value' => (string) $pointValue,
]);

db()->exec('UPDATE orders SET points_earned = FLOOR(total_amount / ' . $pointValue . ')');

db()->exec("UPDATE customers SET points = 0 WHERE role = 'customer'");
db()->exec(
    "UPDATE customers c
     JOIN (
         SELECT customer_id, COALESCE(SUM(points_earned), 0) AS total_points
         FROM orders
         WHERE status = 'Completed' AND customer_id IS NOT NULL
         GROUP BY customer_id
     ) earned ON earned.customer_id = c.id
     SET c.points = earned.total_points
     WHERE c.role = 'customer'"
);

redirect_to('../admin/marketing.php?settings=1');

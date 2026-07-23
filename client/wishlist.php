<?php include_once __DIR__ . '/../includes/auth.php'; ?>
<?php include_once __DIR__ . '/../includes/helpers.php'; ?>
<?php require_customer(); ?>
<?php
$stmt = db()->prepare(
    'SELECT p.*, w.created_at
     FROM wishlists w
     JOIN products p ON p.id = w.product_id
     WHERE w.customer_id = :customer_id
     ORDER BY w.created_at DESC'
);
$stmt->execute(['customer_id' => current_customer_id()]);
$products = $stmt->fetchAll();
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-heart-fill text-danger"></i> Danh sách sản phẩm yêu thích</h2>
</div>

<?php if (($_GET['deleted'] ?? '') === '1'): ?>
    <div class="alert alert-success">Đã xóa sản phẩm khỏi wishlist.</div>
<?php elseif (($_GET['error'] ?? '') === 'invalid'): ?>
    <div class="alert alert-warning">Sản phẩm không hợp lệ.</div>
<?php endif; ?>

<?php if (!$products): ?>
    <div class="card shadow-sm">
        <div class="card-body text-center text-muted py-4">Bạn chưa có sản phẩm yêu thích nào.</div>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card shadow-sm h-100">
                    <img src="<?= e($product['image_url']) ?>" class="card-img-top product-card-img" alt="<?= e($product['product_name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= e($product['product_name']) ?></h5>
                        <p class="card-text text-danger fw-bold fs-5"><?= money_vnd($product['price']) ?></p>
                        <div class="d-flex justify-content-between gap-2 flex-wrap">
                            <form action="../actions/place_order.php" method="post">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button class="btn btn-primary btn-sm"><i class="bi bi-cart-plus"></i> Đặt hàng ngay</button>
                            </form>
                            <form action="../actions/delete_wishlist.php" method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này khỏi wishlist?');">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Xóa</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

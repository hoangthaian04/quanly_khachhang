<?php include_once '../includes/header.php'; ?>
<?php include_once '../includes/sidebar-client.php'; ?>

<div class="pb-2 mb-3 border-bottom">
    <h2><i class="bi bi-heart-fill text-danger"></i> Danh sách sản phẩm yêu thích </h2>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
        <div class="card shadow-sm h-100">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&q=80" class="card-img-top product-card-img" alt="Sneaker">
            <div class="card-body">
                <h5 class="card-title">Giày Sneaker X Đỏ</h5>
                <p class="card-text text-danger fw-bold fs-5">1,200,000đ</p>
                <div class="d-flex justify-content-between gap-2 flex-wrap">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-cart-plus"></i> Đặt hàng ngay</button>
                    <button class="btn btn-outline-danger btn-sm" onclick="alert('Đã xóa khỏi wishlist tĩnh!')"><i class="bi bi-trash"></i> Xóa</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

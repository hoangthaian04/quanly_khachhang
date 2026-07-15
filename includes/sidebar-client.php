<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-3 col-lg-2 px-0 sidebar d-flex flex-column p-3 text-white bg-dark">
    <a href="profile.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-person-workspace fs-4 me-2 text-success"></i>
        <span class="fs-5 fw-bold">Client Portal</span>
    </a>
    <hr class="border-secondary">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="profile.php" class="nav-link <?= $current_page == 'profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person-bounding-box me-2"></i> Tài khoản & Ví Điểm
            </a>
        </li>
        <li>
            <a href="orders.php" class="nav-link <?= $current_page == 'orders.php' ? 'active' : '' ?>">
                <i class="bi bi-bag-check me-2"></i> Theo dõi Đơn hàng
            </a>
        </li>
        <li>
            <a href="wishlist.php" class="nav-link <?= $current_page == 'wishlist.php' ? 'active' : '' ?>">
                <i class="bi bi-heart me-2"></i> Sản phẩm Yêu thích
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="dropdown">
        <a href="../admin/index.php" class="btn btn-outline-info btn-sm w-100">
            <i class="bi bi-shield-lock me-1"></i> Sang Admin Portal
        </a>
    </div>
</div>
<div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">

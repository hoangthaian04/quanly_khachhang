<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-3 col-lg-2 px-0 sidebar d-flex flex-column p-3 text-white">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-shield-lock-fill fs-4 me-2 text-primary"></i>
        <span class="fs-5 fw-bold">Admin Portal</span>
    </a>
    <hr class="border-secondary">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Thống kê Dashboard
            </a>
        </li>
        <li>
            <a href="customers.php" class="nav-link <?= $current_page == 'customers.php' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Hồ sơ Khách hàng
            </a>
        </li>
        <li>
            <a href="orders.php" class="nav-link <?= $current_page == 'orders.php' ? 'active' : '' ?>">
                <i class="bi bi-cart-check me-2"></i> Quản lý Đơn hàng
            </a>
        </li>
        <li>
            <a href="marketing.php" class="nav-link <?= $current_page == 'marketing.php' ? 'active' : '' ?>">
                <i class="bi bi-gift me-2"></i> Chăm sóc & Voucher
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="dropdown">
        <a href="../client/login.php" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-left me-1"></i> Sang Client Portal
        </a>
    </div>
</div>
<div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">

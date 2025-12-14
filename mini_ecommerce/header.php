<?php
// header.php
include 'config.php';

// Không bắt buộc đăng nhập ở header nữa
$user_role = $_SESSION['role'] ?? 'guest'; // 'guest' nếu chưa login
$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? null;

// Tính số lượng giỏ hàng (chỉ khi là client và đã login)
$cart_count = 0;
if ($user_role == 'client' && isset($_SESSION['gio_hang'])) {
    foreach ($_SESSION['gio_hang'] as $sl) {
        $cart_count += $sl;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FashionShop - Thời trang trẻ trung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .gradient-text {
            background: linear-gradient(to right, #FF69B4, #87CEFA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }
        .navbar-brand img {
            border: 3px solid #fff;
            box-shadow: 0 0 10px rgba(255,105,180,0.5);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background: linear-gradient(to right, #FFB6C1, #87CEFA);">
        <div class="container-fluid">
            <!-- Logo FashionShop -->
            <a class="navbar-brand d-flex align-items-center" href="/Myweb/mini_ecommerce/index.php">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/036/392/133/small_2x/fashion-boutique-logo-fashion-logo-design-girl-colorful-template-pink-gradient-female-dress-logo-business-clothing-beauty-free-vector.jpg"
                     alt="FashionShop Logo" width="60" height="60" class="rounded-circle me-3">
                <span class="fs-3 gradient-text">FashionShop</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-bold" href="/Myweb/mini_ecommerce/index.php"><i class="bi bi-house"></i> Trang chủ</a>
                    </li>

                    <!-- Chỉ hiện menu admin/manager nếu đã login đúng role -->
                    <?php if ($user_role == 'admin' || $user_role == 'manager'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-dark fw-bold" href="/Myweb/mini_ecommerce/admin/danh_muc.php"><i class="bi bi-tags"></i> Quản lý Danh mục</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark fw-bold" href="/Myweb/mini_ecommerce/admin/san_pham.php"><i class="bi bi-box"></i> Quản lý Sản phẩm</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user_role == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-dark fw-bold" href="/Myweb/mini_ecommerce/admin/users.php"><i class="bi bi-people"></i> Quản lý Người dùng</a>
                        </li>
                    <?php endif; ?>

                    <!-- Đơn hàng dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-cart"></i> Đơn hàng
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ($user_role == 'client'): ?>
                                <li><a class="dropdown-item" href="/Myweb/mini_ecommerce/client/my_orders.php">Đơn hàng của tôi</a></li>
                            <?php elseif ($user_role == 'admin' || $user_role == 'manager'): ?>
                                <li><a class="dropdown-item" href="/Myweb/mini_ecommerce/admin/don_hang.php">Quản lý đơn hàng</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>

                    <!-- Cửa hàng luôn hiện (khách vãng lai cũng xem được) -->
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-bold" href="/Myweb/mini_ecommerce/client/products.php"><i class="bi bi-shop-window"></i> Cửa hàng</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Giỏ hàng chỉ hiện khi là client đã login -->
                    <?php if ($user_role == 'client'): ?>
                        <li class="nav-item me-4">
                            <a class="nav-link position-relative text-dark" href="/Myweb/mini_ecommerce/client/cart.php">
                                <i class="bi bi-cart4 fs-3"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?= $cart_count ?>
                                        <span class="visually-hidden">sản phẩm trong giỏ</span>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Nếu đã login: hiện tên + dropdown -->
                    <?php if ($user_id): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-4"></i> Xin chào, <?= htmlspecialchars($username) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/Myweb/mini_ecommerce/profile.php">Thông tin cá nhân</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/Myweb/mini_ecommerce/logout.php"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Nếu chưa login: hiện nút Đăng nhập / Đăng ký -->
                        <li class="nav-item">
                            <a class="btn btn-outline-dark me-2" href="/Myweb/mini_ecommerce/login.php">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="/Myweb/mini_ecommerce/register.php">Đăng ký</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
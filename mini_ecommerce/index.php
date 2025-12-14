<?php include 'header.php'; ?>

<?php
// Fix lỗi Undefined array key 'role' - mặc định là guest nếu chưa login
$user_role = $_SESSION['role'] ?? 'guest';

// Lấy danh mục nổi bật
$stmt_dm = $conn->query("SELECT * FROM danh_muc ORDER BY id LIMIT 8");
$danh_mucs = $stmt_dm->fetchAll();

// Lấy 12 sản phẩm mới nhất có tồn kho
$stmt_sp = $conn->query("
    SELECT sp.*, dm.ten_danh_muc 
    FROM san_pham sp 
    LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.id 
    WHERE sp.so_luong_ton > 0 
    ORDER BY sp.id DESC 
    LIMIT 12
");
$san_phams = $stmt_sp->fetchAll();

// Thống kê cho admin/manager (chỉ khi đã login đúng role
if ($user_role == 'admin' || $user_role == 'manager') {
    $count_sp   = $conn->query("SELECT COUNT(*) FROM san_pham")->fetchColumn();
    $count_dh   = $conn->query("SELECT COUNT(*) FROM don_hang")->fetchColumn();
    $count_user = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
}
?>

<?php if ($user_role == 'client' || $user_role == 'guest'): ?>
    <!-- ==================== TRANG CHỦ CHO CLIENT & KHÁCH VÃNG LAI ==================== -->
    <!-- CAROUSEL NỀN MÀU + CHỮ ĐẸP NHƯ MOCKUP -->
    <div class="carousel slide mb-5" id="mainCarousel" data-bs-ride="carousel" style="height: 550px;">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="4"></button>
        </div>

        <div class="carousel-inner h-100 rounded-4 overflow-hidden shadow-lg">
            <!-- Slide 1 -->
            <div class="carousel-item active h-100">
                <div class="d-flex align-items-center justify-content-start h-100 text-white" style="background: linear-gradient(to bottom right, #FFB6C1, #87CEFA);">
                    <div class="container">
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold">SPRING 2025</h1>
                            <h2 class="display-5 fw-bold" style="color: #FF69B4;">NEW COLLECTION</h2>
                            <p class="lead fs-3">Giảm tới 70% toàn bộ sản phẩm</p>
                            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-danger btn-lg rounded-pill px-5 py-3 mt-4 shadow">
                                <i class="bi bi-bag-heart"></i> Mua ngay thôi nào!
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item h-100">
                <div class="d-flex align-items-center justify-content-start h-100 text-white" style="background: linear-gradient(to bottom right, #D8BFD8, #AFEEEE);">
                    <div class="container">
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold">FLASH SALE</h1>
                            <h2 class="display-5 fw-bold" style="color: #FFD700;">GIÁ SỐC 24H</h2>
                            <p class="lead fs-3">Chỉ hôm nay thôi!</p>
                            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-warning btn-lg rounded-pill px-5 py-3 mt-4 shadow text-dark">
                                Xem ngay!
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item h-100">
                <div class="d-flex align-items-center justify-content-start h-100 text-white" style="background: linear-gradient(to bottom right, #98FB98, #E0FFFF);">
                    <div class="container">
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold">MIỄN PHÍ SHIP</h1>
                            <h2 class="display-5 fw-bold" style="color: #228B22;">TOÀN QUỐC</h2>
                            <p class="lead fs-3">Đơn từ 0đ</p>
                            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-success btn-lg rounded-pill px-5 py-3 mt-4 shadow">
                                Mua sắm ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="carousel-item h-100">
                <div class="d-flex align-items-center justify-content-start h-100 text-white" style="background: linear-gradient(to bottom right, #FFC0CB, #B0E0E6);">
                    <div class="container">
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold">BLACK FRIDAY</h1>
                            <h2 class="display-5 fw-bold" style="color: #FF1493;">SALE CỰC MẠNH</h2>
                            <p class="lead fs-3">Giảm giá chưa từng có!</p>
                            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-dark btn-lg rounded-pill px-5 py-3 mt-4 shadow">
                                Khám phá ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="carousel-item h-100">
                <div class="d-flex align-items-center justify-content-start h-100 text-white" style="background: linear-gradient(to bottom right, #F0E68C, #E0FFFF);">
                    <div class="container">
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold">HÀNG MỚI VỀ</h1>
                            <h2 class="display-5 fw-bold" style="color: #FF8C00;">XU HƯỚNG MỚI</h2>
                            <p class="lead fs-3">Cập nhật hàng ngày</p>
                            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3 mt-4 shadow">
                                Xem bộ sưu tập
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Danh mục nổi bật -->
    <?php if (!empty($danh_mucs)): ?>
        <section class="mb-5">
            <h3 class="mb-4 text-center fw-bold">Danh mục nổi bật</h3>
            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-8 g-4">
                <?php foreach ($danh_mucs as $dm): ?>
                    <div class="col">
                        <a href="/Myweb/mini_ecommerce/client/products.php?danh_muc=<?= $dm['id'] ?>" class="text-decoration-none text-dark">
                            <div class="card border-0 text-center shadow-sm hover-shadow transition p-4 bg-light">
                                <i class="bi bi-bag-fill display-4 text-primary mb-3"></i>
                                <p class="fw-bold mb-0"><?= htmlspecialchars($dm['ten_danh_muc']) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Sản phẩm nổi bật -->
    <section class="mb-5">
        <h3 class="mb-4 text-center fw-bold">Sản phẩm nổi bật</h3>
        <?php if (empty($san_phams)): ?>
            <div class="alert alert-info text-center p-5 rounded shadow">Chưa có sản phẩm nào</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
                <?php foreach ($san_phams as $sp): ?>
                    <div class="col">
                        <div class="card h-100 shadow hover-shadow transition border-0">
                            <div class="text-center bg-light p-3">
                                <?php if ($sp['hinh_anh']): ?>
                                    <img src="<?= htmlspecialchars($sp['hinh_anh']) ?>" class="card-img-top rounded" alt="<?= htmlspecialchars($sp['ten_sp']) ?>" style="height: 250px; object-fit: contain;">
                                <?php else: ?>
                                    <i class="bi bi-image text-muted" style="font-size: 8rem;"></i>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($sp['ten_sp']) ?></h5>
                                <?php if ($sp['ten_danh_muc']): ?>
                                    <p class="text-muted small"><i class="bi bi-tags"></i> <?= htmlspecialchars($sp['ten_danh_muc']) ?></p>
                                <?php endif; ?>
                                <p class="card-text flex-grow-1 text-muted small"><?= nl2br(htmlspecialchars(substr($sp['mo_ta'] ?? '', 0, 100) . '...')) ?></p>
                                <div class="mt-auto">
                                    <p class="h4 text-danger fw-bold mb-2"><?= number_format($sp['gia']) ?> ₫</p>
                                    <p class="text-success small mb-3"><i class="bi bi-box"></i> Còn <?= $sp['so_luong_ton'] ?> sản phẩm</p>
                                    <div class="d-grid gap-2">
                                        <?php if ($user_role == 'client'): ?>
                                            <form method="POST" action="/Myweb/mini_ecommerce/client/add_to_cart.php" class="d-flex gap-2">
                                                <input type="hidden" name="sp_id" value="<?= $sp['id'] ?>">
                                                <input type="number" name="so_luong" value="1" min="1" max="<?= $sp['so_luong_ton'] ?>" class="form-control w-30">
                                                <button type="submit" class="btn btn-outline-primary flex-fill">Thêm vào giỏ</button>
                                            </form>
                                            <a href="/Myweb/mini_ecommerce/client/order.php?sp_id=<?= $sp['id'] ?>" class="btn btn-danger">
                                                Đặt mua ngay
                                            </a>
                                        <?php else: ?>
                                            <a href="/Myweb/mini_ecommerce/client/order.php?sp_id=<?= $sp['id'] ?>" class="btn btn-primary w-100">
                                                Xem chi tiết & Đặt mua
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php else: // ADMIN HOẶC MANAGER ?>
    <!-- ==================== DASHBOARD ADMIN/MANAGER ==================== -->
    <div class="container mt-5">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h1 class="fw-bold display-5">Chào mừng <?= $user_role == 'admin' ? 'Quản trị viên' : 'Quản lý kho' ?>!</h1>
                <p class="lead text-muted">Quản lý hệ thống bán hàng hiệu quả</p>
            </div>
        </div>

        <!-- Thống kê nhanh -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card shadow-lg border-0 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-box-seam display-1 mb-4"></i>
                        <h2 class="display-4 fw-bold"><?= $count_sp ?></h2>
                        <p class="fs-4">Sản phẩm</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-lg border-0 text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-cart-check display-1 mb-4"></i>
                        <h2 class="display-4 fw-bold"><?= $count_dh ?></h2>
                        <p class="fs-4">Đơn hàng</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-lg border-0 text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-people display-1 mb-4"></i>
                        <h2 class="display-4 fw-bold"><?= $count_user ?></h2>
                        <p class="fs-4">Người dùng</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Đơn hàng mới nhất
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Đơn hàng mới nhất</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $stmt_recent = $conn->query("
                            SELECT dh.id, dh.ngay_dat, dh.tong_tien, dh.trang_thai, u.username 
                            FROM don_hang dh 
                            JOIN users u ON dh.ma_khach_hang = u.id 
                            ORDER BY dh.ngay_dat DESC LIMIT 5
                        ");
                        $recent_orders = $stmt_recent->fetchAll();
                        ?>
                        <?php if (empty($recent_orders)): ?>
                            <p class="text-center py-4 text-muted">Chưa có đơn hàng nào</p>
                        <?php else: ?>
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Khách hàng</th>
                                        <th>Ngày</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td><strong>#<?= $order['id'] ?></strong></td>
                                            <td><?= htmlspecialchars($order['username']) ?></td>
                                            <td><?= date('d/m', strtotime($order['ngay_dat'])) ?></td>
                                            <td><?= number_format($order['tong_tien']) ?> ₫</td>
                                            <td>
                                                <span class="badge bg-<?= $order['trang_thai'] == 'completed' ? 'success' : ($order['trang_thai'] == 'pending' ? 'warning' : 'info') ?>">
                                                    <?= ucfirst($order['trang_thai']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sản phẩm sắp hết hàng -->
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Sản phẩm sắp hết hàng</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $stmt_low = $conn->query("SELECT ten_sp, so_luong_ton FROM san_pham WHERE so_luong_ton < 10 AND so_luong_ton > 0 ORDER BY so_luong_ton ASC LIMIT 5");
                        $low_stock = $stmt_low->fetchAll();
                        ?>
                        <?php if (empty($low_stock)): ?>
                            <p class="text-center py-4 text-success">Tất cả sản phẩm đều đủ hàng!</p>
                        <?php else: ?>
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th class="text-end">Tồn kho</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($low_stock as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['ten_sp']) ?></td>
                                            <td class="text-end text-danger fw-bold"><?= $item['so_luong_ton'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="lead text-muted">Sử dụng menu để quản lý hệ thống</p>
        </div>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
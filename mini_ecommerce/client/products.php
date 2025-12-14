<?php include '../header.php'; ?>

<?php 
// Lấy role (guest nếu chưa login)
$user_role = $_SESSION['role'] ?? 'guest';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-center"><i class="bi bi-shop-window"></i> Cửa hàng sản phẩm</h2>
        <p class="text-center text-muted">Tìm kiếm và chọn sản phẩm bạn thích!</p>
    </div>
</div>

<!-- Form tìm kiếm + lọc danh mục -->
<div class="row mb-5">
    <div class="col-lg-8 mx-auto">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Tìm tên sản phẩm..." 
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <?php
                $stmt_dm = $conn->query("SELECT * FROM danh_muc ORDER BY ten_danh_muc");
                $danh_mucs = $stmt_dm->fetchAll();
                ?>
                <select name="danh_muc" class="form-select form-select-lg">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($danh_mucs as $dm): ?>
                        <option value="<?= $dm['id'] ?>" <?= (($_GET['danh_muc'] ?? '') == $dm['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</div>

<?php
// Cài đặt phân trang
$limit = 12;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Query tìm kiếm + lọc
$search = trim($_GET['search'] ?? '');
$danh_muc_id = $_GET['danh_muc'] ?? '';

$where = "WHERE sp.so_luong_ton > 0";
$params = [];

if (!empty($search)) {
    $where .= " AND (sp.ten_sp LIKE ? OR sp.mo_ta LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($danh_muc_id)) {
    $where .= " AND sp.ma_danh_muc = ?";
    $params[] = $danh_muc_id;
}

// Đếm tổng
$count_sql = "SELECT COUNT(*) FROM san_pham sp $where";
$stmt_count = $conn->prepare($count_sql);
$stmt_count->execute($params);
$total_products = $stmt_count->fetchColumn();
$total_pages = ceil($total_products / $limit);

// Lấy sản phẩm cho trang hiện tại
$sql = "
    SELECT sp.*, dm.ten_danh_muc 
    FROM san_pham sp 
    LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.id 
    $where 
    ORDER BY sp.id DESC 
    LIMIT $limit OFFSET $offset
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$san_phams = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12 text-center">
        <p class="lead text-muted">
            Tìm thấy <strong><?= $total_products ?></strong> sản phẩm
            <?= $total_pages > 1 ? "(Trang $page/$total_pages)" : '' ?>
        </p>
    </div>
</div>

<?php if (empty($san_phams)): ?>
    <div class="alert alert-info text-center p-5 rounded shadow">
        <i class="bi bi-search display-4"></i><br>
        Không có sản phẩm nào phù hợp với tìm kiếm của bạn.
        <br><br>
        <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-primary btn-lg">Xem tất cả sản phẩm</a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach ($san_phams as $sp): ?>
            <div class="col">
                <div class="card h-100 shadow-sm hover-shadow transition">
                    <div class="text-center bg-light p-3">
                        <?php if ($sp['hinh_anh']): ?>
                            <img src="../<?= htmlspecialchars($sp['hinh_anh']) ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?= htmlspecialchars($sp['ten_sp']) ?>" 
                                 style="max-height: 400px; width: auto;">
                        <?php else: ?>
                            <i class="bi bi-image text-muted" style="font-size: 6rem;"></i>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($sp['ten_sp']) ?></h5>
                        
                        <?php if ($sp['ten_danh_muc']): ?>
                            <p class="text-muted small"><i class="bi bi-tags"></i> <?= htmlspecialchars($sp['ten_danh_muc']) ?></p>
                        <?php endif; ?>

                        <p class="card-text flex-grow-1 text-muted small"><?= nl2br(htmlspecialchars(substr($sp['mo_ta'] ?: 'Chưa có mô tả', 0, 120) . '...')) ?></p>

                        <div class="mt-auto">
                            <p class="h4 text-danger fw-bold mb-2"><?= number_format($sp['gia']) ?> ₫</p>
                            <p class="text-success small mb-3"><i class="bi bi-box"></i> Còn <?= $sp['so_luong_ton'] ?> sản phẩm</p>

                            <div class="d-grid gap-2">
                                <?php if ($user_role == 'client'): ?>
                                    <!-- Đã login: 2 nút đầy đủ -->
                                    <form method="POST" action="/Myweb/mini_ecommerce/client/add_to_cart.php" class="d-flex gap-2">
                                        <input type="hidden" name="sp_id" value="<?= $sp['id'] ?>">
                                        <input type="number" name="so_luong" value="1" min="1" max="<?= $sp['so_luong_ton'] ?>" class="form-control w-25">
                                        <button type="submit" class="btn btn-outline-primary flex-fill">
                                            <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                        </button>
                                    </form>

                                    <a href="/Myweb/mini_ecommerce/client/order.php?sp_id=<?= $sp['id'] ?>&so_luong=1" class="btn btn-danger">
                                        <i class="bi bi-lightning-charge"></i> Đặt mua ngay
                                    </a>
                                <?php else: ?>
                                    <!-- Chưa login: nút yêu cầu đăng nhập -->
                                    <a href="/Myweb/mini_ecommerce/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                                       class="btn btn-primary btn-lg w-100 shadow">
                                        <i class="bi bi-box-arrow-in-right"></i> Đăng nhập để mua hàng
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Phân trang -->
    <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search ?? '') ?>&danh_muc=<?= $danh_muc_id ?? '' ?>">Previous</a>
                </li>

                <?php 
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                for ($i = $start; $i <= $end; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&danh_muc=<?= $danh_muc_id ?? '' ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search ?? '') ?>&danh_muc=<?= $danh_muc_id ?? '' ?>">Next</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php include '../footer.php'; ?>
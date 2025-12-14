<?php include '../header.php'; ?>

<?php 
if ($_SESSION['role'] != 'client') {
    echo '<div class="alert alert-danger text-center">Trang này chỉ dành cho khách hàng!</div>';
    include '../footer.php';
    exit;
}

// Thông báo
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show">
            ' . htmlspecialchars($_SESSION['success']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success']);
}

// Xử lý hủy đơn
if (isset($_POST['huy_don'])) {
    $don_hang_id = $_POST['don_hang_id'];
    $stmt = $conn->prepare("SELECT trang_thai, ma_san_pham, so_luong FROM don_hang WHERE id = ? AND ma_khach_hang = ?");
    $stmt->execute([$don_hang_id, $_SESSION['user_id']]);
    $don = $stmt->fetch();

    if ($don && $don['trang_thai'] == 'pending') {
        try {
            $conn->beginTransaction();
            $stmt_update = $conn->prepare("UPDATE don_hang SET trang_thai = 'cancelled' WHERE id = ?");
            $stmt_update->execute([$don_hang_id]);
            $stmt_stock = $conn->prepare("UPDATE san_pham SET so_luong_ton = so_luong_ton + ? WHERE id = ?");
            $stmt_stock->execute([$don['so_luong'], $don['ma_san_pham']]);
            $conn->commit();
            $_SESSION['success'] = "Hủy đơn hàng #$don_hang_id thành công! Tồn kho đã hoàn lại.";
        } catch (Exception $e) {
            $conn->rollBack();
            echo '<div class="alert alert-danger">Lỗi hủy đơn: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Không thể hủy đơn hàng này!</div>';
    }
    header('Location: my_orders.php');
    exit;
}

// Lấy đơn hàng
$stmt = $conn->prepare("
    SELECT dh.*, sp.ten_sp, sp.hinh_anh 
    FROM don_hang dh 
    LEFT JOIN san_pham sp ON dh.ma_san_pham = sp.id 
    WHERE dh.ma_khach_hang = ? 
    ORDER BY dh.ngay_dat DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold"><i class="bi bi-cart-check-fill"></i> Đơn hàng của tôi</h2>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info text-center p-5 rounded shadow">
            <i class="bi bi-cart-x display-4 mb-3"></i><br>
            Bạn chưa có đơn hàng nào.<br>
            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-primary btn-lg mt-4">
                <i class="bi bi-shop"></i> Đi mua sắm ngay
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Mã đơn: <strong>#<?= $order['id'] ?></strong> - <?= date('d/m/Y', strtotime($order['ngay_dat'])) ?></h5>
                            <span class="badge bg-<?= $order['trang_thai'] == 'completed' ? 'success' : ($order['trang_thai'] == 'pending' ? 'warning' : 'info') ?> fs-6">
                                <?= ucfirst($order['trang_thai']) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Sản phẩm -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <?php if ($order['hinh_anh']): ?>
                                            <img src="../<?= htmlspecialchars($order['hinh_anh']) ?>" width="100" class="rounded shadow-sm me-4">
                                        <?php endif; ?>
                                        <div>
                                            <h5 class="fw-bold"><?= htmlspecialchars($order['ten_sp'] ?? 'Không có') ?></h5>
                                            <p class="mb-0">Số lượng: <strong><?= $order['so_luong'] ?? 1 ?></strong></p>
                                            <p class="h5 text-primary fw-bold">Tổng tiền: <?= number_format($order['tong_tien']) ?> ₫</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Thông tin giao hàng -->
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Người nhận:</strong> <?= $order['ho_ten_nguoi_nhan'] ? htmlspecialchars($order['ho_ten_nguoi_nhan']) : '<em class="text-muted">Chưa có</em>' ?></p>
                                    <p class="mb-1"><strong>SĐT:</strong> <?= $order['dien_thoai_nguoi_nhan'] ? htmlspecialchars($order['dien_thoai_nguoi_nhan']) : '<em class="text-muted">Chưa có</em>' ?></p>
                                    <p class="mb-1"><strong>Địa chỉ giao:</strong> <?= $order['dia_chi_giao_hang'] ? htmlspecialchars($order['dia_chi_giao_hang']) : '<em class="text-muted">Chưa có</em>' ?></p>
                                    <p class="mb-1"><strong>Địa chỉ gửi:</strong> <?= $order['dia_chi_gui_hang'] ? htmlspecialchars($order['dia_chi_gui_hang']) : '<em class="text-muted">Chưa có</em>' ?></p>
                                </div>

                                <!-- Hành động -->
                                <div class="col-md-2 text-end">
                                    <?php if ($order['trang_thai'] == 'pending'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="don_hang_id" value="<?= $order['id'] ?>">
                                            <button type="submit" name="huy_don" class="btn btn-danger" onclick="return confirm('Bạn chắc chắn muốn hủy đơn này?')">
                                                <i class="bi bi-x-circle"></i> Hủy đơn
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Không thể hủy</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
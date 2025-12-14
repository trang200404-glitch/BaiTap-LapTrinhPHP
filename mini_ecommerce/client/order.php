<?php include '../header.php'; ?>

<?php 
if ($_SESSION['role'] != 'client') {
    echo '<div class="alert alert-danger text-center">Trang này chỉ dành cho khách hàng!</div>';
    include '../footer.php';
    exit;
}

$sp_id = isset($_GET['sp_id']) ? (int)$_GET['sp_id'] : 0;
if ($sp_id <= 0) {
    echo '<div class="alert alert-danger text-center">Sản phẩm không hợp lệ!</div>';
    include '../footer.php';
    exit;
}

// Lấy thông tin sản phẩm
$stmt = $conn->prepare("
    SELECT sp.*, dm.ten_danh_muc 
    FROM san_pham sp 
    LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.id 
    WHERE sp.id = ? AND sp.so_luong_ton > 0
");
$stmt->execute([$sp_id]);
$sp = $stmt->fetch();

if (!$sp) {
    echo '<div class="alert alert-warning text-center p-5 rounded shadow">Sản phẩm không tồn tại hoặc đã hết hàng!</div>';
    include '../footer.php';
    exit;
}

// Lấy thông tin user để điền sẵn
$stmt_user = $conn->prepare("SELECT full_name, phone, address FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user_info = $stmt_user->fetch();

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $so_luong = (int)$_POST['so_luong'];
    $ho_ten = trim($_POST['ho_ten']);
    $dien_thoai = trim($_POST['dien_thoai']);
    $dia_chi_giao = trim($_POST['dia_chi_giao']);

    if ($so_luong <= 0 || $so_luong > $sp['so_luong_ton']) {
        $error = "Số lượng không hợp lệ hoặc vượt quá tồn kho!";
    } elseif (empty($ho_ten) || empty($dien_thoai) || empty($dia_chi_giao)) {
        $error = "Vui lòng điền đầy đủ thông tin giao hàng!";
    } else {
        $tong_tien = $sp['gia'] * $so_luong;
        $ngay_dat = date('Y-m-d');

        try {
            $stmt = $conn->prepare("INSERT INTO don_hang 
                (ma_khach_hang, ma_san_pham, ngay_dat, tong_tien, so_luong, ho_ten_nguoi_nhan, dien_thoai_nguoi_nhan, dia_chi_giao_hang, trang_thai) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $sp['id'], $ngay_dat, $tong_tien, $so_luong, $ho_ten, $dien_thoai, $dia_chi_giao]);
            $don_hang_id = $conn->lastInsertId();

            // Trừ tồn kho
            $new_ton = $sp['so_luong_ton'] - $so_luong;
            $stmt_update = $conn->prepare("UPDATE san_pham SET so_luong_ton = ? WHERE id = ?");
            $stmt_update->execute([$new_ton, $sp_id]);

            $_SESSION['success'] = "Đặt hàng thành công! Mã đơn: #$don_hang_id";
            header('Location: my_orders.php');
            exit;
        } catch (PDOException $e) {
            $error = "Lỗi đặt hàng: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold">Xác nhận đặt hàng</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger rounded shadow mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-5">
        <!-- Thông tin sản phẩm -->
        <div class="col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sản phẩm bạn chọn</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($sp['hinh_anh']): ?>
                        <img src="../<?= htmlspecialchars($sp['hinh_anh']) ?>" class="img-fluid rounded shadow-sm mb-4" style="max-height: 400px; object-fit: contain;">
                    <?php endif; ?>
                    <h4 class="fw-bold"><?= htmlspecialchars($sp['ten_sp']) ?></h4>
                    <?php if ($sp['ten_danh_muc']): ?>
                        <p class="text-muted"><i class="bi bi-tags"></i> <?= htmlspecialchars($sp['ten_danh_muc']) ?></p>
                    <?php endif; ?>
                    <p class="h3 text-danger fw-bold mb-3"><?= number_format($sp['gia']) ?> ₫</p>
                    <p class="text-success"><i class="bi bi-box"></i> Còn lại: <?= $sp['so_luong_ton'] ?> sản phẩm</p>
                </div>
            </div>
        </div>

        <!-- Form thông tin giao hàng -->
        <div class="col-lg-7">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-truck"></i> Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Số lượng <span class="text-danger">*</span></label>
                                <input type="number" name="so_luong" class="form-control form-control-lg text-center" value="1" min="1" max="<?= $sp['so_luong_ton'] ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Họ tên người nhận <span class="text-danger">*</span></label>
                                <input type="text" name="ho_ten" class="form-control form-control-lg" value="<?= htmlspecialchars($user_info['full_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="dien_thoai" class="form-control form-control-lg" value="<?= htmlspecialchars($user_info['phone'] ?? '') ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea name="dia_chi_giao" class="form-control" rows="4" required><?= htmlspecialchars($user_info['address'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="text-end">
                            <h3 class="d-inline">Tổng tiền: </h3>
                            <h3 class="d-inline text-danger fw-bold"><?= number_format($sp['gia']) ?> ₫</h3>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill shadow">
                                <i class="bi bi-check-circle-fill"></i> Xác nhận đặt hàng
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Quay lại cửa hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
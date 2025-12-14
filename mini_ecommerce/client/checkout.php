<?php include '../header.php'; ?>

<?php 
if ($_SESSION['role'] != 'client') {
    header('Location: /Myweb/mini_ecommerce/index.php');
    exit;
}

// Lấy giỏ từ session
$gio_hang = $_SESSION['gio_hang'] ?? [];

if (empty($gio_hang)) {
    echo '<div class="alert alert-warning text-center p-5 rounded shadow">
            Giỏ hàng trống! <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-primary btn-lg">Mua sắm ngay</a>
          </div>';
    include '../footer.php';
    exit;
}

// Lấy thông tin sp
$ids = array_keys($gio_hang);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $conn->prepare("SELECT * FROM san_pham WHERE id IN ($placeholders)");
$stmt->execute($ids);
$san_phams = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart_items = [];
$tong_tien = 0;
foreach ($san_phams as $sp) {
    $sl = $gio_hang[$sp['id']] ?? 0;
    if ($sl > $sp['so_luong_ton']) $sl = $sp['so_luong_ton'];
    if ($sl > 0) {
        $cart_items[] = [
            'sp' => $sp,
            'so_luong' => $sl,
            'thanh_tien' => $sp['gia'] * $sl
        ];
        $tong_tien += $sp['gia'] * $sl;
    }
}

// Lấy thông tin user
$stmt_user = $conn->prepare("SELECT full_name, phone, address FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user_info = $stmt_user->fetch();

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = trim($_POST['ho_ten']);
    $dien_thoai = trim($_POST['dien_thoai']);
    $dia_chi_giao = trim($_POST['dia_chi_giao']);

    if (empty($ho_ten) || empty($dien_thoai) || empty($dia_chi_giao)) {
        $error = "Vui lòng điền đầy đủ thông tin giao hàng!";
    } else {
        $ngay_dat = date('Y-m-d');
        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare("INSERT INTO don_hang 
                (ma_khach_hang, ngay_dat, tong_tien, ho_ten_nguoi_nhan, dien_thoai_nguoi_nhan, dia_chi_giao_hang, trang_thai) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $ngay_dat, $tong_tien, $ho_ten, $dien_thoai, $dia_chi_giao]);
            $don_hang_id = $conn->lastInsertId();

            $stmt_detail = $conn->prepare("INSERT INTO chi_tiet_don_hang (ma_don_hang, ma_san_pham, so_luong, gia_ban) VALUES (?, ?, ?, ?)");
            $stmt_stock = $conn->prepare("UPDATE san_pham SET so_luong_ton = so_luong_ton - ? WHERE id = ?");

            foreach ($cart_items as $item) {
                $sp = $item['sp'];
                $sl = $item['so_luong'];
                $stmt_detail->execute([$don_hang_id, $sp['id'], $sl, $sp['gia']]);
                $stmt_stock->execute([$sl, $sp['id']]);
            }

            unset($_SESSION['gio_hang']);
            $conn->commit();

            $_SESSION['success'] = "Đặt hàng thành công! Mã đơn: #$don_hang_id";
            header('Location: my_orders.php');
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            $error = "Lỗi đặt hàng: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold">Thanh toán giỏ hàng</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger rounded shadow"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-5">
        <!-- Danh sách sản phẩm -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sản phẩm trong đơn (<?= count($cart_items) ?>)</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): $sp = $item['sp']; ?>
                        <div class="row align-items-center mb-4 pb-4 border-bottom">
                            <div class="col-3 col-md-2">
                                <?php if ($sp['hinh_anh']): ?>
                                    <img src="../<?= htmlspecialchars($sp['hinh_anh']) ?>" class="img-fluid rounded shadow-sm">
                                <?php endif; ?>
                            </div>
                            <div class="col-9 col-md-10">
                                <h5 class="fw-bold"><?= htmlspecialchars($sp['ten_sp']) ?></h5>
                                <p class="mb-1">Số lượng: <strong><?= $item['so_luong'] ?></strong></p>
                                <p class="mb-0 h5 text-primary">Thành tiền: <?= number_format($item['thanh_tien']) ?> ₫</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-end">
                        <h3 class="text-primary fw-bold">Tổng thanh toán: <?= number_format($tong_tien) ?> ₫</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin giao hàng -->
        <div class="col-lg-4">
            <div class="card shadow sticky-top" style="top: 100px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-truck"></i> Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ tên người nhận <span class="text-danger">*</span></label>
                            <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($user_info['full_name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="dien_thoai" class="form-control" value="<?= htmlspecialchars($user_info['phone'] ?? '') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea name="dia_chi_giao" class="form-control" rows="4" required><?= htmlspecialchars($user_info['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 shadow">
                            <i class="bi bi-check-circle-fill"></i> Xác nhận đặt hàng
                        </button>
                    </form>
                    <a href="/Myweb/mini_ecommerce/client/cart.php" class="btn btn-outline-secondary w-100 mt-3">
                        <i class="bi bi-arrow-left"></i> Quay lại giỏ hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
<?php include '../header.php'; ?>

<?php 
if ($_SESSION['role'] != 'client') {
    header('Location: /Myweb/mini_ecommerce/index.php');
    exit;
}

// Thông báo
if (isset($_SESSION['success_cart'])) {
    echo '<div class="alert alert-success alert-dismissible fade show">
            ' . htmlspecialchars($_SESSION['success_cart']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success_cart']);
}
if (isset($_SESSION['error_cart'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show">
            ' . htmlspecialchars($_SESSION['error_cart']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error_cart']);
}

// Lấy giỏ từ session
$gio_hang = $_SESSION['gio_hang'] ?? [];

// Xử lý cập nhật số lượng
if (isset($_POST['update_cart'])) {
    $new_quantities = $_POST['so_luong'] ?? [];
    foreach ($new_quantities as $sp_id => $sl) {
        $sl = (int)$sl;
        if ($sl <= 0) {
            unset($_SESSION['gio_hang'][$sp_id]);
        } else {
            $_SESSION['gio_hang'][$sp_id] = $sl;
        }
    }
    $_SESSION['success_cart'] = "Cập nhật giỏ hàng thành công!";
    header('Location: cart.php');
    exit;
}

// Lấy thông tin sp
$cart_items = [];
$tong_tien = 0;
if (!empty($gio_hang)) {
    $ids = array_keys($gio_hang);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("SELECT * FROM san_pham WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $san_phams = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
}
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold"><i class="bi bi-cart4"></i> Giỏ hàng của bạn (<?= count($cart_items) ?> sản phẩm)</h2>

    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info text-center p-5 rounded shadow">
            <i class="bi bi-cart-x display-4 mb-3"></i><br>
            Giỏ hàng trống! 
            <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-primary btn-lg mt-3">
                <i class="bi bi-shop"></i> Mua sắm ngay
            </a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover align-middle shadow-sm rounded overflow-hidden">
                    <thead class="table-dark">
                        <tr>
                            <th width="15%">Ảnh</th>
                            <th width="30%">Sản phẩm</th>
                            <th width="15%">Giá</th>
                            <th width="15%">Số lượng</th>
                            <th width="15%">Thành tiền</th>
                            <th width="10%">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): $sp = $item['sp']; ?>
                            <tr>
                                <td class="text-center">
                                    <?php if ($sp['hinh_anh']): ?>
                                        <img src="../<?= htmlspecialchars($sp['hinh_anh']) ?>" width="80" class="rounded shadow-sm">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:80px;height:80px;">
                                            <i class="bi bi-image text-muted fs-3"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($sp['ten_sp']) ?></td>
                                <td><?= number_format($sp['gia']) ?> ₫</td>
                                <td>
                                    <input type="number" name="so_luong[<?= $sp['id'] ?>]" value="<?= $item['so_luong'] ?>" 
                                           min="1" max="<?= $sp['so_luong_ton'] ?>" class="form-control w-75 mx-auto text-center">
                                </td>
                                <td class="fw-bold text-primary"><?= number_format($item['thanh_tien']) ?> ₫</td>
                                <td class="text-center">
                                    <a href="/Myweb/mini_ecommerce/client/remove_from_cart.php?sp_id=<?= $sp['id'] ?>" 
                                       class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này khỏi giỏ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <button type="submit" name="update_cart" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-arrow-clockwise"></i> Cập nhật giỏ hàng
                    </button>
                </div>
                <div class="col-md-6 text-end">
                    <h3 class="d-inline">Tổng tiền: </h3>
                    <h3 class="d-inline text-primary fw-bold"><?= number_format($tong_tien) ?> ₫</h3>
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="/Myweb/mini_ecommerce/client/products.php" class="btn btn-outline-secondary btn-lg me-3">
                    <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                </a>
                <a href="/Myweb/mini_ecommerce/client/checkout.php" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle"></i> Tiến hành thanh toán
                </a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
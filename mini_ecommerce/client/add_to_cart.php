<?php
include '../config.php';

if ($_SESSION['role'] != 'client') {
    header('Location: /Myweb/mini_ecommerce/client/products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sp_id = (int)$_POST['sp_id'];
    $so_luong = (int)$_POST['so_luong'];
    $user_id = $_SESSION['user_id'];

    if ($sp_id > 0 && $so_luong > 0) {
        // Kiểm tra tồn kho
        $stmt = $conn->prepare("SELECT so_luong_ton FROM san_pham WHERE id = ?");
        $stmt->execute([$sp_id]);
        $sp = $stmt->fetch();

        if ($sp && $so_luong <= $sp['so_luong_ton']) {
            // Thêm hoặc cập nhật giỏ (giả sử chưa có bảng gio_hang, dùng session tạm)
            if (!isset($_SESSION['gio_hang'])) {
                $_SESSION['gio_hang'] = [];
            }

            if (isset($_SESSION['gio_hang'][$sp_id])) {
                $_SESSION['gio_hang'][$sp_id] += $so_luong;
            } else {
                $_SESSION['gio_hang'][$sp_id] = $so_luong;
            }

            $_SESSION['success_cart'] = "Thêm vào giỏ hàng thành công!";
        } else {
            $_SESSION['error_cart'] = "Số lượng vượt quá tồn kho!";
        }
    }
}

header('Location: /Myweb/mini_ecommerce/client/products.php');
exit;
?>
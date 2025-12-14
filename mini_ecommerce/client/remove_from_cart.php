<?php
include '../config.php';
if ($_SESSION['role'] != 'client') exit;

$sp_id = (int)$_GET['sp_id'] ?? 0;
if ($sp_id > 0 && isset($_SESSION['gio_hang'][$sp_id])) {
    unset($_SESSION['gio_hang'][$sp_id]);
    $_SESSION['success_cart'] = "Xóa sản phẩm khỏi giỏ thành công!";
}

header('Location: /Myweb/mini_ecommerce/client/cart.php');
exit;
?>
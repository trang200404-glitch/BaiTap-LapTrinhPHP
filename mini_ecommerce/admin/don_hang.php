<?php include '../header.php'; ?>

<?php 
// Chỉ admin và manager được truy cập
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager') {
    echo '<div class="alert alert-danger text-center">Bạn không có quyền truy cập trang này!</div>';
    include '../footer.php';
    exit;
}

// Hiển thị thông báo thành công
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show">
            ' . htmlspecialchars($_SESSION['success']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success']);
}

// Xử lý cập nhật trạng thái
if (isset($_POST['update_status'])) {
    $don_hang_id = $_POST['don_hang_id'];
    $trang_thai_moi = $_POST['trang_thai'];
    try {
        $stmt = $conn->prepare("UPDATE don_hang SET trang_thai = ? WHERE id = ?");
        $stmt->execute([$trang_thai_moi, $don_hang_id]);
        $_SESSION['success'] = "Cập nhật trạng thái đơn hàng #$don_hang_id thành công!";
        header('Location: don_hang.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi cập nhật trạng thái: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Xử lý cập nhật địa chỉ gửi hàng
if (isset($_POST['update_gui_hang'])) {
    $don_hang_id = $_POST['don_hang_id'];
    $dia_chi_gui = trim($_POST['dia_chi_gui']);
    try {
        $stmt = $conn->prepare("UPDATE don_hang SET dia_chi_gui_hang = ? WHERE id = ?");
        $stmt->execute([$dia_chi_gui ?: null, $don_hang_id]);
        $_SESSION['success'] = "Cập nhật địa chỉ gửi hàng đơn #$don_hang_id thành công!";
        header('Location: don_hang.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi cập nhật địa chỉ gửi: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Lấy danh sách đơn hàng đầy đủ
$stmt = $conn->prepare("
    SELECT dh.*, 
           u.username, u.full_name AS ten_khach,
           sp.ten_sp, sp.hinh_anh
    FROM don_hang dh
    JOIN users u ON dh.ma_khach_hang = u.id
    LEFT JOIN san_pham sp ON dh.ma_san_pham = sp.id
    ORDER BY dh.ngay_dat DESC, dh.id DESC
");
$stmt->execute();
$don_hangs = $stmt->fetchAll();
?>

<h2 class="mb-4 text-center fw-bold"><i class="bi bi-cart-check-fill"></i> Quản lý Đơn hàng</h2>

<?php if (empty($don_hangs)): ?>
    <div class="alert alert-info text-center p-5">Chưa có đơn hàng nào.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Tổng tiền</th>
                    <th>Người nhận & Giao hàng</th>
                    <th>Địa chỉ gửi hàng</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($don_hangs as $dh): ?>
                    <tr>
                        <td><strong>#<?= $dh['id'] ?></strong></td>
                        <td>
                            <strong><?= htmlspecialchars($dh['ten_khach'] ?: $dh['username']) ?></strong><br>
                            <small class="text-muted">@<?= htmlspecialchars($dh['username']) ?></small>
                        </td>
                        <td>
                            <?php if ($dh['ten_sp']): ?>
                                <div class="d-flex align-items-center">
                                    <?php if ($dh['hinh_anh']): ?>
                                        <img src="../<?= htmlspecialchars($dh['hinh_anh']) ?>" width="60" class="rounded me-3">
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= htmlspecialchars($dh['ten_sp']) ?></strong>
                                    </div>
                                </div>
                            <?php else: ?>
                                <small class="text-muted">Không có</small>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><strong><?= $dh['so_luong'] ?? 1 ?></strong></td>
                        <td class="fw-bold text-primary"><?= number_format($dh['tong_tien']) ?> ₫</td>
                        <td>
                            <small>
                                <strong><?= $dh['ho_ten_nguoi_nhan'] ? htmlspecialchars($dh['ho_ten_nguoi_nhan']) : '<em class="text-muted">Chưa có</em>' ?></strong><br>
                                SĐT: <?= $dh['dien_thoai_nguoi_nhan'] ? htmlspecialchars($dh['dien_thoai_nguoi_nhan']) : '<em class="text-muted">Chưa có</em>' ?><br>
                                Địa chỉ giao: <?= $dh['dia_chi_giao_hang'] ? htmlspecialchars($dh['dia_chi_giao_hang']) : '<em class="text-muted">Chưa có</em>' ?>
                            </small>
                        </td>
                        <td>
                            <small><?= $dh['dia_chi_gui_hang'] ? htmlspecialchars($dh['dia_chi_gui_hang']) : '<em class="text-muted">Chưa có</em>' ?></small><br>
                            <button class="btn btn-sm btn-outline-secondary mt-2" data-bs-toggle="modal" data-bs-target="#guiHangModal<?= $dh['id'] ?>">
                                Sửa gửi hàng
                            </button>
                        </td>
                        <td>
                            <?php 
                            $badge = match($dh['trang_thai']) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= ucfirst($dh['trang_thai']) ?></span>
                        </td>
                        <td class="text-center">
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="don_hang_id" value="<?= $dh['id'] ?>">
                                <select name="trang_thai" class="form-select form-select-sm d-inline w-auto">
                                    <option value="pending" <?= $dh['trang_thai'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $dh['trang_thai'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="shipped" <?= $dh['trang_thai'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="completed" <?= $dh['trang_thai'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $dh['trang_thai'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-outline-primary ms-2">Cập nhật</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal sửa địa chỉ gửi hàng -->
                    <div class="modal fade" id="guiHangModal<?= $dh['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Sửa địa chỉ gửi hàng - Đơn #<?= $dh['id'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="don_hang_id" value="<?= $dh['id'] ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Địa chỉ gửi hàng (từ kho)</label>
                                            <textarea name="dia_chi_gui" class="form-control" rows="3"><?= htmlspecialchars($dh['dia_chi_gui_hang'] ?? '') ?></textarea>
                                            <small class="text-muted">Ví dụ: Kho Hà Nội - 123 Đường Láng, Đống Đa, Hà Nội</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <button type="submit" name="update_gui_hang" class="btn btn-primary">Lưu thay đổi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../footer.php'; ?>
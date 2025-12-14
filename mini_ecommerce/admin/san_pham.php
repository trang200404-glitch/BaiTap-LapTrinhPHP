<?php include '../header.php'; ?>

<?php 
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager') {
    echo '<div class="alert alert-danger">Bạn không có quyền truy cập trang này!</div>';
    include '../footer.php';
    exit;
}

// Hiển thị thông báo thành công (nếu có)
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show">
            ' . htmlspecialchars($_SESSION['success']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success']);
}

// Thư mục lưu ảnh
$upload_dir = '../uploads/';
$web_path = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Lấy danh sách danh mục
$stmt_dm = $conn->query("SELECT * FROM danh_muc ORDER BY ten_danh_muc");
$danh_mucs = $stmt_dm->fetchAll();

// Xử lý thêm sản phẩm
if (isset($_POST['add'])) {
    $ten_sp = trim($_POST['ten_sp']);
    $gia = $_POST['gia'];
    $so_luong_ton = $_POST['so_luong_ton'];
    $mo_ta = trim($_POST['mo_ta']);
    $ma_danh_muc = $_POST['ma_danh_muc'] ?: null;
    $hinh_anh = '';

    // Upload ảnh
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['hinh_anh']['name']);
        $target = $upload_dir . $file_name;
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed) && $_FILES['hinh_anh']['size'] <= 5*1024*1024) {
            if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target)) {
                $hinh_anh = $web_path . $file_name;
            }
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO san_pham (ten_sp, gia, so_luong_ton, mo_ta, ma_danh_muc, hinh_anh) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$ten_sp, $gia, $so_luong_ton, $mo_ta, $ma_danh_muc, $hinh_anh]);
        $_SESSION['success'] = 'Thêm sản phẩm thành công!';
        header('Location: san_pham.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi thêm: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Xử lý sửa sản phẩm
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $ten_sp = trim($_POST['ten_sp']);
    $gia = $_POST['gia'];
    $so_luong_ton = $_POST['so_luong_ton'];
    $mo_ta = trim($_POST['mo_ta']);
    $ma_danh_muc = $_POST['ma_danh_muc'] ?: null;
    $hinh_anh = $_POST['hinh_anh_hien_tai'];

    // Upload ảnh mới nếu có
    if (isset($_FILES['hinh_anh_moi']) && $_FILES['hinh_anh_moi']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['hinh_anh_moi']['name']);
        $target = $upload_dir . $file_name;
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['hinh_anh_moi']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed) && $_FILES['hinh_anh_moi']['size'] <= 5*1024*1024) {
            if (move_uploaded_file($_FILES['hinh_anh_moi']['tmp_name'], $target)) {
                // Xóa ảnh cũ
                if ($hinh_anh && file_exists('../' . $hinh_anh)) {
                    unlink('../' . $hinh_anh);
                }
                $hinh_anh = $web_path . $file_name;
            }
        }
    }

    try {
        $stmt = $conn->prepare("UPDATE san_pham SET ten_sp=?, gia=?, so_luong_ton=?, mo_ta=?, ma_danh_muc=?, hinh_anh=? WHERE id=?");
        $stmt->execute([$ten_sp, $gia, $so_luong_ton, $mo_ta, $ma_danh_muc, $hinh_anh, $id]);
        $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
        header('Location: san_pham.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi cập nhật: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Xử lý xóa
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("SELECT hinh_anh FROM san_pham WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['hinh_anh'] && file_exists('../' . $row['hinh_anh'])) {
        unlink('../' . $row['hinh_anh']);
    }

    $stmt = $conn->prepare("DELETE FROM san_pham WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Xóa sản phẩm thành công!';
    header('Location: san_pham.php');
    exit;
}

// Lấy danh sách sản phẩm
$stmt = $conn->query("SELECT sp.*, dm.ten_danh_muc FROM san_pham sp LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.id ORDER BY sp.id DESC");
$san_phams = $stmt->fetchAll();
?>

<h2 class="mb-4">Quản lý Sản phẩm</h2>

<!-- Form thêm sản phẩm -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Thêm sản phẩm mới</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-5"><label>Tên sản phẩm *</label><input type="text" name="ten_sp" class="form-control" required></div>
            <div class="col-md-3"><label>Giá (VNĐ) *</label><input type="number" name="gia" class="form-control" min="0" required></div>
            <div class="col-md-2"><label>Số lượng tồn *</label><input type="number" name="so_luong_ton" class="form-control" min="0" value="0" required></div>
            <div class="col-md-2"><label>Ảnh sản phẩm</label><input type="file" name="hinh_anh" class="form-control" accept="image/*"></div>
            <div class="col-md-5"><label>Danh mục</label>
                <select name="ma_danh_muc" class="form-select">
                    <option value="">-- Không chọn --</option>
                    <?php foreach ($danh_mucs as $dm): ?>
                        <option value="<?= $dm['id'] ?>"><?= htmlspecialchars($dm['ten_danh_muc']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12"><label>Mô tả</label><textarea name="mo_ta" class="form-control" rows="3"></textarea></div>
            <div class="col-12"><button type="submit" name="add" class="btn btn-primary">Thêm sản phẩm</button></div>
        </form>
    </div>
</div>

<!-- Danh sách sản phẩm -->
<div class="card">
    <div class="card-header bg-secondary text-white">Danh sách sản phẩm</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Tồn</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($san_phams as $sp): ?>
                        <tr>
                            <td><?= $sp['id'] ?></td>
                            <td>
                                <?php if ($sp['hinh_anh']): ?>
                                    <img src="../<?= $sp['hinh_anh'] ?>" width="80" class="img-thumbnail">
                                <?php else: ?>
                                    <span class="text-muted">Chưa có</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-2">
                                    <input type="hidden" name="id" value="<?= $sp['id'] ?>">
                                    <input type="hidden" name="hinh_anh_hien_tai" value="<?= $sp['hinh_anh'] ?>">
                                    <input type="text" name="ten_sp" value="<?= htmlspecialchars($sp['ten_sp']) ?>" class="form-control form-control-sm">
                            </td>
                            <td><input type="number" name="gia" value="<?= $sp['gia'] ?>" class="form-control form-control-sm"></td>
                            <td><input type="number" name="so_luong_ton" value="<?= $sp['so_luong_ton'] ?>" class="form-control form-control-sm"></td>
                            <td>
                                <select name="ma_danh_muc" class="form-select form-select-sm">
                                    <option value="">-- Không --</option>
                                    <?php foreach ($danh_mucs as $dm): ?>
                                        <option value="<?= $dm['id'] ?>" <?= $sp['ma_danh_muc'] == $dm['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                    <input type="file" name="hinh_anh_moi" class="form-control form-control-sm" accept="image/*">
                                    <button type="submit" name="update" class="btn btn-success btn-sm mt-1">Cập nhật</button>
                                </form>
                                <a href="?delete=<?= $sp['id'] ?>" class="btn btn-danger btn-sm mt-1" onclick="return confirm('Xóa sản phẩm này? Ảnh cũng sẽ bị xóa.')">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
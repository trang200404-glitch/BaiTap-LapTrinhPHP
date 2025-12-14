<?php include '../header.php'; ?>

<!-- Kiểm tra quyền: chỉ admin và manager được vào -->
<?php 
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager') {
    echo '<div class="alert alert-danger">Bạn không có quyền truy cập trang này!</div>';
    include '../footer.php';
    exit;
}
?>

<h2 class="mb-4"><i class="bi bi-tags-fill"></i> Quản lý Danh mục</h2>

<?php
// Xử lý thêm danh mục
if (isset($_POST['add'])) {
    $ten_danh_muc = trim($_POST['ten_danh_muc']);
    if (!empty($ten_danh_muc)) {
        try {
            $stmt = $conn->prepare("INSERT INTO danh_muc (ten_danh_muc) VALUES (?)");
            $stmt->execute([$ten_danh_muc]);
            echo '<div class="alert alert-success">Thêm danh mục thành công!</div>';
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Lỗi: Tên danh mục đã tồn tại hoặc lỗi khác!</div>';
        }
    } else {
        echo '<div class="alert alert-warning">Vui lòng nhập tên danh mục!</div>';
    }
}

// Xử lý sửa danh mục
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $ten_danh_muc = trim($_POST['ten_danh_muc']);
    if (!empty($ten_danh_muc)) {
        try {
            $stmt = $conn->prepare("UPDATE danh_muc SET ten_danh_muc = ? WHERE id = ?");
            $stmt->execute([$ten_danh_muc, $id]);
            echo '<div class="alert alert-success">Cập nhật thành công!</div>';
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Lỗi: Tên danh mục đã tồn tại!</div>';
        }
    }
}

// Xử lý xóa
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM danh_muc WHERE id = ?");
        $stmt->execute([$id]);
        echo '<div class="alert alert-success">Xóa danh mục thành công!</div>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Không thể xóa: Danh mục đang có sản phẩm!</div>';
    }
}

// Lấy danh sách danh mục
$stmt = $conn->query("SELECT * FROM danh_muc ORDER BY id DESC");
$danh_mucs = $stmt->fetchAll();
?>

<!-- Form thêm danh mục -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Thêm danh mục mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-8">
                <input type="text" name="ten_danh_muc" class="form-control" placeholder="Nhập tên danh mục (ví dụ: Điện thoại, Laptop...)" required>
            </div>
            <div class="col-md-4">
                <button type="submit" name="add" class="btn btn-primary w-100">Thêm mới</button>
            </div>
        </form>
    </div>
</div>

<!-- Bảng danh sách danh mục -->
<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Danh sách danh mục</h5>
    </div>
    <div class="card-body">
        <?php if (empty($danh_mucs)): ?>
            <p class="text-muted">Chưa có danh mục nào. Hãy thêm danh mục đầu tiên!</p>
        <?php else: ?>
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Tên danh mục</th>
                        <th width="150" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($danh_mucs as $dm): ?>
                        <tr>
                            <td><?= $dm['id'] ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $dm['id'] ?>">
                                    <input type="text" name="ten_danh_muc" value="<?= htmlspecialchars($dm['ten_danh_muc']) ?>" class="form-control">
                                    <button type="submit" name="update" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="?delete=<?= $dm['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa danh mục này? (Nếu có sản phẩm sẽ không xóa được)')">
                                    <i class="bi bi-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../footer.php'; ?>
<?php include '../header.php'; ?>

<?php 
// Chỉ admin mới được truy cập
if ($_SESSION['role'] != 'admin') {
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

// Xử lý thêm user mới (admin tạo)
if (isset($_POST['add'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($username) && !empty($email) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role, full_name, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $email, $role, $full_name, $phone, $address]);
            $_SESSION['success'] = "Thêm người dùng '$username' thành công!";
            header('Location: users.php');
            exit;
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Lỗi: Username hoặc Email đã tồn tại!</div>';
        }
    }
}

// Xử lý sửa user
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $role = $_POST['role'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $new_password = $_POST['new_password'];

    $updates = [];
    $params = [];

    $updates[] = "role = ?";
    $params[] = $role;

    $updates[] = "full_name = ?";
    $params[] = $full_name;

    $updates[] = "phone = ?";
    $params[] = $phone;

    $updates[] = "address = ?";
    $params[] = $address;

    if (!empty($new_password)) {
        $updates[] = "password = ?";
        $params[] = password_hash($new_password, PASSWORD_DEFAULT);
    }

    $params[] = $id; // cho WHERE

    try {
        $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $_SESSION['success'] = "Cập nhật người dùng thành công!";
        header('Location: users.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi cập nhật: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Xử lý xóa user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id == $_SESSION['user_id']) {
        echo '<div class="alert alert-danger">Không thể xóa chính tài khoản đang đăng nhập!</div>';
    } else {
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success'] = "Xóa người dùng thành công!";
            header('Location: users.php');
            exit;
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Không thể xóa: Có thể user có đơn hàng!</div>';
        }
    }
}

// Lấy danh sách users
$stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>

<h2 class="mb-4"><i class="bi bi-people-fill"></i> Quản lý Người dùng</h2>

<!-- Form thêm user mới -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Thêm người dùng mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <label>Username *</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Mật khẩu *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Vai trò *</label>
                <select name="role" class="form-select" required>
                    <option value="client">Client (Khách hàng)</option>
                    <option value="manager">Manager (Quản lý kho)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>Họ tên</label>
                <input type="text" name="full_name" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="col-12">
                <label>Địa chỉ</label>
                <textarea name="address" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" name="add" class="btn btn-primary">Thêm người dùng</button>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách users -->
<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Danh sách người dùng</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Họ tên</th>
                        <th>SĐT</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'manager' ? 'warning' : 'success') ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($user['full_name'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($user['phone'] ?: '-') ?></td>
                            <td>
                                <!-- Form sửa -->
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $user['id'] ?>">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa người dùng này?')">
                                    <i class="bi bi-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>

                        <!-- Modal sửa user -->
                        <div class="modal fade" id="editModal<?= $user['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Sửa người dùng: <?= htmlspecialchars($user['username']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <div class="mb-3">
                                                <label>Vai trò</label>
                                                <select name="role" class="form-select">
                                                    <option value="client" <?= $user['role'] == 'client' ? 'selected' : '' ?>>Client</option>
                                                    <option value="manager" <?= $user['role'] == 'manager' ? 'selected' : '' ?>>Manager</option>
                                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Họ tên</label>
                                                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Số điện thoại</label>
                                                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Địa chỉ</label>
                                                <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($user['address']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label>Mật khẩu mới (để trống nếu không đổi)</label>
                                                <input type="password" name="new_password" class="form-control">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" name="update" class="btn btn-primary">Lưu thay đổi</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
<?php include 'header.php'; ?>

<?php 
// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Xử lý cập nhật profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $new_password = $_POST['new_password'];

    $updates = [];
    $params = [];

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

    $params[] = $user_id;

    try {
        $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $_SESSION['success'] = "Cập nhật thông tin thành công!";
        // Cập nhật lại session nếu đổi tên
        $_SESSION['full_name'] = $full_name;
        header('Location: profile.php');
        exit;
    } catch (PDOException $e) {
        $error = "Lỗi cập nhật: " . $e->getMessage();
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="text-center mb-5 fw-bold"><i class="bi bi-person-fill-gear"></i> Thông tin cá nhân</h2>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h4 class="mb-0">Xin chào, <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?>!</h4>
                    <p class="mb-0 opacity-75">Vai trò: <?= ucfirst($user['role']) ?></p>
                </div>
                <div class="card-body p-5">
                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control form-control-lg" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control form-control-lg" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Địa chỉ</label>
                                <textarea name="address" class="form-control" rows="4"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Mật khẩu mới (để trống nếu không đổi)</label>
                                <input type="password" name="new_password" class="form-control form-control-lg" placeholder="Nhập mật khẩu mới nếu muốn thay đổi">
                                <small class="text-muted">Để trống nếu không muốn đổi mật khẩu</small>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                                <i class="bi bi-save"></i> Cập nhật thông tin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
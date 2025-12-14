<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Đăng ký tài khoản</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = trim($_POST['username']);
                            $email = trim($_POST['email']);
                            $password = $_POST['password'];
                            $full_name = trim($_POST['full_name']);
                            $phone = trim($_POST['phone']);
                            $address = trim($_POST['address']);

                            // Validate cơ bản
                            if (empty($username) || empty($email) || empty($password)) {
                                echo '<div class="alert alert-danger">Vui lòng điền đầy đủ các trường bắt buộc!</div>';
                            } else {
                                // Mã hóa password
                                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                                try {
                                    $stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name, phone, address, role) 
                                                            VALUES (?, ?, ?, ?, ?, ?, 'client')");
                                    $stmt->execute([$username, $hashed_password, $email, $full_name, $phone, $address]);

                                    echo '<div class="alert alert-success">Đăng ký thành công! <a href="login.php">Đăng nhập ngay</a></div>';
                                } catch (PDOException $e) {
                                    if ($e->getCode() == 23000) { // Lỗi trùng (username hoặc email)
                                        echo '<div class="alert alert-danger">Username hoặc Email đã tồn tại!</div>';
                                    } else {
                                        echo '<div class="alert alert-danger">Lỗi: ' . $e->getMessage() . '</div>';
                                    }
                                }
                            }
                        }
                        ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Họ tên</label>
                                <input type="text" name="full_name" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <textarea name="address" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
                        </form>

                        <p class="text-center mt-3">
                            Đã có tài khoản? <a href="login.php">Đăng nhập</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
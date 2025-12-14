<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FashionShop - Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #FFB6C1, #87CEFA);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(to right, #FF69B4, #87CEFA);
        }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-header text-white text-center py-4">
                        <h3 class="mb-0"><i class="bi bi-shop me-2"></i> FashionShop</h3>
                        <p class="mb-0 mt-2">Đăng nhập để mua sắm</p>
                    </div>
                    <div class="card-body p-5">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = trim($_POST['username']);
                            $password = $_POST['password'];

                            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                            $stmt->execute([$username]);
                            $user = $stmt->fetch();

                            if ($user && password_verify($password, $user['password'])) {
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['username'] = $user['username'];
                                $_SESSION['role'] = $user['role'];
                                $_SESSION['full_name'] = $user['full_name'];

                                // Redirect lại trang cũ nếu có
                                if (isset($_SESSION['redirect_after_login'])) {
                                    $redirect = $_SESSION['redirect_after_login'];
                                    unset($_SESSION['redirect_after_login']);
                                    header("Location: $redirect");
                                } else {
                                    header('Location: index.php');
                                }
                                exit;
                            } else {
                                echo '<div class="alert alert-danger text-center">Sai username hoặc mật khẩu!</div>';
                            }
                        }
                        ?>

                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Nhập username" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Mật khẩu</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Nhập mật khẩu" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow">
                                <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">Chưa có tài khoản?</p>
                            <a href="register.php" class="btn btn-outline-primary rounded-pill mt-2">
                                <i class="bi bi-person-plus"></i> Đăng ký ngay
                            </a>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="text-decoration-none text-muted small">
                                <i class="bi bi-arrow-left"></i> Quay lại trang chủ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
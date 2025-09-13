<?php
// Bắt đầu phiên làm việc
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once('./lib/db.php');

// Nếu người dùng đã đăng nhập, kiểm tra user_type và chuyển hướng đến trang phù hợp
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] == 'admin') {
        header("Location: /admin"); // Trang dành cho admin
        exit();
    } else {
        header("Location: /index.php"); // Trang dành cho người dùng bình thường
        exit();
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Kết nối đến cơ sở dữ liệu
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    // Truy vấn kiểm tra email và mật khẩu
    $sql = "SELECT * FROM db_users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Kiểm tra mật khẩu
        if (password_verify($password, $user['pass'])) {
            // Lưu thông tin người dùng vào session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type']; 
            $_SESSION['fullname'] = $user['fullname']; // Lưu user_type vào session
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['address'] = $user['address'];

            // Kiểm tra nếu checkbox "Nhớ mật khẩu" được chọn
            if (isset($_POST['rememberMe'])) {
                // Lưu email và mật khẩu vào cookie trong 30 ngày
                setcookie('password', $password, time() + (30 * 24 * 60 * 60), "/"); // 30 ngày
            } else {
                // Xóa cookie nếu không chọn "Nhớ mật khẩu"
                setcookie('password', '', time() - 3600, "/");
            }

            // Chuyển hướng đến trang admin nếu user_type là admin
            if ($_SESSION['user_type'] == 'admin') {
                header("Location: /admin");  // Đảm bảo đường dẫn tuyệt đối
            } else {
                header("Location: /index.php");  // Đảm bảo đường dẫn tuyệt đối
            }
            exit();            
        } else {
            $error = 'Mật khẩu không đúng!';
        }
    } else {
        $error = 'Tên người dùng không tồn tại!';
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="width: 300px;">
    <h2 class="text-center">Đăng Nhập</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <div class="form-group">
            <label for="email" style="font-weight: bold;">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required value="<?php echo isset($_COOKIE['email']) ? $_COOKIE['email'] : ''; ?>">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label" style="font-weight: bold;">Mật khẩu</label>
            <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" required value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>">
                <span class="input-group-text" id="togglePassword">
                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                </span>
            </div>
        </div>

        <!-- Thêm ô checkbox "Nhớ mật khẩu" -->
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe" <?php echo isset($_COOKIE['email']) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="rememberMe">Nhớ mật khẩu</label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Đăng nhập</button>
    </form>

    <div class="mt-3">
        <p>Chưa có tài khoản? <a href="register">Đăng ký ngay</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Thêm chức năng toggle để xem mật khẩu
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function (e) {
        // Chuyển giữa type password và text
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Chuyển biểu tượng mắt
        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>

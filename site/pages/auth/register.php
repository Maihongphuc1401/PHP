<?php
// Biến để lưu thông báo lỗi (nếu có)
$error = '';
$success = '';

// Nếu người dùng đã đăng nhập, chuyển hướng đến trang chính
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Xử lý form đăng ký khi người dùng gửi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận thông tin từ form
    $fullname = trim($_POST['fullname']);  // Họ và tên
    $email = trim($_POST['email']);        // Email
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Kiểm tra các lỗi cơ bản
    if (empty($fullname)) {
        $error = 'Họ và tên không được để trống.';
    } elseif (empty($email)) {
        $error = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif (empty($username)) {
        $error = 'Tên người dùng không được để trống.';
    } elseif (empty($password)) {
        $error = 'Mật khẩu không được để trống.';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu và xác nhận mật khẩu không khớp.';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = 'Mật khẩu phải có ít nhất một chữ cái viết hoa.';
    } elseif (!preg_match('/[a-z]/', $password)) {
        $error = 'Mật khẩu phải có ít nhất một chữ cái viết thường.';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = 'Mật khẩu phải có ít nhất một chữ số.';
    } elseif (!preg_match('/[\W_]/', $password)) {
        $error = 'Mật khẩu phải có ít nhất một ký tự đặc biệt.';
    }

    // Nếu không có lỗi, tiến hành đăng ký
    if (empty($error)) {
        // Mã hóa mật khẩu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Kết nối đến cơ sở dữ liệu (sử dụng thông tin kết nối của bạn)
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            die("Kết nối thất bại: " . $conn->connect_error);
        }

        // Kiểm tra xem tên người dùng đã tồn tại chưa
        $sql = "SELECT * FROM db_users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Tên người dùng hoặc email đã tồn tại!';
        } else {
            // Thêm người dùng mới vào cơ sở dữ liệu
            $sql = "INSERT INTO db_users (fullname, email, username, pass) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssss', $fullname, $email, $username, $hashed_password);

            if ($stmt->execute()) {
                $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
            } else {
                $error = 'Có lỗi xảy ra, vui lòng thử lại.';
            }
        }

        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản</title>
    <!-- Liên kết Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="width: 350px; height: 600">
    <h2 class="text-center">Đăng ký tài khoản</h2>

    <!-- Hiển thị thông báo lỗi nếu có -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Hiển thị thông báo thành công nếu có -->
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <!-- Họ và tên -->
        <div class="mb-3">
            <label for="fullname" class="form-label" style="font-weight: bold;"  >Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Họ và Tên" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label" style="font-weight: bold;">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
        </div>

        <!-- Tên người dùng -->
        <div class="mb-3">
            <label for="username" class="form-label style="font-weight: bold;"">User Name</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Tên Người dùng" required>
        </div>

        <!-- Mật khẩu -->
        <div class="mb-3">
            <label for="password" class="form-label" style="font-weight: bold;">Mật khẩu</label>
            <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" required>
                <span class="input-group-text" id="togglePassword">
                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                </span>
            </div>
            <small class="form-text text-muted">
                Mật khẩu phải có ít nhất:
                <ul>
                    <li>1 chữ cái viết hoa</li>
                    <li>1 chữ cái viết thường</li>
                    <li>1 chữ số</li>
                    <li>1 ký tự đặc biệt</li>
                </ul>
            </small>
        </div>

        <!-- Xác nhận mật khẩu -->
        <div class="mb-3">
            <label for="confirm_password" class="form-label" style="font-weight: bold;">Xác nhận mật khẩu</label>
            <div class="input-group">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                <span class="input-group-text" id="toggleConfirmPassword">
                    <i class="bi bi-eye-slash" id="confirmEyeIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Đăng ký</button>
    </form>

    <div class="mt-3 text-center">
        <p>Đã có tài khoản? <a href="login">Đăng nhập ngay</a></p>
    </div>
</div>

<!-- Liên kết JavaScript Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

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

    // Thêm chức năng toggle cho xác nhận mật khẩu
    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPassword = document.querySelector('#confirm_password');
    const confirmEyeIcon = document.querySelector('#confirmEyeIcon');

    toggleConfirmPassword.addEventListener('click', function (e) {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);

        // Chuyển biểu tượng mắt
        confirmEyeIcon.classList.toggle('bi-eye');
        confirmEyeIcon.classList.toggle('bi-eye-slash');
    });
</script>
</body>
</html>

<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once('./lib/db.php');
$db = new Db();
$user_id = $_SESSION['user_id'];
$user = $db->queryFirst("SELECT * FROM db_users WHERE user_id = $user_id");

if (!$user) {
    echo "Không tìm thấy thông tin người dùng!";
    exit();
}

require_once('lib/upload.php');
$avatar_path = $user['avatar']; // Giữ lại ảnh cũ nếu không thay đổi avatar

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newFullname = $_POST['fullname'];
    $newEmail = $_POST['email'];
    $newPhone = $_POST['phone'];  // Lấy giá trị từ form
    $newAddress = $_POST['address'];  // Lấy giá trị từ form

    // Giữ lại ảnh cũ nếu không thay đổi avatar
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $avatar_tmp = $_FILES['avatar']['tmp_name'];
        $avatar_name = $_FILES['avatar']['name'];
        $avatar_ext = pathinfo($avatar_name, PATHINFO_EXTENSION);
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($avatar_ext), $allowed_ext)) {
            $avatar_new_name = uniqid('avatar_', true) . '.' . $avatar_ext;
            $avatar_path = 'admin/assets/dist/img/' . $avatar_new_name;  // Đảm bảo đường dẫn đúng

            // Di chuyển file ảnh vào thư mục uploads
            if (move_uploaded_file($avatar_tmp, $avatar_path)) {
                // Ảnh mới đã được upload thành công
            } else {
                $error = 'Có lỗi xảy ra khi tải ảnh đại diện!';
            }
        } else {
            $error = 'Chỉ cho phép tải lên các file ảnh với định dạng jpg, jpeg, png, gif!';
        }
    }

    // Cập nhật thông tin người dùng
    $updateData = [
        'fullname' => $newFullname,
        'email' => $newEmail,
        'phone' => $newPhone,   // Cập nhật số điện thoại
        'address' => $newAddress  // Cập nhật địa chỉ
    ];

    if ($avatar_path) {  // Nếu có avatar mới
        $updateData['avatar'] = $avatar_path;
    }

    // Cập nhật thông tin vào database
    $updateResult = $db->updateRecord('db_users', $updateData, $user_id, 'user_id');
    if ($updateResult) {
        $_SESSION['fullname'] = $newFullname;
        $_SESSION['email'] = $newEmail;
        $_SESSION['avatar'] = $avatar_path; // Cập nhật lại avatar trong session
        $_SESSION['phone'] = $newPhone; // Cập nhật lại phone trong session
        $_SESSION['address'] = $newAddress; // Cập nhật lại address trong session
        echo "<p style='color:green;'>Cập nhật thông tin thành công!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        input[type="text"], input[type="email"], input[type="file"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        input[type="file"] {
            padding: 0;
        }

        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-link {
            background: none;
            border: none;
            color: #007bff;
            font-size: 16px;
            text-decoration: underline;
            cursor: pointer;
        }

        .btn-link:hover {
            color: #0056b3;
        }

        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .password-fields {
            display: none;
        }
        
        .form-group small {
            display: block;
            color: #6c757d;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Thông tin cá nhân</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <!-- Avatar -->
        <div class="form-group text-center">
            <label for="avatar">Ảnh đại diện</label>
            <div>
                <img src="<?php echo PATH_TO_ADMIN_ASSETS;?>dist/img/<?php echo $user['avatar']; ?>" class="avatar-preview">
            </div>
            <label for="avatar">Type: <?php echo $_SESSION['user_type']; ?></label>
            <input type="file" class="form-control" id="avatar" name="avatar">
        </div>

        <!-- Thông tin cá nhân -->
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo $_SESSION['username'] ?>" required readonly>
        </div>

        <div class="form-group">
            <label for="fullname">Họ và tên</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo $_SESSION['fullname'] ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $_SESSION['email'] ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại</label>
            <input type="text" id="phone" name="phone" value="<?php echo $_SESSION['phone'] ?? ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="address">Địa chỉ</label>
            <input type="text" id="address" name="address" value="<?php echo $_SESSION['address'] ?? ''; ?>" required>
        </div>

        <!-- Nút đổi mật khẩu -->
        <button type="button" class="btn-link" id="changePasswordBtn">Đổi mật khẩu</button>

        <!-- Các trường đổi mật khẩu -->
        <div class="password-fields" id="passwordFields">
            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <input type="password" id="current_password" name="current_password" placeholder="Nhập mật khẩu hiện tại">
            </div>

            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" id="new_password" name="new_password" placeholder="Nhập mật khẩu mới">
            </div>

            <div class="form-group">
                <label for="confirm_new_password">Xác nhận mật khẩu mới</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Xác nhận mật khẩu mới">
            </div>
        </div>

        <button type="submit" class="btn">Cập nhật thông tin</button>
    </form>
</div>

<script>
    // Hiển thị/Ẩn các trường đổi mật khẩu khi nhấn nút "Đổi mật khẩu"
    document.getElementById('changePasswordBtn').addEventListener('click', function() {
        const passwordFields = document.getElementById('passwordFields');
        passwordFields.style.display = (passwordFields.style.display === 'none') ? 'block' : 'none';
    });

    // Hiển thị ảnh đại diện người dùng khi chọn file
    document.getElementById('avatar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>

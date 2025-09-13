<?php
// Bắt đầu phiên làm việc (session)
session_start();

// Hủy tất cả các session và dữ liệu người dùng
session_unset();
session_destroy();

// Chuyển hướng người dùng về trang đăng nhập (login.php hoặc bất kỳ trang nào bạn muốn)
header("Location: login");
exit();
?>

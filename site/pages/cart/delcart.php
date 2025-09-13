<?php
session_start(); // Đảm bảo bạn đã khởi tạo session

// Kiểm tra nếu có tham số 'remove' trong URL
if (isset($_GET['remove'])) {
    $productId = $_GET['remove']; // Lấy ID sản phẩm cần xóa

    // Kiểm tra nếu giỏ hàng tồn tại trong session và sản phẩm cần xóa có trong giỏ
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]); // Xóa sản phẩm khỏi giỏ
    }

    // Điều hướng lại đến trang giỏ hàng
    header('Location: /cart');
    exit;
}
?>

<?php
// Kiểm tra nếu có yêu cầu cập nhật giỏ hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['quantity'])) {
    $productId = $_POST['id']; // Lấy ID sản phẩm từ form
    $newQuantity = intval($_POST['quantity']); // Lấy số lượng mới và ép kiểu số nguyên

    // Kiểm tra số lượng hợp lệ (giới hạn từ 1 đến 20 sản phẩm)
    if ($newQuantity >= 1 && $newQuantity <= 20) {
        // Kiểm tra xem sản phẩm có trong giỏ hàng hay không
        if (isset($_SESSION['cart'][$productId])) {
            // Cập nhật số lượng cho sản phẩm
            $_SESSION['cart'][$productId]['quantity'] = $newQuantity;
            // Thông báo cập nhật thành công
            $_SESSION['message'] = "Số lượng sản phẩm đã được cập nhật!";
            $_SESSION['message_type'] = "success";
        } else {
            // Nếu sản phẩm không có trong giỏ hàng
            $_SESSION['message'] = "Sản phẩm không tồn tại trong giỏ hàng.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        // Nếu số lượng không hợp lệ (không trong khoảng từ 1 đến 20)
        $_SESSION['message'] = "Số lượng sản phẩm phải từ 1 đến 20.";
        $_SESSION['message_type'] = "error";
    }

    // Chuyển hướng trở lại trang giỏ hàng
    header("Location: /cart");
    exit;
}
?>
